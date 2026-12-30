<template>
  <div class="modal-backdrop min-h-screen flex items-center justify-center p-4">
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="relative max-w-[440px] w-full auth-card">
      <button
        type="button"
        @click="close"
        aria-label="Close"
        class="absolute -top-3 -right-3 h-9 w-9 rounded-full bg-white shadow-md flex items-center justify-center text-gray-500 hover:text-gray-800 transition z-10"
      >
        <i class="fas fa-xmark"></i>
      </button>

      <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-10">
        <div class="flex flex-col items-center mb-7">
          <img src="/images/logo-icon.svg" alt="Ratiba" class="h-12 w-12 rounded-2xl shadow-sm" />
          <h1 class="text-2xl font-bold text-gray-900 mt-4">Create your account</h1>
          <p class="text-sm text-gray-500 mt-1">Join Ratiba &mdash; it only takes a minute</p>
        </div>
        <form @submit.prevent="submitHandler">
          <div class="mb-3">
            <label for="name" class="text-gray-700 font-semibold block mb-2 text-sm"
              >Name <span class="text-red-500">*</span></label
            >
            <input
              type="text"
              id="name"
              v-model="formData.name"
              @input="clearError('name')"
              class="pill-input w-full px-5 py-4 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
              :class="errors.name ? 'border-red-500' : 'border-transparent'"
              placeholder="Enter name"
            />
            <p v-if="errors.name" class="text-red-500 text-xs mt-1 ml-4">
              {{ errors.name }}
            </p>
          </div>
          <div class="mb-3">
            <label for="email" class="text-gray-700 font-semibold block mb-2 text-sm"
              >Email <span class="text-red-500">*</span></label
            >
            <input
              type="email"
              id="email"
              v-model="formData.email"
              @input="clearError('email')"
              class="pill-input w-full px-5 py-4 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
              :class="errors.email ? 'border-red-500' : 'border-transparent'"
              placeholder="Enter email"
            />
            <p v-if="errors.email" class="text-red-500 text-xs mt-1 ml-4">
              {{ errors.email }}
            </p>
          </div>
          <div class="mb-5">
            <label for="password" class="text-gray-700 font-semibold block mb-2 text-sm"
              >Password <span class="text-red-500">*</span></label
            >
            <input
              type="password"
              id="password"
              v-model="formData.password"
              @input="clearError('password')"
              class="pill-input w-full px-5 py-4 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
              :class="errors.password ? 'border-red-500' : 'border-transparent'"
              placeholder="Enter password"
            />
            <p v-if="errors.password" class="text-red-500 text-xs mt-1 ml-4">
              {{ errors.password }}
            </p>
          </div>
          <p v-if="errors.general" class="text-red-500 text-sm mb-4 text-center">
            {{ errors.general }}
          </p>
          <p class="text-xs text-gray-500 mb-5 text-center">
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
            class="pill-input w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base py-4 rounded-full transition disabled:opacity-70"
          >
            Sign Up
          </button>
        </form>
        <p class="text-center text-sm text-gray-600 mt-6">
          Already have an account?
          <router-link to="/login" class="text-indigo-600 hover:text-indigo-800 font-semibold"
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

    const close = () => {
      router.push(route.query.redirect || "/");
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

    return { formData, errors, isLoading, clearError, submitHandler, close };
  },
};
</script>

<style scoped>
.modal-backdrop {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, #4338ca, #7c3aed);
}

.auth-orb {
  position: absolute;
  border-radius: 9999px;
  filter: blur(60px);
  opacity: 0.5;
  pointer-events: none;
}

.auth-orb-1 {
  width: 320px;
  height: 320px;
  top: -110px;
  left: -80px;
  background: radial-gradient(circle, rgba(236, 72, 153, 0.6), transparent 70%);
}

.auth-orb-2 {
  width: 300px;
  height: 300px;
  bottom: -100px;
  right: -80px;
  background: radial-gradient(circle, rgba(56, 189, 248, 0.5), transparent 70%);
}

.pill-input {
  height: 56px;
}

.auth-card {
  animation: authCardIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes authCardIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@media (prefers-reduced-motion: reduce) {
  .auth-card {
    animation: none;
  }
}
</style>
