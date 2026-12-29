<template>
  <div class="min-h-screen flex">
    <div class="hidden lg:flex lg:w-5/12 brand-panel relative flex-col justify-between p-12">
      <router-link to="/" class="flex items-center gap-2 text-white font-bold text-lg relative z-10">
        <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
        Karibu Events
      </router-link>
      <div class="relative z-10">
        <h2 class="text-3xl font-bold text-white leading-snug">
          Join Karibu Events and never miss out.
        </h2>
        <p class="mt-4 text-indigo-100">
          Create an account to RSVP to events, keep your registrations in one
          place, and hear about what's next in Kampala.
        </p>
      </div>
      <p class="relative z-10 text-indigo-200 text-sm">&copy; {{ new Date().getFullYear() }} Karibu Events</p>
    </div>

    <div class="flex-1 flex items-center justify-center px-4 py-12 bg-gray-50">
      <div class="max-w-sm w-full auth-card">
        <router-link
          to="/"
          class="lg:hidden text-indigo-600 hover:text-indigo-800 text-sm font-medium inline-flex items-center gap-1 mb-6"
          >&larr; Back to home</router-link
        >
        <div class="flex flex-col items-center lg:items-start mb-8">
          <img
            src="/images/logo-icon.svg"
            alt="Karibu Events"
            class="h-12 w-12 rounded-xl shadow-sm lg:hidden mb-4"
          />
          <h1 class="text-2xl font-bold text-gray-900">Create your account</h1>
          <p class="text-sm text-gray-500 mt-1">It only takes a minute</p>
        </div>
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
              class="w-full px-4 py-2 rounded-lg border placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent"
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
              class="w-full px-4 py-2 rounded-lg border placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent"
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
              class="w-full px-4 py-2 rounded-lg border placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent"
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
            class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg transition disabled:opacity-70"
          >
            Sign Up
          </button>
        </form>
        <p class="text-center lg:text-left text-sm text-gray-600 mt-6">
          Already have an account?
          <router-link to="/login" class="text-indigo-600 hover:text-indigo-800 font-medium"
            >Sign in</router-link
          >
        </p>
      </div>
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

<style scoped>
.brand-panel {
  background-image:
    linear-gradient(160deg, rgba(49, 46, 129, 0.92), rgba(67, 56, 202, 0.88)),
    url("https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80");
  background-size: cover;
  background-position: center;
}

.brand-panel::after {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.25), transparent 50%);
}

.auth-card {
  animation: authCardIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes authCardIn {
  from {
    opacity: 0;
    transform: translateY(24px) scale(0.98);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@media (prefers-reduced-motion: reduce) {
  .auth-card {
    animation: none;
  }
}
</style>
