<template>
  <div
    class="fixed inset-0 bg-black/50 z-50 flex items-start sm:items-center justify-center p-4 overflow-y-auto"
    @click.self="$emit('close')"
  >
    <div class="bg-white rounded-lg w-full max-w-xl my-8 p-8 relative">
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

      <h1 class="text-2xl font-semibold mb-4">{{ isEditMode ? "Edit Attendee" : "Add Attendee" }}</h1>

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
            placeholder="Enter name"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
        </div>

        <div class="mb-4">
          <label for="email" class="block text-[#5a7184] font-semibold mb-2">Email</label>
          <input
            type="email"
            id="email"
            v-model="formData.email"
            @input="clearError('email')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.email, 'border-[#c3cad9]': !errors.email }"
            placeholder="Enter email"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
        </div>

        <div class="mb-4">
          <label for="phone" class="block text-[#5a7184] font-semibold mb-2">Phone</label>
          <input
            type="tel"
            id="phone"
            v-model="formData.phone"
            @input="clearError('phone')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.phone, 'border-[#c3cad9]': !errors.phone }"
            placeholder="Enter phone"
          />
          <p v-if="errors.phone" class="text-red-500 text-sm mt-1">{{ errors.phone }}</p>
        </div>

        <div v-if="!isEditMode" class="mb-4">
          <label for="event_id" class="block text-[#5a7184] font-semibold mb-2">Event</label>
          <select
            id="event_id"
            v-model="formData.event_id"
            @change="clearError('event_id')"
            class="role-select w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.event_id, 'border-[#c3cad9]': !errors.event_id }"
          >
            <option disabled value="choose-event">Choose event</option>
            <option v-for="event in events" :key="event.id" :value="event.id">
              {{ event.title }}
            </option>
          </select>
          <p v-if="errors.event_id" class="text-red-500 text-sm mt-1">{{ errors.event_id }}</p>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <span v-if="isLoading" class="spinner" aria-hidden="true"></span>
          {{ isLoading ? "saving..." : (isEditMode ? "Update attendee" : "Add attendee") }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, computed, onMounted, ref } from "vue";
import axios from "axios";
import { setHeaders, url } from "../api";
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
      name: "",
      email: "",
      phone: "",
      event_id: "choose-event",
    });

    const events = ref([]);
    const errors = reactive({});
    const isLoading = ref(false);

    const clearError = (field) => {
      if (errors[field]) {
        errors[field] = "";
      }
    };

    const isValid = () => {
      let valid = true;

      if (formData.name.trim() === "") {
        errors.name = "Name is required";
        valid = false;
      } else {
        errors.name = "";
      }

      if (formData.email.trim() === "") {
        errors.email = "Email is required";
        valid = false;
      } else {
        errors.email = "";
      }

      if (formData.phone.trim() === "") {
        errors.phone = "Phone is required";
        valid = false;
      } else {
        errors.phone = "";
      }

      if (!isEditMode.value && String(formData.event_id) === "choose-event") {
        errors.event_id = "Event is required";
        valid = false;
      } else {
        errors.event_id = "";
      }

      return valid;
    };

    const fetchEventsData = async () => {
      try {
        const response = await axios.get(`${url}/events/manage`, setHeaders());
        events.value = response.data.events;
      } catch (error) {
        console.error(error);
      }
    };

    const fetchAttendeeData = async () => {
      try {
        const response = await axios.get(`${url}/attendees/edit/${props.slug}`, setHeaders());
        const { name, email, phone, event_id } = response.data.attendee;
        formData.name = name;
        formData.email = email;
        formData.phone = phone;
        formData.event_id = event_id;
      } catch (error) {
        console.error(error);
        toast.error("Unable to load this attendee.", { position: "top-right", timeout: 3000 });
        emit("close");
      }
    };

    onMounted(() => {
      if (isEditMode.value) {
        fetchAttendeeData();
      } else {
        fetchEventsData();
      }
    });

    const applyServerErrors = (serverErrors) => {
      errors.name = serverErrors.name ? serverErrors.name[0] : "";
      errors.email = serverErrors.email ? serverErrors.email[0] : "";
      errors.phone = serverErrors.phone ? serverErrors.phone[0] : "";
      errors.event_id = serverErrors.event_id ? serverErrors.event_id[0] : "";
    };

    const submitHandler = async () => {
      if (!isValid()) return;

      isLoading.value = true;
      try {
        if (isEditMode.value) {
          await axios.patch(
            `${url}/attendees/update/${props.slug}`,
            {
              name: formData.name,
              email: formData.email,
              phone: formData.phone,
              event_id: formData.event_id,
            },
            setHeaders(),
          );
          toast.success("Attendee has been updated.", { position: "top-right", timeout: 3000 });
        } else {
          await axios.post(
            `${url}/attendees`,
            {
              name: formData.name,
              email: formData.email,
              phone: formData.phone,
              event_id: formData.event_id,
            },
            setHeaders(),
          );
          toast.success("Attendee has been created.", { position: "top-right", timeout: 3000 });
        }

        emit("saved");
        emit("close");
      } catch (error) {
        if (error.response?.data?.errors) {
          applyServerErrors(error.response.data.errors);
        } else {
          toast.error("Could not save the attendee.", { position: "top-right", timeout: 3000 });
        }
      } finally {
        isLoading.value = false;
      }
    };

    return {
      isEditMode,
      formData,
      events,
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
