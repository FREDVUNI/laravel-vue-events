<template>
  <div class="bg-gray-100 min-h-screen py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <router-link to="/" class="text-indigo-600 hover:text-indigo-800"
        >&larr; Back to events</router-link
      >

      <div v-if="loading" class="text-center py-20 text-gray-600">
        Loading event...
      </div>

      <div v-else-if="error" class="text-center py-20 text-red-600">
        {{ error }}
      </div>

      <div v-else-if="event" class="bg-white rounded-lg shadow mt-6 overflow-hidden">
        <img
          :src="eventImageUrl(event.image)"
          :alt="event.title"
          class="w-full h-96 object-cover"
          @error="onImageError"
        />
        <div class="p-8">
          <h1 class="text-3xl font-bold text-gray-800">{{ event.title }}</h1>
          <p class="mt-2 text-gray-500">
            {{ formatDate(event.start_date) }} &mdash;
            {{ formatDate(event.end_date) }}
          </p>
          <p v-if="event.location" class="mt-1 text-gray-500">
            {{ event.location }}
          </p>
          <p class="mt-6 text-gray-700 whitespace-pre-line">
            {{ event.description }}
          </p>

          <div class="mt-8 pt-8 border-t border-gray-200">
            <div v-if="rsvpSuccess" class="text-green-700 font-semibold">
              You're registered for this event! A confirmation has been
              recorded under {{ rsvpForm.email }}.
            </div>

            <div v-else-if="!authStore.isAuthenticated" class="text-center">
              <p class="text-gray-600 mb-4">
                Sign in to register for this event.
              </p>
              <router-link
                :to="{ path: '/login', query: { redirect: $route.fullPath } }"
                class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded mr-2"
                >Sign In</router-link
              >
              <router-link
                :to="{ path: '/signup', query: { redirect: $route.fullPath } }"
                class="inline-block text-indigo-600 hover:text-indigo-800 font-semibold py-2 px-4"
                >Create an account</router-link
              >
            </div>

            <form v-else @submit.prevent="submitRsvp">
              <h2 class="text-xl font-bold text-gray-800 mb-4">
                Register for this event
              </h2>
              <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2"
                  >Name</label
                >
                <input
                  type="text"
                  v-model="rsvpForm.name"
                  class="w-full px-4 py-2 rounded-lg border border-gray-300"
                  placeholder="Your full name"
                />
                <p v-if="rsvpErrors.name" class="text-red-500 text-xs mt-1">
                  {{ rsvpErrors.name }}
                </p>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2"
                  >Email</label
                >
                <input
                  type="email"
                  v-model="rsvpForm.email"
                  class="w-full px-4 py-2 rounded-lg border border-gray-300"
                  placeholder="you@example.com"
                />
                <p v-if="rsvpErrors.email" class="text-red-500 text-xs mt-1">
                  {{ rsvpErrors.email }}
                </p>
              </div>
              <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2"
                  >Phone</label
                >
                <input
                  type="tel"
                  v-model="rsvpForm.phone"
                  class="w-full px-4 py-2 rounded-lg border border-gray-300"
                  placeholder="07xxxxxxxx"
                />
                <p v-if="rsvpErrors.phone" class="text-red-500 text-xs mt-1">
                  {{ rsvpErrors.phone }}
                </p>
              </div>
              <p v-if="rsvpErrors.general" class="text-red-500 text-sm mb-4">
                {{ rsvpErrors.general }}
              </p>
              <button
                type="submit"
                :disabled="rsvpLoading"
                class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded disabled:opacity-70"
              >
                {{ rsvpLoading ? "Registering..." : "Register" }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";
import { url, setHeaders } from "./api";

export default {
  name: "EventDetails",
  data() {
    return {
      event: null,
      loading: true,
      error: null,
      rsvpForm: {
        name: "",
        email: "",
        phone: "",
      },
      rsvpErrors: {},
      rsvpLoading: false,
      rsvpSuccess: false,
    };
  },
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
  mounted() {
    this.fetchEvent();
    if (this.authStore.user?.name) this.rsvpForm.name = this.authStore.user.name;
    if (this.authStore.user?.email) this.rsvpForm.email = this.authStore.user.email;
  },
  methods: {
    async submitRsvp() {
      this.rsvpErrors = {};
      this.rsvpLoading = true;
      try {
        await axios.post(
          `${url}/attendees`,
          {
            name: this.rsvpForm.name,
            email: this.rsvpForm.email,
            phone: this.rsvpForm.phone,
            slug: this.rsvpForm.name,
            event_id: this.event.id,
          },
          setHeaders()
        );
        this.rsvpSuccess = true;
      } catch (error) {
        if (error.response?.data?.errors) {
          const apiErrors = error.response.data.errors;
          this.rsvpErrors.name = apiErrors.name ? apiErrors.name[0] : "";
          this.rsvpErrors.email = apiErrors.email ? apiErrors.email[0] : "";
          this.rsvpErrors.phone = apiErrors.phone ? apiErrors.phone[0] : "";
        } else {
          this.rsvpErrors.general = "Something went wrong. Please try again.";
        }
      } finally {
        this.rsvpLoading = false;
      }
    },

    async fetchEvent() {
      this.loading = true;
      this.error = null;
      try {
        const apiUrl = import.meta.env.VITE_API_URL;
        const { data } = await axios.get(
          `${apiUrl}/events/show/${this.$route.params.slug}`
        );
        this.event = data.event;
      } catch (error) {
        this.error = "This event could not be found.";
      } finally {
        this.loading = false;
      }
    },

    formatDate(date) {
      return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
      });
    },

    eventImageUrl(image) {
      if (!image) return "/images/event-placeholder.svg";
      if (/^https?:\/\//i.test(image)) return image;
      const apiUrl = import.meta.env.VITE_API_URL || "";
      return `${apiUrl.replace(/\/api\/?$/, "")}/uploads/events/${image}`;
    },

    onImageError(event) {
      event.target.src = "/images/event-placeholder.svg";
    },
  },
};
</script>
