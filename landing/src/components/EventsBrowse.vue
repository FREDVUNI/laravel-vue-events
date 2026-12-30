<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-4">
        <router-link to="/" class="flex items-center gap-2 text-lg font-bold text-gray-900">
          <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
          Ratiba
        </router-link>
        <div class="hidden md:flex items-center gap-6 text-sm font-semibold text-gray-600">
          <router-link to="/" class="hover:text-gray-900">Home</router-link>
          <a href="#" @click.prevent="goHomeSection('about')" class="hover:text-gray-900">About</a>
          <router-link to="/events" class="text-indigo-600">Events</router-link>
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
              class="block px-4 py-2 text-indigo-600 font-semibold"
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

    <div class="browse-header">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">Browse</span>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">All Events</h1>
        <p class="mt-3 text-gray-600 max-w-xl mx-auto">
          Every event on Ratiba, in one place &mdash; search, filter, and find your next plan.
        </p>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5 flex flex-col lg:flex-row gap-3 lg:items-center">
        <div class="relative flex-1">
          <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
          <input
            v-model="search"
            type="text"
            placeholder="Search by title, venue, or description..."
            class="browse-search w-full pl-10 pr-4 py-3 rounded-full bg-gray-100 border-2 border-transparent text-sm placeholder-gray-500 transition focus:outline-none focus:bg-white focus:border-indigo-500"
          />
        </div>
        <div class="flex gap-2">
          <button
            v-for="opt in timeFilters"
            :key="opt.value"
            @click="timeFilter = opt.value"
            class="filter-pill"
            :class="{ 'filter-pill-active': timeFilter === opt.value }"
          >
            {{ opt.label }}
          </button>
        </div>
        <select v-model="categoryFilter" class="sort-select">
          <option value="all">All categories</option>
          <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
        </select>
        <select v-model="sortBy" class="sort-select">
          <option value="soonest">Soonest first</option>
          <option value="latest">Latest first</option>
        </select>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <p class="text-sm text-gray-500 mb-6">
        {{ loading ? "Loading events..." : showingText }}
      </p>

      <div v-if="loading" class="flex flex-col items-center justify-center py-20 text-gray-500">
        <i class="fas fa-circle-notch fa-spin text-2xl text-indigo-500 mb-3"></i>
        Loading events...
      </div>

      <div v-else-if="filteredEvents.length === 0" class="flex flex-col items-center justify-center text-center py-20">
        <div class="h-14 w-14 rounded-full bg-indigo-50 text-indigo-400 flex items-center justify-center text-2xl mb-4">
          <i class="fas fa-inbox"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-1">No events match your search</h3>
        <p class="text-gray-500 text-sm">Try a different keyword or clear your filters.</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <router-link
          v-for="event in paginatedEvents"
          :key="event.slug"
          :to="{ name: 'event-details', params: { slug: event.slug }, query: { from: 'events' } }"
          class="group block rounded-xl overflow-hidden bg-white shadow hover:shadow-xl transition-shadow duration-300"
          :class="{ 'opacity-70': isPast(event) }"
        >
          <div class="relative h-56 overflow-hidden">
            <img
              :src="eventImageUrl(event.image)"
              :alt="event.title"
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              @error="onImageError"
            />
            <span class="absolute top-3 left-3 bg-white/95 text-gray-800 text-xs font-bold px-3 py-1 rounded-full">
              {{ formatDate(event.start_date) }}
            </span>
            <span
              class="absolute bottom-3 right-3 text-xs font-bold px-3 py-1 rounded-full"
              :class="event.price ? 'bg-gray-900/80 text-white' : 'bg-emerald-500 text-white'"
            >
              {{ formatPrice(event.price) }}
            </span>
            <div v-if="eventRibbon(event)" class="ribbon" :class="eventRibbon(event).class">
              {{ eventRibbon(event).label }}
            </div>
          </div>
          <div class="p-5">
            <span v-if="event.category" class="category-tag inline-block mb-2">
              {{ event.category }}
            </span>
            <h3 class="text-lg font-bold text-gray-900 truncate">{{ event.title }}</h3>
            <p v-if="event.location" class="text-sm text-gray-500 mt-1 truncate">
              <i class="fas fa-map-marker-alt mr-1"></i>{{ event.location }}
            </p>
            <span class="inline-block mt-4 text-indigo-600 font-semibold text-sm group-hover:text-indigo-800">
              View details &rarr;
            </span>
          </div>
        </router-link>
      </div>

      <div v-if="totalPages > 1" class="flex items-center justify-center gap-2 mt-10">
        <button
          class="page-pill"
          :disabled="currentPage === 1"
          @click="currentPage--"
          aria-label="Previous page"
        >
          <i class="fas fa-chevron-left"></i>
        </button>
        <button
          v-for="page in totalPages"
          :key="page"
          class="page-pill"
          :class="{ 'page-pill-active': page === currentPage }"
          @click="currentPage = page"
        >
          {{ page }}
        </button>
        <button
          class="page-pill"
          :disabled="currentPage === totalPages"
          @click="currentPage++"
          aria-label="Next page"
        >
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>

    <SiteFooter />
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";
import { setPendingScroll } from "../scrollIntent";
import { goToAdminDashboard } from "../utils/adminHandoff";
import SiteFooter from "./Footer.vue";

export default {
  name: "EventsBrowse",
  components: { SiteFooter },
  data() {
    return {
      events: [],
      loading: true,
      search: "",
      timeFilter: "upcoming",
      categoryFilter: "all",
      sortBy: "soonest",
      currentPage: 1,
      perPage: 9,
      mobileMenuOpen: false,
      timeFilters: [
        { value: "upcoming", label: "Upcoming" },
        { value: "past", label: "Past" },
        { value: "all", label: "All" },
      ],
    };
  },
  watch: {
    filteredEvents() {
      this.currentPage = 1;
    },
  },
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
  computed: {
    isDashboardRole() {
      return this.authStore.user?.role === "admin" || this.authStore.user?.role === "organizer";
    },
    nextUpSlug() {
      const upcoming = this.events
        .filter((e) => new Date(e.start_date) > new Date())
        .sort((a, b) => new Date(a.start_date) - new Date(b.start_date));
      return upcoming.length ? upcoming[0].slug : null;
    },
    categories() {
      return [...new Set(this.events.map((e) => e.category).filter(Boolean))].sort();
    },
    filteredEvents() {
      const now = new Date();
      let list = this.events.filter((e) => {
        if (this.timeFilter === "upcoming") return new Date(e.start_date) > now;
        if (this.timeFilter === "past") return new Date(e.start_date) <= now;
        return true;
      });

      if (this.categoryFilter !== "all") {
        list = list.filter((e) => e.category === this.categoryFilter);
      }

      const q = this.search.trim().toLowerCase();
      if (q) {
        list = list.filter((e) =>
          [e.title, e.location, e.description].some((field) => field && field.toLowerCase().includes(q))
        );
      }

      list = [...list].sort((a, b) => {
        const diff = new Date(a.start_date) - new Date(b.start_date);
        return this.sortBy === "soonest" ? diff : -diff;
      });

      return list;
    },
    totalPages() {
      return Math.max(1, Math.ceil(this.filteredEvents.length / this.perPage));
    },
    paginatedEvents() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredEvents.slice(start, start + this.perPage);
    },
    showingText() {
      const total = this.filteredEvents.length;
      if (total === 0) return `Showing 0 of ${this.events.length} events`;
      const start = (this.currentPage - 1) * this.perPage + 1;
      const end = Math.min(start + this.perPage - 1, total);
      return `Showing ${start}-${end} of ${total} events`;
    },
  },
  mounted() {
    this.fetchEvents();
  },
  methods: {
    async fetchEvents() {
      this.loading = true;
      try {
        const apiUrl = import.meta.env.VITE_API_URL;
        const { data } = await axios.get(`${apiUrl}/events`);
        this.events = data.events;
      } catch (error) {
        console.error(error);
      } finally {
        this.loading = false;
      }
    },

    isPast(event) {
      return new Date(event.start_date) <= new Date();
    },

    eventRibbon(event) {
      if (this.isPast(event)) return { label: "Past", class: "ribbon-gray" };
      if (event.slug === this.nextUpSlug) return { label: "Next up", class: "ribbon-indigo" };
      const daysAway = Math.ceil((new Date(event.start_date) - new Date()) / (1000 * 60 * 60 * 24));
      if (daysAway <= 7) return { label: "This week", class: "ribbon-amber" };
      return null;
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
  },
};
</script>

<style scoped>
.browse-header {
  background: linear-gradient(180deg, #eef2ff 0%, #f9fafb 100%);
}

.browse-search {
  min-height: 48px;
}

.filter-pill {
  padding: 0.5rem 1rem;
  border-radius: 9999px;
  font-size: 0.8rem;
  font-weight: 700;
  color: #4b5563;
  background: #f3f4f6;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.filter-pill:hover {
  background: #e5e7eb;
}

.filter-pill-active {
  background: #4f46e5;
  color: #fff;
}

.sort-select {
  padding: 0.6rem 1rem;
  border-radius: 9999px;
  font-size: 0.8rem;
  font-weight: 700;
  color: #4b5563;
  background: #f3f4f6;
  border: none;
  cursor: pointer;
}

.page-pill {
  min-width: 40px;
  height: 40px;
  padding: 0 0.75rem;
  border-radius: 9999px;
  font-size: 0.85rem;
  font-weight: 700;
  color: #4b5563;
  background: #f3f4f6;
  transition: all 0.2s ease;
}

.page-pill:hover:not(:disabled) {
  background: #e5e7eb;
}

.page-pill:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

.page-pill-active {
  background: #4f46e5;
  color: #fff;
}

.ribbon {
  position: absolute;
  top: 14px;
  right: -34px;
  width: 140px;
  padding: 5px 0;
  text-align: center;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: #fff;
  transform: rotate(45deg);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
}

.ribbon-indigo {
  background: linear-gradient(135deg, #6366f1, #4338ca);
}

.ribbon-amber {
  background: linear-gradient(135deg, #fbbf24, #d97706);
}

.ribbon-gray {
  background: linear-gradient(135deg, #9ca3af, #6b7280);
}

.category-tag {
  background: #eef2ff;
  color: #4338ca;
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.02em;
  padding: 0.2rem 0.65rem;
  border-radius: 9999px;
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
