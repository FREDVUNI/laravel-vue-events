<template>
  <section class="container mx-auto px-5 py-10">
    <v-container>
      <v-row>
        <v-col>
          <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold mb-4">Event Categories</h1>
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
                :items="categoriesData"
                :items-per-page="10"
              >
                <template v-slot:headers="{ headers }">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Date Created</th>
                    <th></th>
                  </tr>
                </template>

                <template v-slot:item="{ item, index }">
                  <tr>
                    <td>{{ index + 1 }}</td>
                    <td>{{ item.name }}</td>
                    <td>{{ formatDateTime(item.created_at) }}</td>
                    <td>
                      <v-icon @click="editingCategory = item" class="mx-2 cursor-pointer"
                        >mdi-pencil</v-icon
                      >
                      <v-icon @click="deleteCategory(item.id)" class="mx-2 cursor-pointer"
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

    <CategoryFormModal
      v-if="showAddModal"
      @close="showAddModal = false"
      @saved="fetchCategoriesData"
    />
    <CategoryFormModal
      v-if="editingCategory"
      :category="editingCategory"
      @close="editingCategory = null"
      @saved="fetchCategoriesData"
    />
  </section>
</template>

<script>
import { ref, onMounted } from "vue";
import axios from "axios";
import { url, setHeaders } from "../api";
import { toast } from "vue3-toastify";
import { formatDateTime } from "../../utils";
import CategoryFormModal from "./CategoryFormModal.vue";

export default {
  components: { CategoryFormModal },
  setup() {
    const categoriesData = ref([]);
    const search = ref("");
    const showAddModal = ref(false);
    const editingCategory = ref(null);

    const fetchCategoriesData = async () => {
      try {
        const response = await axios.get(`${url}/categories`, setHeaders());
        categoriesData.value = response.data.categories;
      } catch (error) {
        console.error(error);
      }
    };

    const deleteCategory = async (id) => {
      if (!window.confirm("Delete this event category? This cannot be undone.")) {
        return;
      }
      try {
        await axios.delete(`${url}/categories/${id}`, setHeaders());
        categoriesData.value = categoriesData.value.filter((c) => c.id !== id);
        toast.success("Event category has been deleted.", { position: "top-right", timeout: 3000 });
      } catch (error) {
        console.error(error);
        toast.error("Could not delete the event category.", { position: "top-right", timeout: 3000 });
      }
    };

    onMounted(() => {
      fetchCategoriesData();
    });

    return {
      categoriesData,
      search,
      showAddModal,
      editingCategory,
      fetchCategoriesData,
      deleteCategory,
      formatDateTime,
    };
  },
};
</script>

<style>
.search-input {
  width: 300px;
}
</style>
