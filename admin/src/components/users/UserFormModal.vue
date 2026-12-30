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

      <h1 class="text-2xl font-semibold mb-4">{{ isEditMode ? "Edit User" : "Add User" }}</h1>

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
          <label for="role" class="block text-[#5a7184] font-semibold mb-2">Role</label>
          <select
            v-model="formData.role"
            id="role"
            :disabled="isEditingSelf"
            class="role-select w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{
              'border-red-500': errors.role,
              'border-[#c3cad9]': !errors.role,
              'bg-gray-100 cursor-not-allowed': isEditingSelf,
            }"
          >
            <option value="" disabled>Select a role</option>
            <option value="admin">Admin</option>
            <option value="organizer">Organizer</option>
            <option value="attendee">Attendee</option>
          </select>
          <p v-if="isEditingSelf" class="text-gray-500 text-xs mt-1">You can't change your own role.</p>
          <p v-else-if="errors.role" class="text-red-500 text-sm mt-1">{{ errors.role }}</p>
        </div>

        <div class="mb-4">
          <label for="password" class="block text-[#5a7184] font-semibold mb-2">
            {{ isEditMode ? "New Password" : "Password" }}
          </label>
          <input
            type="password"
            id="password"
            v-model="formData.password"
            @input="clearError('password')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{ 'border-red-500': errors.password, 'border-[#c3cad9]': !errors.password }"
            :placeholder="isEditMode ? 'Leave blank to keep current password' : 'Enter password'"
          />
          <p v-if="errors.password" class="text-red-500 text-sm mt-1">{{ errors.password }}</p>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2"
        >
          <span v-if="isLoading" class="spinner" aria-hidden="true"></span>
          {{ isLoading ? "saving..." : (isEditMode ? "Update user" : "Add user") }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, ref, computed, onMounted } from "vue";
import axios from "axios";
import { toast } from "vue3-toastify";
import { url, setHeaders } from "../api";

export default {
  props: {
    userId: {
      type: [String, Number],
      default: null,
    },
  },
  emits: ["close", "saved"],
  setup(props, { emit }) {
    const isEditMode = computed(() => props.userId !== null);

    const formData = reactive({
      name: "",
      email: "",
      role: "",
      password: "",
    });

    const errors = reactive({});
    const isLoading = ref(false);
    const currentUserId = ref(null);
    const isEditingSelf = computed(
      () => isEditMode.value && currentUserId.value !== null && String(currentUserId.value) === String(props.userId),
    );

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

      if (formData.role.trim() === "") {
        errors.role = "Role is required";
        valid = false;
      } else {
        errors.role = "";
      }

      if (!isEditMode.value && formData.password.trim() === "") {
        errors.password = "Password is required";
        valid = false;
      } else {
        errors.password = "";
      }

      return valid;
    };

    const fetchUserData = async () => {
      try {
        const response = await axios.get(`${url}/users/edit/${props.userId}`, setHeaders());
        const user = response.data.user;
        formData.name = user.name;
        formData.email = user.email;
        formData.role = user.role;
      } catch (error) {
        console.error(error);
        toast.error("Unable to load this user.", { position: "top-right", timeout: 3000 });
        emit("close");
      }
    };

    const fetchCurrentUser = async () => {
      try {
        const response = await axios.get(`${url}/auth/user`, setHeaders());
        currentUserId.value = response.data.id;
      } catch (error) {
        console.error(error);
      }
    };

    onMounted(() => {
      fetchCurrentUser();
      if (isEditMode.value) {
        fetchUserData();
      }
    });

    const applyServerErrors = (serverErrors) => {
      errors.name = serverErrors.name ? serverErrors.name[0] : "";
      errors.email = serverErrors.email ? serverErrors.email[0] : "";
      errors.password = serverErrors.password ? serverErrors.password[0] : "";
      errors.role = serverErrors.role ? serverErrors.role[0] : "";
    };

    const submitHandler = async () => {
      if (!isValid()) return;

      isLoading.value = true;
      try {
        if (isEditMode.value) {
          const payload = {
            name: formData.name,
            email: formData.email,
            role: formData.role,
          };
          if (formData.password.trim() !== "") {
            payload.password = formData.password;
          }
          await axios.patch(`${url}/users/update/${props.userId}`, payload, setHeaders());
          toast.success("User has been updated.", { position: "top-right", timeout: 3000 });
        } else {
          await axios.post(
            `${url}/users`,
            {
              name: formData.name,
              email: formData.email,
              password: formData.password,
              role: formData.role,
            },
            setHeaders(),
          );
          toast.success("User has been created.", { position: "top-right", timeout: 3000 });
        }

        emit("saved");
        emit("close");
      } catch (error) {
        if (error.response?.data?.errors) {
          applyServerErrors(error.response.data.errors);
        } else {
          toast.error("Could not save the user.", { position: "top-right", timeout: 3000 });
        }
      } finally {
        isLoading.value = false;
      }
    };

    return {
      isEditMode,
      isEditingSelf,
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
