<template>
  <section class="container mx-auto px-5 py-10">
    <v-container>
      <v-row>
        <v-col>
          <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold mb-4">
              {{ isOrganizer ? "My Payments" : "Payments" }}
            </h1>
          </div>
          <v-card flat>
            <v-card-title class="d-flex align-center">
              <div>
                <v-text-field
                  v-model="search"
                  prepend-inner-icon="mdi-magnify"
                  density="compact"
                  label="Search"
                  single-line
                  flat
                  hide-details
                  variant="solo-filled"
                  class="search-input"
                ></v-text-field>
              </div>
            </v-card-title>
            <v-divider></v-divider>

            <div class="table-scroll-shell" ref="scrollShell" :class="{ 'show-scroll-fade': showScrollFade }">
            <v-data-table
              v-model:search="search"
              :items="paymentsData"
              :items-per-page="10"
              :loading="loading"
            >
              <template v-slot:headers="{ headers }">
                <tr>
                  <th v-if="!isSmallScreen">#</th>
                  <th>Event</th>
                  <th>Attendee</th>
                  <th v-if="!isSmallScreen">Ticket Type</th>
                  <th>Amount</th>
                  <th>Status</th>
                  <th v-if="!isSmallScreen">Method</th>
                  <th v-if="!isSmallScreen">Date</th>
                  <th>Actions</th>
                </tr>
              </template>

              <template v-slot:item="{ item, index }">
                <tr>
                  <td v-if="!isSmallScreen">{{ index + 1 }}</td>
                  <td>{{ item.event_title }}</td>
                  <td class="truncate-cell" :title="item.attendee_email">
                    {{ item.attendee_name }}
                  </td>
                  <td v-if="!isSmallScreen">{{ item.ticket_type }}</td>
                  <td>{{ formatCurrency(item.amount) }}</td>
                  <td>
                    <span class="status-badge" :class="statusClass(item.payment_status)">
                      {{ item.payment_status }}
                    </span>
                  </td>
                  <td v-if="!isSmallScreen">{{ item.payment_method }}</td>
                  <td v-if="!isSmallScreen">{{ formatDateTime(item.created_at) }}</td>
                  <td>
                    <v-icon
                      v-if="cancelingSlug !== item.slug && canCancel(item)"
                      @click="() => cancelPayment(item)"
                      class="cursor-pointer"
                      title="Cancel payment"
                      >mdi-cancel</v-icon
                    >
                    <span
                      v-if="cancelingSlug === item.slug"
                      class="row-spinner"
                      aria-label="Cancelling..."
                    ></span>
                    <span v-if="cancelingSlug !== item.slug && !canCancel(item)">&mdash;</span>
                  </td>
                </tr>
              </template>

              <template v-slot:no-data>
                <div class="py-8 text-center text-gray-500">
                  No payments recorded yet.
                </div>
              </template>
            </v-data-table>
            </div>
          </v-card>
        </v-col>
      </v-row>
    </v-container>
  </section>
</template>

<script>
import { ref, onMounted, onBeforeUnmount, nextTick } from "vue";
import axios from "axios";
import { toast } from "vue3-toastify";
import { url, setHeaders } from "../api";
import { formatDateTime } from "../../utils";
import { useAuthStore } from "../../stores/authStore";

export default {
  setup() {
    const authStore = useAuthStore();
    const isOrganizer = authStore.role === "organizer";
    const paymentsData = ref([]);
    const search = ref("");
    const isSmallScreen = ref(false);
    const loading = ref(true);
    const scrollShell = ref(null);
    const showScrollFade = ref(false);
    const cancelingSlug = ref(null);
    let tableWrapperEl = null;
    let resizeObserver = null;

    const fetchPaymentsData = async () => {
      loading.value = true;
      try {
        const response = await axios.get(`${url}/payments`, setHeaders());
        paymentsData.value = response.data.map((p) => ({
          id: p.id,
          slug: p.ticket?.slug || null,
          event_title: p.ticket?.event?.title || "—",
          attendee_name: p.ticket?.user?.name || "—",
          attendee_email: p.ticket?.user?.email || "",
          ticket_type: p.ticket?.ticket_type || "—",
          amount: p.amount,
          payment_status: p.payment_status,
          payment_method: p.payment_method,
          created_at: p.created_at,
        }));
      } catch (error) {
        console.error(error);
      } finally {
        loading.value = false;
      }
    };

    const canCancel = (item) => {
      return (
        !!item.slug &&
        (item.payment_status === "paid" || item.payment_status === "pending")
      );
    };

    const cancelPayment = async (item) => {
      if (!window.confirm("Cancel this payment? This cannot be undone.")) {
        return;
      }
      cancelingSlug.value = item.slug;
      const minDelay = new Promise((resolve) => setTimeout(resolve, 600));
      try {
        await Promise.all([
          axios.delete(`${url}/payments/${item.slug}`, setHeaders()),
          minDelay,
        ]);
        const target = paymentsData.value.find((p) => p.slug === item.slug);
        if (target) target.payment_status = "canceled";
        toast.success("Payment has been cancelled.", {
          position: "top-right",
          timeout: 3000,
        });
      } catch (error) {
        await minDelay;
        console.error(error);
        toast.error("Could not cancel the payment.", {
          position: "top-right",
          timeout: 3000,
        });
      } finally {
        cancelingSlug.value = null;
      }
    };

    const formatCurrency = (amount) => {
      return `UGX ${Number(amount || 0).toLocaleString()}`;
    };

    const statusClass = (status) => {
      switch (status) {
        case "paid":
          return "status-paid";
        case "pending":
          return "status-pending";
        case "canceled":
          return "status-canceled";
        case "failed":
          return "status-failed";
        default:
          return "status-pending";
      }
    };

    const checkScreenSize = () => {
      isSmallScreen.value = window.innerWidth < 600;
    };

    const updateScrollFade = () => {
      if (!tableWrapperEl) {
        showScrollFade.value = false;
        return;
      }
      const { scrollLeft, clientWidth, scrollWidth } = tableWrapperEl;
      showScrollFade.value = scrollLeft + clientWidth < scrollWidth - 1;
    };

    const attachScrollWatcher = () => {
      tableWrapperEl = scrollShell.value?.querySelector(".v-table__wrapper") || null;
      if (!tableWrapperEl) return;

      tableWrapperEl.addEventListener("scroll", updateScrollFade);
      resizeObserver = new ResizeObserver(updateScrollFade);
      resizeObserver.observe(tableWrapperEl);
      updateScrollFade();
    };

    onMounted(async () => {
      checkScreenSize();
      window.addEventListener("resize", checkScreenSize);
      await fetchPaymentsData();
      await nextTick();
      attachScrollWatcher();
    });

    onBeforeUnmount(() => {
      window.removeEventListener("resize", checkScreenSize);
      if (tableWrapperEl) {
        tableWrapperEl.removeEventListener("scroll", updateScrollFade);
      }
      if (resizeObserver) {
        resizeObserver.disconnect();
      }
    });

    return {
      paymentsData,
      search,
      isSmallScreen,
      loading,
      scrollShell,
      showScrollFade,
      cancelingSlug,
      formatCurrency,
      formatDateTime,
      statusClass,
      canCancel,
      cancelPayment,
      isOrganizer,
    };
  },
};
</script>

<style>
.search-input {
  width: 300px;
}

.table-scroll-shell {
  position: relative;
}

.table-scroll-shell::after {
  content: "";
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  width: 28px;
  background: linear-gradient(to right, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.95));
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.15s ease;
}

.table-scroll-shell.show-scroll-fade::after {
  opacity: 1;
}

.truncate-cell {
  max-width: 160px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

@media (max-width: 600px) {
  .truncate-cell {
    max-width: 120px;
  }
}

.status-badge {
  display: inline-block;
  padding: 0.2rem 0.65rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: capitalize;
}

.status-paid {
  background: #d1fae5;
  color: #065f46;
}

.status-pending {
  background: #fef3c7;
  color: #92400e;
}

.status-canceled {
  background: #e5e7eb;
  color: #374151;
}

.status-failed {
  background: #fee2e2;
  color: #991b1b;
}

.row-spinner {
  display: inline-block;
  width: 1rem;
  height: 1rem;
  border: 2px solid rgba(79, 70, 229, 0.25);
  border-top-color: #4f46e5;
  border-radius: 50%;
  animation: row-spin 0.7s linear infinite;
  vertical-align: middle;
}

@keyframes row-spin {
  to {
    transform: rotate(360deg);
  }
}
</style>
