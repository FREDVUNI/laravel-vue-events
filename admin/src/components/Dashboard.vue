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

      <!-- Admin-only: Growth -->
      <div v-if="!isMine" class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">New Signups per Month, by Role</h2>
          <div class="relative h-64">
            <Bar
              v-if="signupsChartData"
              :data="signupsChartData"
              :options="stackedChartOptions"
            />
            <p v-else class="text-gray-500 text-sm">No signups recorded yet this year.</p>
          </div>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Total Users Over Time</h2>
          <div class="relative h-64">
            <Line
              v-if="cumulativeUsersChartData"
              :data="cumulativeUsersChartData"
              :options="chartOptions"
            />
            <p v-else class="text-gray-500 text-sm">No user data recorded yet.</p>
          </div>
        </div>
      </div>

      <!-- Admin-only: Top Events -->
      <div v-if="!isMine" class="grid grid-cols-1 gap-8 mt-8">
        <div class="bg-gray-50 p-4 rounded-lg shadow">
          <h2 class="text-lg font-semibold mb-4">Top Events by Tickets Sold</h2>
          <div class="relative h-[28rem] max-w-2xl mx-auto">
            <Pie
              v-if="topEventsChartData"
              :data="topEventsChartData"
              :options="pieChartOptions"
            />
            <p v-else class="text-gray-500 text-sm">No paid tickets recorded yet.</p>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script>
import axios from "axios";
import { setHeaders, url } from "./api";
import { Line, Bar, Pie } from "vue-chartjs";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
} from "chart.js";
import ChartDataLabels from "chartjs-plugin-datalabels";

// Register Chart.js components
ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
  ChartDataLabels,
);

// The datalabels plugin is registered globally above (so the Pie chart can
// use it), but it would otherwise also draw labels on every Line/Bar chart —
// opt it out by default and turn it back on only where we want it.
ChartJS.defaults.plugins.datalabels = { display: false };

export default {
  components: { Line, Bar, Pie },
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
      signupsChartData: null,
      cumulativeUsersChartData: null,
      topEventsChartData: null,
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
      pieChartOptions: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "right",
            labels: { font: { size: 13 }, padding: 16 },
          },
          tooltip: {
            callbacks: {
              label: (ctx) => {
                const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                const pct = total ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                return ` ${ctx.label}: ${ctx.parsed} tickets (${pct}%)`;
              },
            },
          },
          datalabels: {
            display: true,
            color: "#fff",
            font: { weight: "bold", size: 14 },
            formatter: (value, ctx) => {
              const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
              const pct = total ? (value / total) * 100 : 0;
              return pct >= 5 ? `${pct.toFixed(1)}%` : "";
            },
          },
        },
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

        if (data.signups_per_month && Object.keys(data.signups_per_month).length) {
          const adminData = Array(12).fill(0);
          const organizerData = Array(12).fill(0);
          const attendeeData = Array(12).fill(0);
          for (const [month, split] of Object.entries(data.signups_per_month)) {
            adminData[month - 1] = split.admin;
            organizerData[month - 1] = split.organizer;
            attendeeData[month - 1] = split.attendee;
          }
          this.signupsChartData = {
            labels: monthLabels,
            datasets: [
              { label: "Admins", backgroundColor: "#f59e0b", data: adminData },
              { label: "Organizers", backgroundColor: "#4f46e5", data: organizerData },
              { label: "Attendees", backgroundColor: "#10b981", data: attendeeData },
            ],
          };
        } else {
          this.signupsChartData = null;
        }

        if (data.cumulative_users_per_month) {
          const cumulativeData = Array(12).fill(0);
          for (const [month, total] of Object.entries(data.cumulative_users_per_month)) {
            cumulativeData[month - 1] = total;
          }
          this.cumulativeUsersChartData = {
            labels: monthLabels,
            datasets: [
              {
                label: "Total Users",
                backgroundColor: "#0ea5e9",
                borderColor: "#0284c7",
                data: cumulativeData,
                tension: 0.3,
              },
            ],
          };
        } else {
          this.cumulativeUsersChartData = null;
        }

        if (data.top_events && data.top_events.length) {
          const pieColors = ["#ec4899", "#4f46e5", "#059669", "#f59e0b", "#0ea5e9"];
          this.topEventsChartData = {
            labels: data.top_events.map((e) => e.title),
            datasets: [
              {
                label: "Tickets Sold",
                backgroundColor: data.top_events.map((_, i) => pieColors[i % pieColors.length]),
                data: data.top_events.map((e) => e.tickets_sold),
              },
            ],
          };
        } else {
          this.topEventsChartData = null;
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
