<template>
  <main class="flex-1 p-4">
    <div class="bg-white rounded-lg p-6">
      <h1 class="text-2xl font-semibold mb-4">
        {{ isMine ? "My Dashboard" : "Dashboard" }}
      </h1>

      <!-- Stat Cards Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">
            {{ isMine ? "My Events" : "Total Events" }}
          </h2>
          <p class="text-gray-700">{{ stats.total_events }}</p>
        </div>
        <div class="bg-green-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">
            {{ isMine ? "My Upcoming Events" : "Upcoming Events" }}
          </h2>
          <p class="text-gray-700">{{ stats.upcoming_events }}</p>
        </div>
        <div v-if="!isMine" class="bg-yellow-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">Registered Users</h2>
          <p class="text-gray-700">{{ stats.registered_users }}</p>
        </div>
        <div class="bg-red-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">Tickets Sold</h2>
          <p class="text-gray-700">{{ stats.sold_tickets }}</p>
        </div>
        <!-- Additional Stats -->
        <div class="bg-purple-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">Total Attendees</h2>
          <p class="text-gray-700">{{ stats.total_attendees }}</p>
        </div>
        <div class="bg-indigo-200 p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-2">Total Revenue</h2>
          <p class="text-gray-700">{{ formatCurrency(stats.total_revenue) }}</p>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Tickets Sold per Month</h2>
          <div class="relative h-64">
            <Line
              v-if="ticketsChartData"
              :data="ticketsChartData"
              :options="chartOptions"
            />
          </div>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Events Created per Month</h2>
          <div class="relative h-64">
            <Bar
              v-if="eventsChartData"
              :data="eventsChartData"
              :options="chartOptions"
            />
          </div>
        </div>
      </div>

      <!-- Admin-only: Revenue & Commission -->
      <div v-if="!isMine" class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Platform Revenue vs. Organizer Payouts</h2>
          <div class="relative h-64">
            <Bar
              v-if="revenueChartData"
              :data="revenueChartData"
              :options="stackedChartOptions"
            />
            <p v-else class="text-gray-500 text-sm">No paid transactions yet this year.</p>
          </div>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Top Organizers by Revenue</h2>
          <div class="relative h-64">
            <Bar
              v-if="topOrganizersChartData"
              :data="topOrganizersChartData"
              :options="horizontalChartOptions"
            />
            <p v-else class="text-gray-500 text-sm">No organizer revenue recorded yet.</p>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script>
import axios from "axios";
import { setHeaders, url } from "./api";
import { Line, Bar } from "vue-chartjs";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend,
} from "chart.js";

// Register Chart.js components
ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend,
);

export default {
  components: { Line, Bar },
  data() {
    return {
      scope: "all",
      stats: {
        total_events: 0,
        upcoming_events: 0,
        registered_users: 0,
        sold_tickets: 0,
        total_attendees: 0,
        total_revenue: 0,
      },
      ticketsChartData: null,
      eventsChartData: null,
      revenueChartData: null,
      topOrganizersChartData: null,
      chartOptions: {
        responsive: true,
        maintainAspectRatio: false,
      },
      stackedChartOptions: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { stacked: true },
          y: { stacked: true },
        },
      },
      horizontalChartOptions: {
        indexAxis: "y",
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
      },
    };
  },
  computed: {
    isMine() {
      return this.scope === "mine";
    },
  },
  methods: {
    formatCurrency(amount) {
      return `UGX ${Number(amount || 0).toLocaleString()}`;
    },
    async fetchDashboardStats() {
      try {
        const response = await axios.get(
          `${url}/dashboard-stats`, 
          setHeaders(),
        );
        const data = response.data;
        this.scope = data.scope || "all";

        // Update stats
        this.stats = {
          total_events: data.total_events,
          upcoming_events: data.upcoming_events,
          registered_users: data.registered_users,
          sold_tickets: data.sold_tickets,
          total_attendees: data.total_attendees,
          total_revenue: data.total_revenue,
        };

        // Prepare tickets per month chart data
        const monthLabels = [
          "Jan",
          "Feb",
          "Mar",
          "Apr",
          "May",
          "Jun",
          "Jul",
          "Aug",
          "Sep",
          "Oct",
          "Nov",
          "Dec",
        ];
        const ticketsData = Array(12).fill(0);
        if (data.tickets_per_month) {
          for (const [month, count] of Object.entries(data.tickets_per_month)) {
            ticketsData[month - 1] = count;
          }
        }
        this.ticketsChartData = {
          labels: monthLabels,
          datasets: [
            {
              label: "Tickets Sold",
              backgroundColor: "#4f81bd",
              borderColor: "#385d8a",
              data: ticketsData,
              tension: 0.3,
            },
          ],
        };

        // Prepare events per month chart data (bar)
        const eventsData = Array(12).fill(0);
        if (data.events_per_month) {
          for (const [month, count] of Object.entries(data.events_per_month)) {
            eventsData[month - 1] = count;
          }
        }
        this.eventsChartData = {
          labels: monthLabels,
          datasets: [
            {
              label: "Events Created",
              backgroundColor: "#c0504d",
              data: eventsData,
            },
          ],
        };

        // Admin-only: revenue vs. commission, and top organizers
        if (data.revenue_per_month && Object.keys(data.revenue_per_month).length) {
          const commissionData = Array(12).fill(0);
          const organizerData = Array(12).fill(0);
          for (const [month, split] of Object.entries(data.revenue_per_month)) {
            commissionData[month - 1] = split.commission;
            organizerData[month - 1] = split.organizer;
          }
          this.revenueChartData = {
            labels: monthLabels,
            datasets: [
              {
                label: "Platform Revenue",
                backgroundColor: "#4f46e5",
                data: commissionData,
              },
              {
                label: "Organizer Payouts",
                backgroundColor: "#a5b4fc",
                data: organizerData,
              },
            ],
          };
        } else {
          this.revenueChartData = null;
        }

        if (data.top_organizers && data.top_organizers.length) {
          this.topOrganizersChartData = {
            labels: data.top_organizers.map((o) => o.name),
            datasets: [
              {
                label: "Revenue Generated (UGX)",
                backgroundColor: "#059669",
                data: data.top_organizers.map((o) => o.total_revenue),
              },
            ],
          };
        } else {
          this.topOrganizersChartData = null;
        }
      } catch (error) {
        console.error(error);
      }
    },
  },
  mounted() {
    this.fetchDashboardStats();
  },
};
</script>

<style scoped>
/* Add any scoped styles if needed */
</style>
