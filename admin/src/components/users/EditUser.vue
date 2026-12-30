<template>
  <div class="container max-w-md mx-auto py-8 h-full">
    <div class="max-w-xl mx-auto bg-white rounded-lg overflow-hidden p-8">
      <h1 class="text-2xl font-semibold mb-4">Edit User</h1>
      <form @submit.prevent="submitHandler">
        <!-- Name Field -->
        <div class="mb-4">
          <label for="name" class="block text-[#5a7184] font-semibold mb-2"
            >Name</label
          >
          <input
            type="name"
            id="name"
            v-model="formData.name"
            @input="clearError('name')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{
              'border-red-500': errors.name,
              'border-[#c3cad9]': !errors.name,
            }"
            placeholder="Enter name"
          />
          <p v-if="errors.name" class="text-red-500 text-xs mt-1">
            {{ errors.name }}
          </p>
        </div>

        <!-- Email Field -->
        <div class="mb-4">
          <label for="email" class="block text-[#5a7184] font-semibold mb-2"
            >Email</label
          >
          <input
            type="email"
            id="email"
            v-model="formData.email"
            @input="clearError('email')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{
              'border-red-500': errors.email,
              'border-[#c3cad9]': !errors.email,
            }"
            placeholder="Enter email"
          />
          <p v-if="errors.email" class="text-red-500 text-xs mt-1">
            {{ errors.email }}
          </p>
        </div>

        <!-- Role Field -->
        <div class="mb-4">
          <label for="role" class="block text-[#5a7184] font-semibold mb-2"
            >Role</label
          >
          <select
            v-model="formData.role"
            id="role"
            class="role-select w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{
              'border-red-500': errors.role,
              'border-[#c3cad9]': !errors.role,
            }"
          >
            <option value="" disabled>Select a role</option>
            <option value="admin">Admin</option>
            <option value="organizer">Organizer</option>
            <option value="attendee">Attendee</option>
          </select>
          <p v-if="errors.role" class="text-red-500 text-xs mt-1">
            {{ errors.role }}
          </p>
        </div>

        <!-- Password Field -->
        <div class="mb-4">
          <label for="password" class="block text-[#5a7184] font-semibold mb-2"
            >New Password</label
          >
          <input
            type="password"
            id="password"
            v-model="formData.password"
            @input="clearError('password')"
            class="w-full px-4 py-2 rounded-lg border placeholder-[#959ead] text-dark-hard"
            :class="{
              'border-red-500': errors.password,
              'border-[#c3cad9]': !errors.password,
            }"
            placeholder="Leave blank to keep current password"
          />
          <p v-if="errors.password" class="text-red-500 text-xs mt-1">
            {{ errors.password }}
          </p>
        </div>

        <button
          type="submit"
          :disabled="!isValid || isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed"
        >
          Update user
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, onMounted } from "vue";
import axios from "axios";
import { toast } from "vue3-toastify";
import { useRouter, useRoute } from "vue-router";
import { url, setHeaders } from "../api";

export default {
  setup() {
    const router = useRouter();
    const route = useRoute();
    const id = route.params.id;

    const formData = reactive({
      name: "",
      email: "",
      role: "",
      password: "",
    });

    const errors = reactive({});
    const isLoading = false;

    const clearError = (field) => {
      if (errors[field]) {
        errors[field] = "";
      }
    };

    const isValid = () => {
      return true;
    };

    const fetchUserData = async () => {
      try {
        const response = await axios.get(`${url}/users/edit/${id}`, setHeaders());
        const user = response.data.user;
        formData.name = user.name;
        formData.email = user.email;
        formData.role = user.role;
      } catch (error) {
        console.error(error);
      }
    };

    const submitHandler = async (event) => {
      event.preventDefault();
      if (!isValid()) {
        if (formData.name.trim() === "") {
          errors.name = "Name is required";
        }
        if (formData.email.trim() === "") {
          errors.email = "Email is required";
        }
        if (formData.role.trim() === "") {
          errors.role = "Role is required";
        }
        return;
      }

      try {
        const payload = {
          name: formData.name,
          email: formData.email,
          role: formData.role,
        };
        if (formData.password.trim() !== "") {
          payload.password = formData.password;
        }

        const response = await axios.patch(
          `${url}/users/update/${id}`,
          payload,
          setHeaders(),
        );

        await router.push("/users");
        toast.success("User has been updated.", {
          position: "top-right",
          timeout: 3000,
        });
      } catch (error) {
        if (
          error.response &&
          error.response.data &&
          error.response.data.errors
        ) {
          errors.name = error.response.data.errors.name
            ? error.response.data.errors.name[0]
            : "";
          errors.email = error.response.data.errors.email
            ? error.response.data.errors.email[0]
            : "";
          errors.password = error.response.data.errors.password
            ? error.response.data.errors.password[0]
            : "";
          errors.role = error.response.data.errors.role
            ? error.response.data.errors.role[0]
            : "";
        }
      }
    };

    onMounted(() => {
      fetchUserData();
    });

    return {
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
</style>
