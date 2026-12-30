<template>
  <section class="container mx-auto px-5 py-10">
    <v-container>
      <v-row>
        <v-col>
          <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold mb-4">
              {{ isOrganizer ? "My Attendees" : "Attendees" }}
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
              :items="attendeesData"
              :items-per-page="5"
            >
              <template v-slot:headers="{ headers }">
                <tr>
                  <th v-if="!isSmallScreen">#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th v-if="!isSmallScreen">Phone</th>
                  <th></th>
                </tr>
              </template>

              <template v-slot:item="{ item, index }">
                <tr>
                  <td v-if="!isSmallScreen">{{ index + 1 }}</td>
                  <td>{{ item.name }}</td>
                  <td class="truncate-cell" :title="item.email">{{ item.email }}</td>
                  <td v-if="!isSmallScreen">{{ item.phone }}</td>
                  <td>
                    <v-icon @click="editingSlug = item.slug" class="mx-2 cursor-pointer"
                      >mdi-pencil</v-icon
                    >
                    <v-icon @click="deleteAttendee(item.slug)" class="mx-2 cursor-pointer"
                      >mdi-delete</v-icon
                    >
                  </td>
                </tr>
              </template>
            </v-data-table>
            </div>
          </v-card>
        </v-col>
      </v-row>
    </v-container>

    <AttendeeFormModal
      v-if="showAddModal"
      @close="showAddModal = false"
      @saved="fetchattendeesData"
    />
    <AttendeeFormModal
      v-if="editingSlug"
      :slug="editingSlug"
      @close="editingSlug = null"
      @saved="fetchattendeesData"
    />
  </section>
</template>

<script>
import { ref, onMounted } from "vue";
import axios from "axios";
import { url, setHeaders } from "../api";
import { toast } from "vue3-toastify";
import { useAuthStore } from "../../stores/authStore";
import AttendeeFormModal from "./AttendeeFormModal.vue";

export default {
  components: { AttendeeFormModal },
  setup() {
    const authStore = useAuthStore();
    const isOrganizer = authStore.role === "organizer";
    const attendeesData = ref([]);
    const search = ref("");
    const isSmallScreen = ref(false);
    const showAddModal = ref(false);
    const editingSlug = ref(null);

    const headers = [
      { text: "#", value: "id" },
      { text: "Attendee", value: "attendee" },
      { text: "Date", value: "date" },
      { text: "Location", value: "location" },
      { text: "Actions", value: "actions" },
    ];

    const fetchattendeesData = async () => {
      try {
        const response = await axios.get(`${url}/attendees`, setHeaders());

        // console.log("Fetched attendees data:", response.data.attendees);
        attendeesData.value = response.data.attendees;
      } catch (error) {
        console.error(error);
      }
    };

    const deleteAttendee = async (slug) => {
      if (!window.confirm("Delete this attendee? This cannot be undone.")) {
        return;
      }
      try {
        await axios.delete(`${url}/attendees/delete/${slug}`, setHeaders());
        attendeesData.value = attendeesData.value.filter((a) => a.slug !== slug);
        toast.success("Attendee has been deleted.", {
          position: "top-right",
          timeout: 3000,
        });
      } catch (error) {
        console.error(error);
        toast.error("Could not delete the attendee.", {
          position: "top-right",
          timeout: 3000,
        });
      }
    };

    const checkScreenSize = () => {
      isSmallScreen.value = window.innerWidth < 600;
    };

    onMounted(() => {
      fetchattendeesData();
      checkScreenSize();
      window.addEventListener("resize", checkScreenSize);
    });

    return {
      attendeesData,
      search,
      headers,
      deleteAttendee,
      isSmallScreen,
      isOrganizer,
      showAddModal,
      editingSlug,
      fetchattendeesData,
    };
  },
};
</script>

<style>
.search-input {
  width: 300px;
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
</style>
