<template>
  <div class="bg-gray-100 min-h-screen">
    <nav
      :class="{
        'bg-transparent': !mobileMenuOpen,
        'bg-white': mobileMenuOpen,
      }"
      class="fixed top-0 left-0 right-0 z-50 transition-colors duration-300 w-full"
    >
      <div
        id="header"
        :class="{ scrolled: isScrolled }"
        class="py-4"
      >
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
          <a href="#" class="flex items-center gap-2 text-lg font-bold">
            <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
            Ratiba
          </a>

          <button
            @click="toggleMobileMenu"
            class="md:hidden text-gray-600 hover:text-gray-800 focus:outline-none"
          >
            <svg
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                :class="{
                  hidden: mobileMenuOpen,
                  'inline-flex': !mobileMenuOpen,
                }"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              ></path>
              <path
                :class="{
                  hidden: !mobileMenuOpen,
                  'inline-flex': mobileMenuOpen,
                }"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              ></path>
            </svg>
          </button>
          <ul
            :class="{ hidden: mobileMenuOpen }"
            class="md:flex items-center space-x-4 hidden lg:flex"
          >
            <li>
              <a href="#" class="text-gray-600 hover:text-gray-800">Home</a>
            </li>
            <li>
              <a href="#about" @click="scrollToSection('about', $event)" class="text-gray-600 hover:text-gray-800">About</a>
            </li>
            <li>
              <router-link to="/events" class="text-gray-600 hover:text-gray-800">Events</router-link>
            </li>
            <li>
              <a href="#contact" @click="scrollToSection('contact', $event)" class="text-gray-600 hover:text-gray-800"
                >Contact</a
              >
            </li>
            <li v-if="authStore.isAuthenticated">
              <button
                @click="logout"
                class="text-gray-600 hover:text-gray-800"
              >
                Sign Out
              </button>
            </li>
            <li v-else class="flex items-center gap-2 ml-2">
              <router-link to="/login" class="nav-pill-ghost">Log in</router-link>
              <router-link to="/signup" class="nav-pill-solid">Sign up</router-link>
            </li>
          </ul>
        </div>
      </div>
      <div
        :class="{ block: mobileMenuOpen, hidden: !mobileMenuOpen }"
        class="md:hidden w-full mobile-nav-dropdown"
      >
        <ul>
          <li>
            <a
              href="#"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >Home</a
            >
          </li>
          <li>
            <a
              href="#about"
              @click="scrollToSection('about', $event)"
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
              href="#contact"
              @click="scrollToSection('contact', $event)"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >Contact</a
            >
          </li>
          <li v-if="authStore.isAuthenticated">
            <button
              @click="logout"
              class="block w-full text-left px-4 py-2 text-gray-600 hover:text-gray-800"
            >
              Sign Out
            </button>
          </li>
          <li v-else class="px-4 pt-2 pb-1 flex items-center gap-2">
            <router-link to="/login" class="nav-pill-ghost flex-1 text-center">Log in</router-link>
            <router-link to="/signup" class="nav-pill-solid flex-1 text-center">Sign up</router-link>
          </li>
        </ul>
      </div>
    </nav>

    <section
      id="hero"
      class="relative min-h-screen flex items-center justify-center text-center px-4 overflow-hidden"
    >
      <div
        class="hero-bg absolute inset-0"
        :style="{ transform: `translate3d(0, ${heroOffset}px, 0) scale(1.15)` }"
      ></div>
      <div class="hero-gradient-overlay absolute inset-0"></div>

      <div class="relative z-10 max-w-3xl mx-auto">
        <span
          class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-amber-300 mb-5"
          >Kampala, Uganda</span
        >
        <h1 class="hero-title text-5xl sm:text-7xl font-extrabold text-white leading-tight">
          Welcome to Ratiba
        </h1>
        <p class="mt-6 text-lg sm:text-xl text-gray-200 max-w-xl mx-auto">
          Discover, RSVP and show up &mdash; we bring the events to you.
        </p>
        <div class="hero-cta mt-10 flex flex-wrap items-center justify-center gap-4">
          <router-link
            to="/events"
            class="hero-btn-primary inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition"
            >Explore Events</router-link
          >
          <a
            href="#about"
            @click="scrollToSection('about', $event)"
            class="hero-btn-ghost inline-block border-2 border-white/50 hover:border-white text-white font-bold py-3 px-6 rounded-lg transition"
            >Learn More</a
          >
        </div>
      </div>

      <router-link
        v-for="(spot, index) in heroEventSpots"
        :key="spot.class"
        v-show="upcomingEvents[index]"
        :to="upcomingEvents[index] ? { name: 'event-details', params: { slug: upcomingEvents[index].slug } } : '#'"
        class="hero-event-card hidden lg:flex"
        :class="spot.class"
      >
        <span class="hero-event-thumb-wrap">
          <img
            v-if="upcomingEvents[index]"
            :src="eventImageUrl(upcomingEvents[index].image)"
            :alt="upcomingEvents[index].title"
            class="hero-event-card-img"
            @error="onImageError"
          />
        </span>
        <span v-if="upcomingEvents[index]" class="hero-event-card-text">
          <span class="hero-event-card-label">{{ formatDate(upcomingEvents[index].start_date) }}</span>
          <span class="hero-event-card-title">{{ upcomingEvents[index].title }}</span>
        </span>
        <i class="fas fa-arrow-right hero-event-arrow"></i>
      </router-link>

      <a href="#categories" @click="scrollToSection('categories', $event)" class="hero-scroll-cue" aria-label="Scroll down">
        <i class="fas fa-chevron-down"></i>
      </a>
    </section>

    <section class="bg-white border-b border-gray-100 py-10" id="stats">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          v-if="isLoadingStats"
          class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-4 divide-y sm:divide-y-0 sm:divide-x divide-gray-100"
        >
          <div v-for="n in 3" :key="n" class="stat-tile flex items-center justify-center gap-3 pt-6 sm:pt-0 first:pt-0">
            <div class="stat-icon skeleton-block"></div>
            <div>
              <div class="skeleton-block skeleton-line" style="width: 3.5rem; height: 1.3rem"></div>
              <div class="skeleton-block skeleton-line" style="width: 6rem; height: 0.7rem; margin-top: 0.4rem"></div>
            </div>
          </div>
        </div>
        <div
          v-else
          class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-4 divide-y sm:divide-y-0 sm:divide-x divide-gray-100"
          data-animate="fade-up"
        >
          <div class="stat-tile flex items-center justify-center gap-3 pt-6 sm:pt-0 first:pt-0">
            <div class="stat-icon bg-indigo-50 text-indigo-600">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div>
              <div class="stat-number">{{ statsEventsDisplay }}+</div>
              <div class="stat-label">Events Hosted</div>
            </div>
          </div>
          <div class="stat-tile flex items-center justify-center gap-3 pt-6 sm:pt-0">
            <div class="stat-icon bg-indigo-50 text-indigo-600">
              <i class="fas fa-users"></i>
            </div>
            <div>
              <div class="stat-number">{{ statsAttendeesDisplay }}+</div>
              <div class="stat-label">Attendees Welcomed</div>
            </div>
          </div>
          <div class="stat-tile flex items-center justify-center gap-3 pt-6 sm:pt-0">
            <div class="stat-icon bg-amber-50 text-amber-600">
              <i class="fas fa-bolt"></i>
            </div>
            <div>
              <div class="stat-number">&lt;1 min</div>
              <div class="stat-label">To RSVP</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-indigo-50/60 py-20" id="categories">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10" data-animate="fade-up">
          <div>
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">What's on</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 max-w-sm">
              Every kind of event
            </h2>
          </div>
          <p class="text-gray-600 sm:max-w-xs sm:text-right">
            From festivals to founder meetups &mdash; here's what's happening
            on Ratiba.
          </p>
        </div>
        <div class="category-scroll flex sm:flex-wrap gap-3 overflow-x-auto pb-3 -mx-4 px-4 sm:mx-0 sm:px-0 sm:pb-0">
          <div
            v-for="(type, index) in eventTypes"
            :key="type.label"
            class="category-pill flex items-center gap-2.5 rounded-full bg-white px-5 py-3 shadow-sm flex-shrink-0 transition-all duration-300"
            data-animate="scale"
            :style="{ transitionDelay: (index % 4) * 0.08 + 's' }"
          >
            <div
              class="h-8 w-8 rounded-full flex items-center justify-center text-sm flex-shrink-0 bg-indigo-600 text-white"
            >
              <i :class="['fas', type.icon]"></i>
            </div>
            <span class="font-semibold text-gray-800 text-sm whitespace-nowrap">{{ type.label }}</span>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-gray-50 py-24" id="about">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16 items-start">
          <div class="lg:col-span-2" data-animate="fade-right">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">How it works</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight">
              Built for organizers and attendees
            </h2>
            <p class="mt-5 text-gray-600">
              Ratiba makes it simple to publish an event, fill the room, and
              keep attendees in the loop &mdash; from the first RSVP to the
              day you show up.
            </p>
            <router-link
              to="/events"
              class="inline-flex items-center gap-2 mt-6 text-indigo-600 font-semibold hover:text-indigo-800 transition"
            >
              See what's on <i class="fas fa-arrow-right text-sm"></i>
            </router-link>
          </div>

          <div class="lg:col-span-3 divide-y divide-gray-200" data-animate="fade-left">
            <div class="flex gap-5 py-6 first:pt-0">
              <div
                class="h-12 w-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl flex-shrink-0"
              >
                <i class="fas fa-calendar-alt"></i>
              </div>
              <div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Create &amp; Manage</h3>
                <p class="text-gray-600 text-sm">
                  Publish an event in minutes and manage every detail from
                  one dashboard.
                </p>
              </div>
            </div>
            <div class="flex gap-5 py-6">
              <div
                class="h-12 w-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl flex-shrink-0"
              >
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Discover Events</h3>
                <p class="text-gray-600 text-sm">
                  Browse what's happening nearby and RSVP in a couple of
                  taps.
                </p>
              </div>
            </div>
            <div class="flex gap-5 py-6 last:pb-0">
              <div
                class="h-12 w-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl flex-shrink-0"
              >
                <i class="fas fa-users"></i>
              </div>
              <div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Know Your Attendees</h3>
                <p class="text-gray-600 text-sm">
                  Keep track of who's coming and stay in touch before the
                  big day.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white py-24" id="upcoming">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate="fade-up">
          <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">Don't miss out</span>
          <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
            What's Happening
          </h2>
          <p class="mt-4 text-gray-600">
            RSVP to an upcoming event &mdash; it only takes a minute.
          </p>
        </div>

        <div
          v-if="isLoadingEvents"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <div v-for="n in 3" :key="n" class="rounded-xl overflow-hidden bg-white shadow">
            <div class="skeleton-block" style="height: 14rem"></div>
            <div class="p-5">
              <div class="skeleton-block skeleton-line" style="width: 4rem; height: 0.8rem"></div>
              <div class="skeleton-block skeleton-line" style="width: 80%; height: 1.1rem; margin-top: 0.75rem"></div>
              <div class="skeleton-block skeleton-line" style="width: 50%; height: 0.8rem; margin-top: 0.6rem"></div>
            </div>
          </div>
        </div>

        <div v-else-if="upcomingEvents.length === 0" class="text-center text-gray-500 py-12">
          No upcoming events right now. Check back soon.
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <router-link
            v-for="(event, index) in upcomingEvents"
            :key="event.slug"
            :to="{ name: 'event-details', params: { slug: event.slug } }"
            class="group block rounded-xl overflow-hidden bg-white shadow hover:shadow-xl transition-shadow duration-300"
            data-animate="scale"
            :style="{ transitionDelay: Math.min(index, 5) * 0.1 + 's' }"
          >
            <div class="relative h-56 overflow-hidden">
              <img
                :src="eventImageUrl(event.image)"
                :alt="event.title"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                @error="onImageError"
              />
              <span
                class="absolute top-3 left-3 bg-white/95 text-gray-800 text-xs font-bold px-3 py-1 rounded-full"
              >
                {{ formatDate(event.start_date) }}
              </span>
              <span
                class="absolute bottom-3 right-3 text-xs font-bold px-3 py-1 rounded-full"
                :class="event.price ? 'bg-gray-900/80 text-white' : 'bg-emerald-500 text-white'"
              >
                {{ formatPrice(event.price) }}
              </span>
              <span
                v-if="eventRibbon(event, index)"
                class="event-tag absolute top-3 right-3"
                :class="eventRibbon(event, index).class"
              >
                {{ eventRibbon(event, index).label }}
              </span>
            </div>
            <div class="p-5">
              <span
                v-if="event.category"
                class="category-tag inline-block mb-2"
              >
                {{ event.category }}
              </span>
              <h3 class="text-lg font-bold text-gray-900 truncate">
                {{ event.title }}
              </h3>
              <p v-if="event.location" class="text-sm text-gray-500 mt-1 truncate">
                <i class="fas fa-map-marker-alt mr-1"></i>{{ event.location }}
              </p>
              <span
                class="inline-block mt-4 text-indigo-600 font-semibold text-sm group-hover:text-indigo-800"
              >
                View details &rarr;
              </span>
            </div>
          </router-link>
        </div>

        <div class="text-center mt-12" data-animate="fade-up">
          <router-link
            to="/events"
            class="inline-flex items-center gap-2 border-2 border-gray-200 hover:border-gray-300 text-gray-700 hover:text-gray-900 font-semibold px-6 py-3 rounded-full transition"
          >
            View all events <i class="fas fa-arrow-right text-sm"></i>
          </router-link>
        </div>
      </div>
    </section>

    <section class="bg-gray-50 py-24" id="contact">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="contact-card relative overflow-hidden rounded-3xl px-6 py-14 sm:px-12 lg:px-16 sm:py-16">
          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div data-animate="fade-right">
              <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4 leading-tight">
                Let's get your event noticed.
              </h2>
              <p class="text-indigo-100 max-w-md mb-10">
                Questions about an event, or want to list your own? Reach out
                and we'll get back to you.
              </p>

              <div class="flex flex-wrap items-center gap-4 mb-10">
                <a
                  href="mailto:eventsmanagement@gmail.com"
                  class="inline-flex items-center gap-2 bg-white text-indigo-700 hover:bg-indigo-50 font-bold py-3 px-6 rounded-full transition shadow-lg"
                >
                  <i class="fas fa-envelope"></i>
                  eventsmanagement@gmail.com
                </a>
              </div>

              <div class="flex gap-4">
                <a href="#" aria-label="Twitter" class="contact-social">
                  <i class="fab fa-twitter"></i>
                </a>
                <a href="#" aria-label="Facebook" class="contact-social">
                  <i class="fab fa-facebook"></i>
                </a>
                <a href="#" aria-label="Instagram" class="contact-social">
                  <i class="fab fa-instagram"></i>
                </a>
              </div>
            </div>

            <div class="hidden lg:flex justify-center" data-animate="fade-left">
              <div class="contact-panel">
                <div class="contact-panel-dots"></div>
                <i class="fas fa-paper-plane contact-panel-icon"></i>
                <p class="contact-panel-title">We reply within a day</p>
                <p class="contact-panel-sub">Organizer support, event listings &amp; partnerships</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <SiteFooter />
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";
import { consumePendingScroll } from "../scrollIntent";
import SiteFooter from "./Footer.vue";

export default {
  name: "Ratiba",
  components: { SiteFooter },
  data() {
    return {
      mobileMenuOpen: false,
      isScrolled: false,
      upcomingEvents: [],
      isLoadingEvents: true,
      isLoadingStats: true,
      heroOffset: 0,
      heroEventSpots: [
        { class: "hero-event-spot-1" },
        { class: "hero-event-spot-2" },
        { class: "hero-event-spot-3" },
      ],
      statsVisible: false,
      statsLoaded: false,
      statsAnimated: false,
      statsEventsTarget: 0,
      statsAttendeesTarget: 0,
      statsEventsDisplay: 0,
      statsAttendeesDisplay: 0,
      eventTypes: [
        { icon: "fa-music", label: "Music & Concerts" },
        { icon: "fa-laptop-code", label: "Tech & Business" },
        { icon: "fa-utensils", label: "Food & Drink" },
        { icon: "fa-dumbbell", label: "Sports & Fitness" },
        { icon: "fa-palette", label: "Arts & Culture" },
        { icon: "fa-users", label: "Community" },
        { icon: "fa-theater-masks", label: "Comedy & Entertainment" },
        { icon: "fa-graduation-cap", label: "Education & Workshops" },
      ],
    };
  },
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
  mounted() {
    window.addEventListener("scroll", this.handleScroll);
    this.fetchUpcomingEvents();
    this.fetchPublicStats();
    this.initScrollAnimations();
    this.initStatsAnimation();

    const pendingSection = consumePendingScroll();
    if (pendingSection) {
      this.$nextTick(() => requestAnimationFrame(() => this.scrollToSection(pendingSection)));
    }
  },
  beforeUnmount() {
    window.removeEventListener("scroll", this.handleScroll);
    if (this.scrollObserver) this.scrollObserver.disconnect();
  },
  methods: {
    initScrollAnimations() {
      this.scrollObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              this.scrollObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.15 },
      );
      this.observeAnimatedElements();
    },

    observeAnimatedElements() {
      this.$el
        .querySelectorAll("[data-animate]:not(.is-visible)")
        .forEach((el) => this.scrollObserver.observe(el));
    },
    logout() {
      this.authStore.logout();
      this.$router.push("/");
    },
    scrollToSection(id, event) {
      if (event) event.preventDefault();
      this.mobileMenuOpen = false;
      const el = document.getElementById(id);
      if (!el) return;
      const top = el.getBoundingClientRect().top + window.scrollY - 80;
      window.scrollTo({ top, behavior: "smooth" });
    },
    handleScroll() {
      this.isScrolled = window.scrollY > 0;
      this.heroOffset = window.scrollY * 0.3;
    },
    toggleMobileMenu() {
      this.mobileMenuOpen = !this.mobileMenuOpen;
    },

    async fetchUpcomingEvents() {
      try {
        const apiUrl = import.meta.env.VITE_API_URL;
        const { data } = await axios.get(`${apiUrl}/events/upcoming`);
        this.upcomingEvents = data.events;
        this.$nextTick(() => this.observeAnimatedElements());
      } catch (error) {
        console.error(error);
      } finally {
        this.isLoadingEvents = false;
      }
    },

    async fetchPublicStats() {
      try {
        const apiUrl = import.meta.env.VITE_API_URL;
        const { data } = await axios.get(`${apiUrl}/stats/public`);
        this.statsEventsTarget = data.events_count;
        this.statsAttendeesTarget = data.attendees_count;
        this.statsLoaded = true;
        this.isLoadingStats = false;
        this.maybeAnimateStats();
      } catch (error) {
        console.error(error);
        this.isLoadingStats = false;
      }
    },

    initStatsAnimation() {
      const statsEl = document.getElementById("stats");
      if (!statsEl) return;
      const statsObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              this.statsVisible = true;
              this.maybeAnimateStats();
              statsObserver.disconnect();
            }
          });
        },
        { threshold: 0.3 },
      );
      statsObserver.observe(statsEl);
    },

    maybeAnimateStats() {
      if (this.statsAnimated || !this.statsVisible || !this.statsLoaded) return;
      this.statsAnimated = true;

      const eventsTarget = this.statsEventsTarget;
      const attendeesTarget = this.statsAttendeesTarget;

      if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        this.statsEventsDisplay = eventsTarget;
        this.statsAttendeesDisplay = attendeesTarget;
        return;
      }

      const duration = 1200;
      const start = performance.now();
      const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        this.statsEventsDisplay = Math.round(eventsTarget * eased);
        this.statsAttendeesDisplay = Math.round(attendeesTarget * eased);
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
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

    eventRibbon(event, index) {
      if (index === 0) return { label: "Next up", class: "ribbon-indigo" };
      const daysAway = Math.ceil(
        (new Date(event.start_date) - new Date()) / (1000 * 60 * 60 * 24)
      );
      if (daysAway <= 7) return { label: "This week", class: "ribbon-amber" };
      return null;
    },

    onImageError(event) {
      event.target.src = "/images/event-placeholder.svg";
    },
  },
};
</script>

<style scoped>
#header {
  background-color: transparent;
  transition: background-color 0.3s;
  position: sticky;
}

#header.scrolled {
  background-color: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  box-shadow: 0 1px 0 rgba(15, 23, 42, 0.06), 0 8px 24px -16px rgba(15, 23, 42, 0.15);
}

#header a {
  color: white;
}

#header.scrolled a {
  color: #374151;
}

.nav-link {
  color: white;
  padding: 0.5rem 1rem;
  transition: background-color 0.3s ease;
}

.nav-link:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.nav-pill-ghost,
.nav-pill-solid {
  display: inline-block;
  padding: 0.5rem 1.1rem;
  border-radius: 9999px;
  font-weight: 600;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.nav-pill-ghost {
  border: 1.5px solid rgba(255, 255, 255, 0.6);
  color: #fff !important;
}

#header.scrolled .nav-pill-ghost {
  border-color: rgba(31, 41, 55, 0.25);
  color: #1f2937 !important;
}

.nav-pill-ghost:hover {
  border-color: #fff;
  background-color: rgba(255, 255, 255, 0.1);
}

#header.scrolled .nav-pill-ghost:hover {
  border-color: #1f2937;
  background-color: rgba(31, 41, 55, 0.05);
}

.mobile-nav-dropdown .nav-pill-ghost {
  border-color: rgba(31, 41, 55, 0.25);
  color: #1f2937 !important;
}

.mobile-nav-dropdown .nav-pill-ghost:hover {
  border-color: #1f2937;
  background-color: rgba(31, 41, 55, 0.05);
}

.nav-pill-solid {
  background-color: #4f46e5;
  color: #fff !important;
  box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.5);
}

.nav-pill-solid:hover {
  background-color: #4338ca;
  box-shadow: 0 6px 16px -2px rgba(79, 70, 229, 0.6);
  transform: translateY(-1px);
}
.hero-bg {
  background-image: url("https://images.unsplash.com/photo-1603228254119-e6a4d095dc59?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80");
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  filter: saturate(0.4) brightness(0.75);
  will-change: transform;
}

.hero-gradient-overlay {
  background: linear-gradient(
    180deg,
    rgba(15, 23, 42, 0.6) 0%,
    rgba(30, 27, 75, 0.72) 55%,
    rgba(15, 23, 42, 0.92) 100%
  );
}

.hero-event-card {
  position: absolute;
  z-index: 10;
  width: 232px;
  align-items: center;
  gap: 0.7rem;
  background: rgba(255, 255, 255, 0.94);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(255, 255, 255, 0.55);
  border-radius: 1.1rem;
  padding: 0.6rem 0.8rem 0.6rem 0.6rem;
  text-decoration: none;
  box-shadow: 0 14px 28px -10px rgba(79, 70, 229, 0.35), 0 8px 16px -8px rgba(0, 0, 0, 0.3);
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.hero-event-card:hover {
  transform: translateY(-6px) rotate(0deg) scale(1.03) !important;
  background: rgba(255, 255, 255, 0.99);
  box-shadow: 0 20px 36px -10px rgba(79, 70, 229, 0.45), 0 10px 20px -8px rgba(0, 0, 0, 0.35);
}

.hero-event-card:hover .hero-event-arrow {
  opacity: 1;
  transform: translateX(2px);
  color: #4f46e5;
}

.hero-event-thumb-wrap {
  position: relative;
  flex-shrink: 0;
  width: 44px;
  height: 44px;
}

.hero-event-card-img {
  width: 44px;
  height: 44px;
  object-fit: cover;
  border-radius: 0.65rem;
  display: block;
}

.hero-event-card-text {
  display: flex;
  flex-direction: column;
  min-width: 0;
  flex: 1;
}

.hero-event-card-label {
  font-size: 0.62rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #4f46e5;
}

.hero-event-card-title {
  margin-top: 0.15rem;
  font-size: 0.8rem;
  font-weight: 600;
  line-height: 1.25;
  color: #111827;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.hero-event-arrow {
  flex-shrink: 0;
  font-size: 0.7rem;
  color: #c7d2fe;
  opacity: 0.6;
  transition: transform 0.25s ease, opacity 0.25s ease, color 0.25s ease;
}

.hero-event-spot-1 {
  top: 18%;
  left: 5%;
  animation: heroFloat 8s ease-in-out infinite;
}

.hero-event-spot-2 {
  top: 56%;
  right: 4%;
  animation: heroFloat 8s ease-in-out infinite 1.3s;
}

.hero-event-spot-3 {
  bottom: 15%;
  left: 10%;
  animation: heroFloat 8s ease-in-out infinite 2.6s;
}

@keyframes heroFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}

.hero-scroll-cue {
  position: absolute;
  bottom: 28px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 10;
  width: 38px;
  height: 38px;
  border-radius: 9999px;
  border: 1.5px solid rgba(255, 255, 255, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 0.85rem;
  animation: scrollCueBounce 2.2s ease-in-out infinite;
}

.hero-scroll-cue:hover {
  border-color: #fff;
}

@keyframes scrollCueBounce {
  0%,
  100% {
    transform: translate(-50%, 0);
    opacity: 0.7;
  }
  50% {
    transform: translate(-50%, 8px);
    opacity: 1;
  }
}

.hero-title {
  color: #ffffff;
  opacity: 0;
  filter: blur(16px);
  transform: scale(1.15);
  animation: heroTitleIn 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
}

#hero p {
  opacity: 0;
  transform: translateY(24px);
  animation: heroFadeIn 0.9s ease-out 0.75s forwards;
}

#hero .hero-cta {
  opacity: 0;
  transform: translateY(18px);
  animation: heroFadeIn 0.9s ease-out 1.1s forwards;
}

.hero-btn-primary,
.hero-btn-ghost {
  transition:
    transform 0.25s ease,
    box-shadow 0.25s ease,
    background-color 0.25s ease,
    border-color 0.25s ease;
}

.hero-btn-primary:hover {
  transform: translateY(-2px) scale(1.04);
  box-shadow: 0 10px 30px -8px rgba(99, 102, 241, 0.6);
}

.hero-btn-ghost:hover {
  transform: translateY(-2px) scale(1.04);
}

@keyframes heroTitleIn {
  to {
    opacity: 1;
    filter: blur(0);
    transform: scale(1);
  }
}

@keyframes heroFadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.event-tag {
  padding: 3px 10px;
  border-radius: 9999px;
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  color: #fff;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.ribbon-indigo {
  background: #4338ca;
}

.ribbon-amber {
  background: #d97706;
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

.contact-card {
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
}

.contact-panel {
  position: relative;
  width: 100%;
  max-width: 320px;
  padding: 2.5rem 2rem;
  border-radius: 1.5rem;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.18);
  text-align: center;
  overflow: hidden;
}

.contact-panel-dots {
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(255, 255, 255, 0.25) 1.5px, transparent 1.5px);
  background-size: 18px 18px;
  -webkit-mask-image: radial-gradient(circle at 50% 30%, #000 0%, transparent 75%);
  mask-image: radial-gradient(circle at 50% 30%, #000 0%, transparent 75%);
}

.contact-panel-icon {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 56px;
  height: 56px;
  border-radius: 9999px;
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  font-size: 1.3rem;
  margin-bottom: 1.25rem;
}

.contact-panel-title {
  position: relative;
  color: #fff;
  font-weight: 700;
  font-size: 1.05rem;
}

.contact-panel-sub {
  position: relative;
  color: rgba(238, 242, 255, 0.85);
  font-size: 0.85rem;
  margin-top: 0.5rem;
  line-height: 1.4;
}

.contact-social {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 9999px;
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  font-size: 1.1rem;
  transition: all 0.2s ease;
}

.contact-social:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: translateY(-2px);
}

.category-pill:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 24px -10px rgba(17, 24, 39, 0.15);
}

.category-scroll {
  scrollbar-width: thin;
  scrollbar-color: #c7d2fe transparent;
}

.category-scroll::-webkit-scrollbar {
  height: 6px;
}

.category-scroll::-webkit-scrollbar-thumb {
  background: #c7d2fe;
  border-radius: 9999px;
}

.stat-icon {
  width: 44px;
  height: 44px;
  border-radius: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}

.stat-number {
  font-size: 1.5rem;
  font-weight: 800;
  color: #111827;
  line-height: 1.1;
}

.stat-label {
  font-size: 0.8rem;
  color: #6b7280;
  font-weight: 600;
  margin-top: 0.1rem;
}

@media (prefers-reduced-motion: reduce) {
  .hero-title,
  #hero p,
  #hero .hero-cta {
    animation: none;
    opacity: 1;
    filter: none;
    transform: none;
  }

  .hero-scroll-cue {
    animation: none;
  }

  .hero-event-spot-1,
  .hero-event-spot-2,
  .hero-event-spot-3 {
    animation: none;
  }
}

@media (min-width: 768px) {
  .nav-link {
    padding: 0.5rem 1.5rem;
  }
}

.skeleton-block {
  position: relative;
  overflow: hidden;
  background: #e5e7eb;
  border-radius: 0.5rem;
}

.skeleton-block::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: skeletonShimmer 1.4s ease-in-out infinite;
}

.skeleton-line {
  border-radius: 9999px;
}

@keyframes skeletonShimmer {
  100% {
    transform: translateX(100%);
  }
}

@media (prefers-reduced-motion: reduce) {
  .skeleton-block::after {
    animation: none;
  }
}
</style>
