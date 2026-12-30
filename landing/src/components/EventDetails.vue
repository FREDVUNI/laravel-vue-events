<template>
  <div class="modal-backdrop min-h-screen flex flex-col" :style="backdropStyle">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-4">
        <router-link to="/" class="flex items-center gap-2 text-lg font-bold text-gray-900">
          <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
          Ratiba
        </router-link>
        <div class="hidden md:flex items-center gap-6 text-sm font-semibold text-gray-600">
          <router-link to="/" class="hover:text-gray-900">Home</router-link>
          <a href="#" @click.prevent="goHomeSection('about')" class="hover:text-gray-900">About</a>
          <router-link to="/events" class="hover:text-gray-900">Events</router-link>
          <a href="#" @click.prevent="goHomeSection('contact')" class="hover:text-gray-900">Contact</a>
        </div>
        <div class="flex items-center gap-2">
          <template v-if="authStore.isAuthenticated">
            <button v-if="isDashboardRole" @click="goToDashboard" class="nav-pill-solid-static">Dashboard</button>
            <button @click="logout" class="nav-pill-ghost-static">Sign Out</button>
          </template>
          <template v-else>
            <router-link to="/login" class="nav-pill-ghost-static">Log in</router-link>
            <router-link to="/signup" class="nav-pill-solid-static">Sign up</router-link>
          </template>
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden text-gray-600 hover:text-gray-800 focus:outline-none ml-1"
            aria-label="Toggle menu"
          >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                :class="{ hidden: mobileMenuOpen, 'inline-flex': !mobileMenuOpen }"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              ></path>
              <path
                :class="{ hidden: !mobileMenuOpen, 'inline-flex': mobileMenuOpen }"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              ></path>
            </svg>
          </button>
        </div>
      </div>
      <div :class="{ block: mobileMenuOpen, hidden: !mobileMenuOpen }" class="md:hidden w-full border-t border-gray-100">
        <ul>
          <li>
            <router-link
              to="/"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              @click="mobileMenuOpen = false"
              >Home</router-link
            >
          </li>
          <li>
            <a
              href="#"
              @click.prevent="goHomeSection('about'); mobileMenuOpen = false"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >About</a
            >
          </li>
          <li>
            <router-link
              to="/events"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              @click="mobileMenuOpen = false"
              >Events</router-link
            >
          </li>
          <li>
            <a
              href="#"
              @click.prevent="goHomeSection('contact'); mobileMenuOpen = false"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >Contact</a
            >
          </li>
          <li v-if="authStore.isAuthenticated && isDashboardRole" class="px-4 pt-2 pb-1">
            <button @click="goToDashboard" class="nav-pill-solid-static w-full text-center">Dashboard</button>
          </li>
          <li v-if="authStore.isAuthenticated" class="px-4 pt-1 pb-2">
            <button @click="logout" class="block w-full text-left text-gray-600 hover:text-gray-800">Sign Out</button>
          </li>
          <li v-else class="px-4 pt-2 pb-1 flex items-center gap-2">
            <router-link to="/login" class="nav-pill-ghost-static flex-1 text-center">Log in</router-link>
            <router-link to="/signup" class="nav-pill-solid-static flex-1 text-center">Sign up</router-link>
          </li>
        </ul>
      </div>
    </nav>

    <div class="flex-1 flex items-center justify-center p-4">
    <div class="relative max-w-4xl w-full auth-card">
      <button
        type="button"
        @click="close"
        aria-label="Close"
        class="absolute -top-3 -right-3 h-9 w-9 rounded-full bg-white shadow-md flex items-center justify-center text-gray-500 hover:text-gray-800 transition z-20"
      >
        <i class="fas fa-xmark"></i>
      </button>

      <div
        class="bg-white rounded-3xl shadow-2xl overflow-hidden max-h-[88vh]"
        :class="event ? 'flex flex-col md:grid md:grid-cols-[2fr_1.5rem_3fr]' : ''"
      >
        <div v-if="loading" class="flex flex-col items-center justify-center py-20 text-gray-500">
          <i class="fas fa-circle-notch fa-spin text-2xl text-indigo-500 mb-3"></i>
          Loading event...
        </div>

        <div v-else-if="error" class="flex flex-col items-center justify-center py-20 text-center px-6">
          <div class="h-12 w-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-xl mb-4">
            <i class="fas fa-exclamation"></i>
          </div>
          <p class="text-gray-700 font-semibold">{{ error }}</p>
        </div>

        <template v-else-if="event">
          <div
            class="relative h-48 md:h-auto bg-gray-900 bg-cover bg-center"
            :style="{ backgroundImage: `url(&quot;${eventImageUrl(event.image)}&quot;)` }"
          >
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/10"></div>
            <span class="ticket-tag absolute top-4 left-4">{{ event.category || "Event" }}</span>
            <span
              class="ticket-tag absolute top-4 right-4"
              :class="event.price ? '' : 'ticket-tag-free'"
            >
              {{ formatPrice(event.price) }}
            </span>
            <div class="absolute bottom-0 left-0 right-0 p-5">
              <span class="inline-block bg-white/90 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full">
                {{ formatDate(event.start_date) }}
              </span>
              <h1 class="text-white font-bold text-xl mt-2 leading-snug">
                {{ event.title }}
              </h1>
              <p v-if="event.location" class="text-white/80 text-xs mt-1 flex items-center gap-1">
                <i class="fas fa-map-marker-alt"></i> {{ event.location }}
              </p>
            </div>
          </div>

          <div class="hidden md:flex flex-col items-center relative">
            <span class="ticket-notch ticket-notch-top"></span>
            <div class="ticket-dash flex-1"></div>
            <span class="ticket-notch ticket-notch-bottom"></span>
          </div>

          <div class="p-6 sm:p-8 overflow-y-auto flex-1 min-h-0">
            <span class="text-xs font-bold tracking-[0.2em] uppercase text-indigo-600">About this event</span>
            <p class="mt-3 text-gray-700 text-sm whitespace-pre-line leading-relaxed">
              {{ event.description }}
            </p>

            <div class="mt-7 pt-7 border-t border-gray-100">
              <div v-if="rsvpSuccess" class="text-center py-2">
                <div
                  class="mx-auto h-12 w-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-3"
                >
                  <i class="fas fa-check"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">You're in!</h2>
                <p class="text-gray-600 text-sm">
                  A confirmation has been recorded under
                  <strong>{{ rsvpForm.email }}</strong
                  >.
                </p>
              </div>

              <div v-else-if="!authStore.isAuthenticated" class="text-center py-2">
                <div
                  class="mx-auto h-12 w-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl mb-3"
                >
                  <i class="fas fa-ticket-alt"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Ready to join?</h2>
                <p class="text-gray-600 text-sm mb-5">Sign in to register for this event.</p>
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
                <h2 class="text-lg font-bold text-gray-900 mb-5">Register for this event</h2>
                <div class="mb-4">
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
                <div class="mb-4">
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
                <div class="mb-6">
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
        </template>
      </div>
    </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";
import { url, setHeaders } from "./api";
import { setPendingScroll } from "../scrollIntent";
import { goToAdminDashboard } from "../utils/adminHandoff";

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
      mobileMenuOpen: false,
    };
  },
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
  computed: {
    isDashboardRole() {
      return this.authStore.user?.role === "admin" || this.authStore.user?.role === "organizer";
    },
    backdropStyle() {
      const image = this.event ? this.eventImageUrl(this.event.image) : "/images/event-placeholder.svg";
      return {
        backgroundImage: `linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)), url("${image}")`,
      };
    },
  },
  mounted() {
    this.fetchEvent();
    if (this.authStore.user?.name) this.rsvpForm.name = this.authStore.user.name;
    if (this.authStore.user?.email) this.rsvpForm.email = this.authStore.user.email;
  },
  methods: {
    close() {
      if (this.$route.query.from === "events") {
        this.$router.push("/events");
        return;
      }
      setPendingScroll("upcoming");
      this.$router.push("/");
    },

    goHomeSection(id) {
      setPendingScroll(id);
      this.$router.push("/");
    },

    logout() {
      this.authStore.logout();
      this.$router.push("/");
    },

    goToDashboard() {
      goToAdminDashboard(this.authStore.token, this.authStore.user?.role);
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

    formatPrice(price) {
      return !price ? "Free" : `UGX ${Number(price).toLocaleString()}`;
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
.modal-backdrop {
  background-size: cover;
  background-position: center;
}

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

.pill-input {
  min-height: 50px;
}

.ticket-tag {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  color: #fff;
  font-size: 0.65rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  padding: 0.3rem 0.65rem;
  border-radius: 9999px;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.ticket-tag-free {
  background: rgba(16, 185, 129, 0.85);
  border-color: rgba(16, 185, 129, 0.9);
}

.ticket-dash {
  width: 0;
  border-left: 2px dashed #e5e7eb;
}

.ticket-notch {
  width: 18px;
  height: 18px;
  flex-shrink: 0;
  border-radius: 50%;
  background: rgba(15, 23, 42, 0.45);
}

.ticket-notch-top {
  margin-top: -9px;
}

.ticket-notch-bottom {
  margin-bottom: -9px;
}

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
</style>
