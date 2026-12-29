<template>
  <div class="bg-gray-50 min-h-screen">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4">
        <router-link to="/" class="flex items-center gap-2 text-lg font-bold text-gray-900">
          <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
          Ratiba
        </router-link>

        <div class="flex items-center gap-3">
          <router-link
            to="/"
            class="hidden sm:inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 font-medium text-sm mr-2"
          >
            <i class="fas fa-arrow-left text-xs"></i> Back to events
          </router-link>
          <button
            v-if="authStore.isAuthenticated"
            @click="logout"
            class="nav-pill-ghost-static"
          >
            Sign Out
          </button>
          <template v-else>
            <router-link
              :to="{ path: '/login', query: { redirect: $route.fullPath } }"
              class="nav-pill-ghost-static"
              >Log in</router-link
            >
            <router-link
              :to="{ path: '/signup', query: { redirect: $route.fullPath } }"
              class="nav-pill-solid-static"
              >Sign up</router-link
            >
          </template>
        </div>
      </div>
    </nav>

    <div v-if="loading" class="flex flex-col items-center justify-center py-32 text-gray-500">
      <i class="fas fa-circle-notch fa-spin text-3xl text-indigo-500 mb-4"></i>
      Loading event...
    </div>

    <div v-else-if="error" class="flex flex-col items-center justify-center py-32 text-center px-4">
      <div class="h-14 w-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-2xl mb-4">
        <i class="fas fa-exclamation"></i>
      </div>
      <p class="text-gray-700 font-semibold mb-2">{{ error }}</p>
      <router-link to="/" class="text-indigo-600 hover:text-indigo-800 font-semibold"
        >&larr; Back to events</router-link
      >
    </div>

    <div v-else-if="event">
      <div class="relative h-72 sm:h-96 overflow-hidden">
        <img
          :src="eventImageUrl(event.image)"
          :alt="event.title"
          class="w-full h-full object-cover"
          @error="onImageError"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/10"></div>
        <div class="absolute bottom-0 left-0 right-0">
          <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
            <span
              class="inline-block bg-white/95 text-gray-800 text-xs font-bold px-3 py-1 rounded-full mb-4"
            >
              {{ formatDate(event.start_date) }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight">
              {{ event.title }}
            </h1>
            <p v-if="event.location" class="mt-3 text-gray-200 flex items-center gap-2 text-sm sm:text-base">
              <i class="fas fa-map-marker-alt"></i> {{ event.location }}
            </p>
          </div>
        </div>
      </div>

      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10 pb-24">
        <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-10">
          <p class="text-gray-700 whitespace-pre-line leading-relaxed">
            {{ event.description }}
          </p>

          <div class="mt-10 pt-10 border-t border-gray-100">
            <div v-if="rsvpSuccess" class="text-center py-4">
              <div
                class="mx-auto h-14 w-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mb-4"
              >
                <i class="fas fa-check"></i>
              </div>
              <h2 class="text-xl font-bold text-gray-900 mb-2">You're in!</h2>
              <p class="text-gray-600">
                A confirmation has been recorded under
                <strong>{{ rsvpForm.email }}</strong
                >.
              </p>
            </div>

            <div v-else-if="!authStore.isAuthenticated" class="text-center py-4">
              <div
                class="mx-auto h-14 w-14 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mb-4"
              >
                <i class="fas fa-ticket-alt"></i>
              </div>
              <h2 class="text-xl font-bold text-gray-900 mb-2">Ready to join?</h2>
              <p class="text-gray-600 mb-6">Sign in to register for this event.</p>
              <div class="flex flex-wrap items-center justify-center gap-3">
                <router-link
                  :to="{ path: '/login', query: { redirect: $route.fullPath } }"
                  class="nav-pill-ghost-static"
                  >Log in</router-link
                >
                <router-link
                  :to="{ path: '/signup', query: { redirect: $route.fullPath } }"
                  class="nav-pill-solid-static"
                  >Create an account</router-link
                >
              </div>
            </div>

            <form v-else @submit.prevent="submitRsvp">
              <h2 class="text-xl font-bold text-gray-900 mb-6">Register for this event</h2>
              <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2 text-sm"
                  >Name <span class="text-red-500">*</span></label
                >
                <input
                  type="text"
                  v-model="rsvpForm.name"
                  class="pill-input w-full px-5 py-3 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
                  :class="rsvpErrors.name ? 'border-red-500' : 'border-transparent'"
                  placeholder="Your full name"
                />
                <p v-if="rsvpErrors.name" class="text-red-500 text-xs mt-1 ml-1">
                  {{ rsvpErrors.name }}
                </p>
              </div>
              <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2 text-sm"
                  >Email <span class="text-red-500">*</span></label
                >
                <input
                  type="email"
                  v-model="rsvpForm.email"
                  class="pill-input w-full px-5 py-3 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
                  :class="rsvpErrors.email ? 'border-red-500' : 'border-transparent'"
                  placeholder="you@example.com"
                />
                <p v-if="rsvpErrors.email" class="text-red-500 text-xs mt-1 ml-1">
                  {{ rsvpErrors.email }}
                </p>
              </div>
              <div class="mb-7">
                <label class="block text-gray-700 font-semibold mb-2 text-sm"
                  >Phone <span class="text-red-500">*</span></label
                >
                <input
                  type="tel"
                  v-model="rsvpForm.phone"
                  class="pill-input w-full px-5 py-3 text-base rounded-full bg-gray-100 border-2 placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
                  :class="rsvpErrors.phone ? 'border-red-500' : 'border-transparent'"
                  placeholder="07xxxxxxxx"
                />
                <p v-if="rsvpErrors.phone" class="text-red-500 text-xs mt-1 ml-1">
                  {{ rsvpErrors.phone }}
                </p>
              </div>
              <p v-if="rsvpErrors.general" class="text-red-500 text-sm mb-4">
                {{ rsvpErrors.general }}
              </p>
              <button
                type="submit"
                :disabled="rsvpLoading"
                class="pill-input w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base py-3 rounded-full transition disabled:opacity-70"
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
    logout() {
      this.authStore.logout();
      this.$router.push("/");
    },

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

<style scoped>
.nav-pill-ghost-static,
.nav-pill-solid-static {
  display: inline-block;
  padding: 0.5rem 1.1rem;
  border-radius: 9999px;
  font-weight: 600;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.nav-pill-ghost-static {
  border: 1.5px solid rgba(31, 41, 55, 0.25);
  color: #1f2937;
  background: transparent;
}

.nav-pill-ghost-static:hover {
  border-color: #1f2937;
  background: rgba(31, 41, 55, 0.05);
}

.nav-pill-solid-static {
  background: #4f46e5;
  color: #fff;
  box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.5);
}

.nav-pill-solid-static:hover {
  background: #4338ca;
}

.pill-input {
  min-height: 50px;
}
</style>
