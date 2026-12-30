<template>
  <section class="container mx-auto px-5 py-10">
    <v-container>
      <v-row>
        <v-col>
          <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold mb-4">
              {{ isOrganizer ? "My Events" : "Events" }}
            </h1>
            <button
              type="button"
              @click="showAddModal = true"
              class="bg-blue-500 text-white px-3 py-1 rounded"
            >
              Add
            </button>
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

            <div style="overflow-x: auto">
            <v-data-table
              v-model:search="search"
              :items="eventsData"
              :items-per-page="5"
            >
              <template v-slot:headers="{ headers }">
                <tr>
                  <th v-if="!isSmallScreen">#</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th v-if="!isSmallScreen">Price</th>
                  <th v-if="!isSmallScreen">Category</th>
                  <th v-if="!isSmallScreen">Start Date</th>
                  <th v-if="!isSmallScreen">End Date</th>
                  <th></th>
                </tr>
              </template>

              <template v-slot:item="{ item, index }">
                <tr>
                  <td v-if="!isSmallScreen">{{ index + 1 }}</td>
                  <td>{{ shortenDetails(item.title, 14) }}</td>
                  <td>{{ shortenDetails(item.description, 10) }}</td>
                  <td v-if="!isSmallScreen">{{ formatPrice(item.price) }}</td>
                  <td v-if="!isSmallScreen">{{ item.category || "—" }}</td>
                  <td v-if="!isSmallScreen">
                    {{ formatDateTime(item.start_date) }}
                  </td>
                  <td v-if="!isSmallScreen">
                    {{ formatDateTime(item.end_date) }}
                  </td>
                  <td>
                    <v-icon
                      v-if="deletingSlug !== item.slug"
                      @click="() => editEvent(item.slug)"
                      class="mx-2 cursor-pointer"
                      >mdi-pencil</v-icon
                    >
                    <v-icon
                      v-if="deletingSlug !== item.slug"
                      @click="() => deleteEvent(item.slug)"
                      class="mx-2 cursor-pointer"
                      >mdi-delete</v-icon
                    >
                    <span v-if="deletingSlug === item.slug" class="row-spinner mx-2" aria-label="Deleting..."></span>
                  </td>
                </tr>
              </template>
            </v-data-table>
            </div>
          </v-card>
        </v-col>
      </v-row>
    </v-container>

    <EventFormModal
      v-if="showAddModal"
      @close="showAddModal = false"
      @saved="fetchEventsData"
    />
    <EventFormModal
      v-if="editingSlug"
      :slug="editingSlug"
      @close="editingSlug = null"
      @saved="fetchEventsData"
    />
  </section>
</template>

<script>
import { ref, onMounted } from "vue";
import axios from "axios";
import { url, setHeaders } from "../api";
import { shortenDetails, formatDateTime } from "../../utils";
import { toast } from "vue3-toastify";
import { useAuthStore } from "../../stores/authStore";
import EventFormModal from "./EventFormModal.vue";

export default {
  components: { EventFormModal },
  setup() {
    const authStore = useAuthStore();
    const isOrganizer = authStore.role === "organizer";
    const eventsData = ref([]);
    const search = ref("");
    const isSmallScreen = ref(false);
    const deletingSlug = ref(null);
    const showAddModal = ref(false);
    const editingSlug = ref(null);

    const headers = [
      { text: "#", value: "id" },
      { text: "Event", value: "event" },
      { text: "Date", value: "date" },
      { text: "Description", value: "description" },
      { text: "Actions", value: "actions" },
    ];

    const fetchEventsData = async () => {
      try {
        const response = await axios.get(`${url}/events/manage`, setHeaders());
        eventsData.value = response.data.events;
      } catch (error) {
        console.error(error);
      }
    };

    const editEvent = (slug) => {
      editingSlug.value = slug;
    };

    const deleteEvent = async (slug) => {
      if (!window.confirm("Delete this event? This cannot be undone.")) {
        return;
      }
      deletingSlug.value = slug;
      const minDelay = new Promise((resolve) => setTimeout(resolve, 600));
      try {
        await Promise.all([
          axios.delete(`${url}/events/delete/${slug}`, setHeaders()),
          minDelay,
        ]);
        eventsData.value = eventsData.value.filter((e) => e.slug !== slug);
        toast.success("Event has been deleted.", {
          position: "top-right",
          timeout: 3000,
        });
      } catch (error) {
        await minDelay;
        console.error(error);
        toast.error("Could not delete the event.", {
          position: "top-right",
          timeout: 3000,
        });
      } finally {
        deletingSlug.value = null;
      }
    };

    const checkScreenSize = () => {
      isSmallScreen.value = window.innerWidth < 600;
    };

    const formatPrice = (price) => {
      return !price ? "Free" : `UGX ${Number(price).toLocaleString()}`;
    };

    onMounted(() => {
      fetchEventsData();
      checkScreenSize();
      window.addEventListener("resize", checkScreenSize);
    });

    return {
      eventsData,
      search,
      headers,
      editEvent,
      deleteEvent,
      isSmallScreen,
      deletingSlug,
      shortenDetails,
      formatDateTime,
      formatPrice,
      isOrganizer,
      showAddModal,
      editingSlug,
      fetchEventsData,
    };
  },
};
</script>

<style>
.search-input {
  width: 300px;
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
