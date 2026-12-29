<template>
  <div class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-sm w-full bg-white rounded-lg shadow p-8">
      <router-link to="/" class="text-indigo-600 hover:text-indigo-800 text-sm"
        >&larr; Back to home</router-link
      >
      <h1 class="text-2xl font-bold text-center text-gray-800 mb-8 mt-4">
        Create your account
      </h1>
      <form @submit.prevent="submitHandler">
        <div class="mb-4">
          <label for="name" class="text-gray-700 font-semibold block mb-2"
            >Name</label
          >
          <input
            type="text"
            id="name"
            v-model="formData.name"
            @input="clearError('name')"
            class="w-full px-4 py-2 rounded-lg border placeholder-gray-400"
            :class="{
              'border-red-500': errors.name,
              'border-gray-300': !errors.name,
            }"
            placeholder="Enter name"
          />
          <p v-if="errors.name" class="text-red-500 text-xs mt-1">
            {{ errors.name }}
          </p>
        </div>
        <div class="mb-4">
          <label for="email" class="text-gray-700 font-semibold block mb-2"
            >Email</label
          >
          <input
            type="email"
            id="email"
            v-model="formData.email"
            @input="clearError('email')"
            class="w-full px-4 py-2 rounded-lg border placeholder-gray-400"
            :class="{
              'border-red-500': errors.email,
              'border-gray-300': !errors.email,
            }"
            placeholder="Enter email"
          />
          <p v-if="errors.email" class="text-red-500 text-xs mt-1">
            {{ errors.email }}
          </p>
        </div>
        <div class="mb-6">
          <label for="password" class="text-gray-700 font-semibold block mb-2"
            >Password</label
          >
          <input
            type="password"
            id="password"
            v-model="formData.password"
            @input="clearError('password')"
            class="w-full px-4 py-2 rounded-lg border placeholder-gray-400"
            :class="{
              'border-red-500': errors.password,
              'border-gray-300': !errors.password,
            }"
            placeholder="Enter password"
          />
          <p v-if="errors.password" class="text-red-500 text-xs mt-1">
            {{ errors.password }}
          </p>
        </div>
        <p v-if="errors.general" class="text-red-500 text-sm mb-4">
          {{ errors.general }}
        </p>
        <p class="text-xs text-gray-500 mb-4">
          By signing up, you agree to our
          <router-link to="/terms" class="text-indigo-600 hover:text-indigo-800"
            >Terms and Conditions</router-link
          >
          and
          <router-link to="/privacy" class="text-indigo-600 hover:text-indigo-800"
            >Privacy Policy</router-link
          >.
        </p>
        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded disabled:opacity-70"
        >
          Sign Up
        </button>
      </form>
      <p class="text-center text-sm text-gray-600 mt-6">
        Already have an account?
        <router-link to="/login" class="text-indigo-600 hover:text-indigo-800"
          >Sign in</router-link
        >
      </p>
    </div>
  </div>
</template>

<script>
import { reactive, ref } from "vue";
import axios from "axios";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "../stores/authStore";
import { url } from "./api";

export default {
  name: "Signup",
  setup() {
    const router = useRouter();
    const route = useRoute();
    const authStore = useAuthStore();

    const formData = reactive({
      name: "",
      email: "",
      password: "",
    });
    const errors = reactive({});
    const isLoading = ref(false);

    const clearError = (field) => {
      if (errors[field]) errors[field] = "";
    };

    const submitHandler = async () => {
      errors.general = "";
      isLoading.value = true;
      try {
        const { data } = await axios.post(`${url}/auth/signup`, {
          name: formData.name,
          email: formData.email,
          password: formData.password,
        });
        authStore.setToken(data.token);
        authStore.setUser(data.user);
        router.push(route.query.redirect || "/");
      } catch (error) {
        if (error.response?.data?.errors) {
          const apiErrors = error.response.data.errors;
          errors.name = apiErrors.name ? apiErrors.name[0] : "";
          errors.email = apiErrors.email ? apiErrors.email[0] : "";
          errors.password = apiErrors.password ? apiErrors.password[0] : "";
        } else {
          errors.general = "Something went wrong. Please try again.";
        }
      } finally {
        isLoading.value = false;
      }
    };

    return { formData, errors, isLoading, clearError, submitHandler };
  },
};
</script>
