<template>
  <div class="container max-w-md mx-auto py-8 h-full">
    <div class="max-w-xl mx-auto bg-white rounded-lg overflow-hidden p-8">
      <h1 class="text-2xl font-semibold mb-4">Profile</h1>
      <div class="mb-8">
        <div
          class="w-20 h-20 rounded-full bg-indigo-500 text-white flex items-center justify-center text-2xl font-semibold"
        >
          {{ initials }}
        </div>
      </div>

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
          <label
            for="currentRole"
            class="block text-[#5a7184] font-semibold mb-2"
            >Current Role</label
          >
          <p>{{ formData.role }}</p>
        </div>

        <!-- Password Field -->
        <div class="mb-4">
          <label for="password" class="block text-[#5a7184] font-semibold mb-2"
            >New Password</label
          >
          <input
            type="password"
            id="password"
            ref="passwordInput"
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
          :disabled="!isValid() || isLoading"
          class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold text-lg py-2 px-4 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed"
        >
          Update Profile
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { reactive, computed, ref, onMounted, nextTick } from "vue";
import axios from "axios";
import { toast } from "vue3-toastify";
import { useRoute } from "vue-router";
import { url, setHeaders } from "../api";

export default {
  setup() {
    const route = useRoute();
    const formData = reactive({
      id: "",
      name: "",
      email: "",
      role: "",
      password: "",
    });

    const errors = reactive({});
    const isLoading = ref(false);
    const passwordInput = ref(null);

    const initials = computed(() => {
      if (!formData.name) return "?";
      return formData.name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part[0].toUpperCase())
        .join("");
    });

    const clearError = (field) => {
      if (errors[field]) {
        errors[field] = "";
      }
    };

    const isValid = () => {
      return formData.name.trim() !== "" && formData.email.trim() !== "";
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
        return;
      }

      isLoading.value = true;
      try {
        const payload = {
          name: formData.name,
          email: formData.email,
        };
        if (formData.password.trim() !== "") {
          payload.password = formData.password;
        }

        await axios.patch(`${url}/auth/profile`, payload, setHeaders());
        formData.password = "";
        toast.success("Your profile has been updated.", {
          position: "top-right",
          timeout: 3000,
        });
      } catch (error) {
        if (error.response?.data?.errors) {
          const apiErrors = error.response.data.errors;
          errors.name = apiErrors.name ? apiErrors.name[0] : "";
          errors.email = apiErrors.email ? apiErrors.email[0] : "";
          errors.password = apiErrors.password ? apiErrors.password[0] : "";
        } else {
          toast.error("Could not update your profile. Please try again.", {
            position: "top-right",
            timeout: 3000,
          });
        }
      } finally {
        isLoading.value = false;
      }
    };

    const fetchUserData = async () => {
      try {
        const response = await axios.get(`${url}/auth/user`, setHeaders());
        formData.id = response.data.id;
        formData.name = response.data.name;
        formData.email = response.data.email;
        formData.role = response.data.role;
        formData.password = "";
      } catch (error) {
        console.error(error.response.data);
      }
    };

    onMounted(async () => {
      await fetchUserData();
      if (route.query.focus === "password") {
        await nextTick();
        passwordInput.value?.focus();
        passwordInput.value?.scrollIntoView({ block: "center", behavior: "smooth" });
      }
    });

    return {
      formData,
      errors,
      isLoading,
      initials,
      passwordInput,
      clearError,
      isValid,
      submitHandler,
      fetchUserData,
    };
  },
};
</script>
