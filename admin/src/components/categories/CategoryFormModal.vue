<template>
  <div
    class="fixed inset-0 bg-black/50 z-50 flex items-start sm:items-center justify-center p-4 overflow-y-auto"
    @click.self="$emit('close')"
  >
    <div class="bg-white rounded-lg w-full max-w-md my-8 p-8 relative">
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

      <h1 class="text-2xl font-semibold mb-4">{{ isEditMode ? "Edit Event Category" : "Add Event Category" }}</h1>

      <form @submit.prevent="submitHandler">
        <div class="mb-4">
          <label for="name" class="block text-[#5a7184] font-semibold mb-2">Name</label>
          <input
            type="text"
            id="name"
            v-model="formData.name"
            @input="clearError('name')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.name, 'border-[#c3cad9]': !errors.name }"
            placeholder="e.g. Health & Wellness"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <span v-if="isLoading" class="spinner" aria-hidden="true"></span>
          {{ isLoading ? "saving..." : (isEditMode ? "Save changes" : "Add event category") }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, ref, computed } from "vue";
import axios from "axios";
import { toast } from "vue3-toastify";
import { url, setHeaders } from "../api";

export default {
  props: {
    category: {
      type: Object,
      default: null,
    },
  },
  emits: ["close", "saved"],
  setup(props, { emit }) {
    const isEditMode = computed(() => !!props.category);

    const formData = reactive({
      name: props.category?.name || "",
    });

    const errors = reactive({});
    const isLoading = ref(false);

    const clearError = (field) => {
      if (errors[field]) {
        errors[field] = "";
      }
    };

    const isValid = () => {
      if (formData.name.trim() === "") {
        errors.name = "Name is required";
        return false;
      }
      return true;
    };

    const submitHandler = async () => {
      if (!isValid()) return;

      isLoading.value = true;
      try {
        if (isEditMode.value) {
          await axios.patch(`${url}/categories/${props.category.id}`, { name: formData.name }, setHeaders());
          toast.success("Event category has been updated.", { position: "top-right", timeout: 3000 });
        } else {
          await axios.post(`${url}/categories`, { name: formData.name }, setHeaders());
          toast.success("Event category has been created.", { position: "top-right", timeout: 3000 });
        }

        emit("saved");
        emit("close");
      } catch (error) {
        if (error.response?.data?.errors) {
          errors.name = error.response.data.errors.name ? error.response.data.errors.name[0] : "";
        } else {
          toast.error("Could not save the event category.", { position: "top-right", timeout: 3000 });
        }
      } finally {
        isLoading.value = false;
      }
    };

    return {
      isEditMode,
      formData,
      errors,
      isLoading,
      clearError,
      isValid,
      submitHandler,
    };
  },
};
</script>

<style scoped>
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
