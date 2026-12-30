<template>
  <div
    class="fixed inset-0 bg-black/50 z-50 flex items-start sm:items-center justify-center p-4 overflow-y-auto"
    @click.self="$emit('close')"
  >
    <div class="bg-white rounded-lg w-full max-w-3xl my-8 p-8 relative">
      <button
        type="button"
        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"
        aria-label="Close"
        @click="$emit('close')"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <h1 class="text-2xl font-semibold mb-4">{{ isEditMode ? "Edit Event" : "Add Event" }}</h1>

      <form @submit.prevent="submitHandler">
        <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="title" class="block text-[#5a7184] font-semibold mb-2">Event Title</label>
            <input
              type="text"
              id="title"
              v-model="formData.title"
              @input="clearError('title')"
              class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
              :class="{ 'border-red-500': errors.title, 'border-[#c3cad9]': !errors.title }"
              placeholder="Enter event title"
            />
            <p v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title }}</p>
          </div>

          <div>
            <label for="location" class="block text-[#5a7184] font-semibold mb-2">Location</label>
            <input
              type="text"
              id="location"
              v-model="formData.location"
              @input="clearError('location')"
              class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
              :class="{ 'border-red-500': errors.location, 'border-[#c3cad9]': !errors.location }"
              placeholder="Enter location"
            />
            <p v-if="errors.location" class="text-red-500 text-sm mt-1">{{ errors.location }}</p>
          </div>
        </div>

        <div class="mb-4">
          <label for="description" class="block text-[#5a7184] font-semibold mb-2">Description</label>
          <textarea
            id="description"
            v-model="formData.description"
            @input="clearError('description')"
            rows="4"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.description, 'border-[#c3cad9]': !errors.description }"
            placeholder="Enter event description"
          ></textarea>
          <p v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description }}</p>
        </div>

        <div class="mb-4">
          <label class="block text-[#5a7184] font-semibold mb-2">Event Image</label>
          <input
            type="file"
            id="image"
            ref="imageInput"
            @change="handleImageUpload"
            class="hidden"
            accept="image/*"
          />
          <div class="flex items-start gap-4">
            <label
              for="image"
              class="group relative flex flex-col items-center justify-center w-36 h-36 shrink-0 rounded-lg border-2 border-dashed cursor-pointer overflow-hidden transition"
              :class="errors.image ? 'border-red-400' : 'border-[#c3cad9] hover:border-indigo-400'"
            >
              <template v-if="imagePreview">
                <img :src="imagePreview" alt="Image preview" class="absolute inset-0 w-full h-full object-cover" />
                <span
                  class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold"
                >
                  Change image
                </span>
              </template>
              <template v-else>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#959ead]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mt-1 text-xs text-[#5a7184] text-center px-2">Click to upload</span>
              </template>
            </label>
            <p v-if="formData.image?.name" class="text-xs text-gray-500 truncate" :title="formData.image.name">
              {{ formData.image.name }}
            </p>
          </div>
          <p v-if="errors.image" class="text-red-500 text-sm mt-1">{{ errors.image }}</p>
        </div>

        <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="price" class="block text-[#5a7184] font-semibold mb-2">Price (UGX)</label>
            <input
              type="number"
              id="price"
              min="0"
              step="1"
              v-model.number="formData.price"
              @input="clearError('price')"
              class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
              :class="{ 'border-red-500': errors.price, 'border-[#c3cad9]': !errors.price }"
              placeholder="0 for free, e.g. 10000"
            />
            <p v-if="errors.price" class="text-red-500 text-sm mt-1">{{ errors.price }}</p>
          </div>

          <div>
            <label for="category" class="block text-[#5a7184] font-semibold mb-2">Category</label>
            <select
              id="category"
              v-model="formData.category"
              @change="clearError('category')"
              class="role-select w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
              :class="{ 'border-red-500': errors.category, 'border-[#c3cad9]': !errors.category }"
            >
              <option value="" disabled>Select a category</option>
              <option v-for="c in categories" :key="c.id" :value="c.name">{{ c.name }}</option>
            </select>
            <p v-if="errors.category" class="text-red-500 text-sm mt-1">{{ errors.category }}</p>
          </div>
        </div>

        <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="start_date" class="block text-[#5a7184] font-semibold mb-2">Start Date</label>
            <VueDatePicker
              v-model="formData.start_date"
              :config="{ format: 'Y-m-d H:i:s', enableTime: true }"
              @update:model-value="clearError('start_date')"
              class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            />
            <p v-if="errors.start_date" class="text-red-500 text-sm mt-1">{{ errors.start_date }}</p>
          </div>

          <div>
            <label for="end_date" class="block text-[#5a7184] font-semibold mb-2">End Date</label>
            <VueDatePicker
              v-model="formData.end_date"
              :config="{ format: 'Y-m-d H:i:s', enableTime: true }"
              @update:model-value="clearError('end_date')"
              class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            />
            <p v-if="errors.end_date" class="text-red-500 text-sm mt-1">{{ errors.end_date }}</p>
          </div>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <span v-if="isLoading" class="spinner" aria-hidden="true"></span>
          {{ isLoading ? (isEditMode ? "saving changes..." : "creating event...") : (isEditMode ? "Save changes" : "create event") }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, computed, onMounted, ref } from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import axios from "axios";
import { setHeaders, url } from "../api";
import { formatDate } from "../../utils";
import { toast } from "vue3-toastify";

export default {
  props: {
    slug: {
      type: String,
      default: null,
    },
  },
  emits: ["close", "saved"],
  setup(props, { emit }) {
    const isEditMode = computed(() => !!props.slug);

    const formData = reactive({
      title: "",
      location: "",
      description: "",
      image: "",
      price: 0,
      category: "",
      start_date: formatDate(new Date()),
      end_date: formatDate(new Date()),
    });

    const categories = ref([]);

    const fetchCategories = async () => {
      try {
        const response = await axios.get(`${url}/categories`, setHeaders());
        categories.value = response.data.categories;
      } catch (error) {
        console.error("Error fetching categories:", error);
      }
    };

    const errors = reactive({});
    const isLoading = ref(false);

    const clearError = (field) => {
      if (errors[field]) {
        errors[field] = "";
      }
    };

    const isValid = () => {
      let valid = true;

      if (formData.title.trim() === "") {
        errors.title = "Event title is required";
        valid = false;
      } else {
        errors.title = "";
      }

      if (formData.location.trim() === "") {
        errors.location = "Location is required";
        valid = false;
      } else {
        errors.location = "";
      }

      if (formData.description.trim() === "") {
        errors.description = "Description is required";
        valid = false;
      } else {
        errors.description = "";
      }

      const imageMissing =
        !formData.image || (typeof formData.image === "string" && formData.image.trim() === "");
      if (imageMissing) {
        errors.image = "Image / Flier is required";
        valid = false;
      } else {
        errors.image = "";
      }

      const currentDateTime = new Date();

      if (!formData.start_date || String(formData.start_date).trim() === "") {
        errors.start_date = "Start date / time is required";
        valid = false;
      } else if (new Date(formData.start_date) <= currentDateTime) {
        errors.start_date = "Start date / time must be in the future";
        valid = false;
      } else {
        errors.start_date = "";
      }

      if (!formData.end_date || String(formData.end_date).trim() === "") {
        errors.end_date = "End date / time is required";
        valid = false;
      } else if (new Date(formData.end_date) <= currentDateTime) {
        errors.end_date = "End date / time must be in the future";
        valid = false;
      } else {
        errors.end_date = "";
      }

      return valid;
    };

    const fetchEventDetails = async () => {
      try {
        const response = await axios.get(`${url}/events/edit/${props.slug}`, setHeaders());
        const event = response.data.event;
        formData.title = event.title;
        formData.location = event.location;
        formData.description = event.description;
        formData.start_date = formatDate(new Date(event.start_date));
        formData.end_date = formatDate(new Date(event.end_date));
        formData.image = event.image;
        formData.price = event.price || 0;
        formData.category = event.category || "";
      } catch (error) {
        console.error("Error fetching event details:", error);
        toast.error(error.response?.data?.message || "Unable to load this event.", {
          position: "top-right",
          timeout: 3000,
        });
        emit("close");
      }
    };

    onMounted(() => {
      fetchCategories();
      if (isEditMode.value) {
        fetchEventDetails();
      }
    });

    const applyServerErrors = (serverErrors) => {
      errors.title = serverErrors.title ? serverErrors.title[0] : "";
      errors.location = serverErrors.location ? serverErrors.location[0] : "";
      errors.description = serverErrors.description ? serverErrors.description[0] : "";
      errors.image = serverErrors.image ? serverErrors.image[0] : "";
      errors.start_date = serverErrors.start_date ? serverErrors.start_date[0] : "";
      errors.end_date = serverErrors.end_date ? serverErrors.end_date[0] : "";
      errors.price = serverErrors.price ? serverErrors.price[0] : "";
      errors.category = serverErrors.category ? serverErrors.category[0] : "";
    };

    const submitHandler = async () => {
      if (!isValid()) return;

      isLoading.value = true;
      const minDelay = new Promise((resolve) => setTimeout(resolve, 600));

      try {
        const data = new FormData();
        data.append("title", formData.title);
        data.append("location", formData.location);
        data.append("description", formData.description);
        if (!isEditMode.value || formData.image instanceof File) {
          data.append("image", formData.image);
        }
        data.append("start_date", formatDate(new Date(formData.start_date)));
        data.append("end_date", formatDate(new Date(formData.end_date)));
        data.append("price", formData.price || 0);
        data.append("category", formData.category);

        if (isEditMode.value) {
          data.append("_method", "PATCH");
          await Promise.all([
            axios.post(`${url}/events/update/${props.slug}`, data, setHeaders()),
            minDelay,
          ]);
          toast.success("Event has been updated.", { position: "top-right", timeout: 3000 });
        } else {
          await Promise.all([axios.post(`${url}/events`, data, setHeaders()), minDelay]);
          toast.success("Event has been created.", { position: "top-right", timeout: 3000 });
        }

        emit("saved");
        emit("close");
      } catch (error) {
        await minDelay;
        if (error.response?.data?.errors) {
          applyServerErrors(error.response.data.errors);
        } else {
          toast.error("Could not save the event.", { position: "top-right", timeout: 3000 });
        }
      } finally {
        isLoading.value = false;
      }
    };

    const handleImageUpload = (event) => {
      const file = event.target.files[0];

      if (!file) {
        formData.image = null;
        return;
      }

      if (!file.type.startsWith("image/")) {
        errors.image = "Only image files (gifs, png, jpg, jpeg) are allowed.";
        return;
      }

      formData.image = file;
      clearError("image");
    };

    const imagePreview = computed(() => {
      if (formData.image instanceof File) {
        return URL.createObjectURL(formData.image);
      }
      if (typeof formData.image === "string" && formData.image) {
        if (/^https?:\/\//i.test(formData.image)) return formData.image;
        return `${url.replace(/\/api\/?$/, "")}/uploads/events/${formData.image}`;
      }
      return null;
    });

    return {
      isEditMode,
      formData,
      errors,
      isLoading,
      categories,
      clearError,
      isValid,
      submitHandler,
      VueDatePicker,
      handleImageUpload,
      imagePreview,
    };
  },
};
</script>

<style scoped>
.role-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%236b7280'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 1rem;
  padding-right: 2.5rem;
}

.spinner {
  width: 1.1rem;
  height: 1.1rem;
  border: 2px solid rgba(255, 255, 255, 0.4);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
</style>
