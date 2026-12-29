<template>
  <div class="bg-gray-100 min-h-screen">
    <nav
      :class="{
        'bg-transparent': !isScrolled && !mobileMenuOpen,
        'bg-white': isScrolled || mobileMenuOpen,
      }"
      class="fixed top-0 left-0 right-0 z-50 transition-colors duration-300 w-full"
    >
      <div
        id="header"
        :class="{ scrolled: isScrolled }"
        class="mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4"
      >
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
          class="md:flex space-x-4 hidden lg:flex"
        >
          <li>
            <a href="#" class="text-gray-600 hover:text-gray-800">Home</a>
          </li>
          <li>
            <a href="#about" class="text-gray-600 hover:text-gray-800">About</a>
          </li>
          <li>
            <a href="#upcoming" class="text-gray-600 hover:text-gray-800"
              >Events</a
            >
          </li>
          <li>
            <a href="#contact" class="text-gray-600 hover:text-gray-800"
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
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >About</a
            >
          </li>
          <li>
            <a
              href="#upcoming"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >Events</a
            >
          </li>
          <li>
            <a
              href="#contact"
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
      <div class="hero-orb hero-orb-1"></div>
      <div class="hero-orb hero-orb-2"></div>
      <div class="hero-orb hero-orb-3"></div>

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
          <a
            href="#upcoming"
            class="hero-btn-primary inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition"
            >Explore Events</a
          >
          <a
            href="#about"
            class="hero-btn-ghost inline-block border-2 border-white/50 hover:border-white text-white font-bold py-3 px-6 rounded-lg transition"
            >Learn More</a
          >
        </div>
      </div>
    </section>

    <section class="bg-white py-20" id="categories">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12" data-animate="fade-up">
          <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
            Every kind of event
          </h2>
          <p class="mt-4 text-gray-600">
            From festivals to founder meetups &mdash; here's what's happening
            on Ratiba.
          </p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
          <div
            v-for="(type, index) in eventTypes"
            :key="type.label"
            class="category-tile flex items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition-all duration-300"
            data-animate="scale"
            :style="{ transitionDelay: (index % 4) * 0.08 + 's' }"
          >
            <div
              :class="['h-11 w-11 rounded-xl flex items-center justify-center text-lg flex-shrink-0', type.bg, type.text]"
            >
              <i :class="['fas', type.icon]"></i>
            </div>
            <span class="font-semibold text-gray-800 text-sm">{{ type.label }}</span>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white py-24" id="about">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate="fade-up">
          <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
            Built for organizers and attendees
          </h2>
          <p class="mt-4 text-gray-600">
            Ratiba makes it simple to publish an event, fill the room,
            and keep attendees in the loop &mdash; from the first RSVP to the
            day you show up.
          </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-10">
          <div class="text-center" data-animate="scale" style="transition-delay: 0s">
            <div
              class="mx-auto h-14 w-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mb-4"
            >
              <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Create &amp; Manage</h3>
            <p class="text-gray-600 text-sm">
              Publish an event in minutes and manage every detail from one
              dashboard.
            </p>
          </div>
          <div class="text-center" data-animate="scale" style="transition-delay: 0.15s">
            <div
              class="mx-auto h-14 w-14 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-4"
            >
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Discover Events</h3>
            <p class="text-gray-600 text-sm">
              Browse what's happening nearby and RSVP in a couple of taps.
            </p>
          </div>
          <div class="text-center" data-animate="scale" style="transition-delay: 0.3s">
            <div
              class="mx-auto h-14 w-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mb-4"
            >
              <i class="fas fa-users"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Know Your Attendees</h3>
            <p class="text-gray-600 text-sm">
              Keep track of who's coming and stay in touch before the big
              day.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-gray-50 py-24" id="upcoming">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate="fade-up">
          <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
            What's Happening
          </h2>
          <p class="mt-4 text-gray-600">
            RSVP to an upcoming event &mdash; it only takes a minute.
          </p>
        </div>

        <div v-if="upcomingEvents.length === 0" class="text-center text-gray-500 py-12">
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
            </div>
            <div class="p-5">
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
      </div>
    </section>

    <section class="bg-white py-24" id="contact">
      <div
        class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center"
        data-animate="fade-up"
      >
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
          Get in Touch
        </h2>
        <p class="text-gray-600 max-w-xl mx-auto mb-8">
          Questions about an event, or want to list your own? Reach out and
          we'll get back to you.
        </p>
        <a
          href="mailto:eventsmanagement@gmail.com"
          class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition"
        >
          eventsmanagement@gmail.com
        </a>
        <div class="flex justify-center space-x-8 mt-10">
          <a href="#" class="text-2xl text-gray-400 hover:text-gray-700 transition">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="text-2xl text-gray-400 hover:text-gray-700 transition">
            <i class="fab fa-facebook"></i>
          </a>
          <a href="#" class="text-2xl text-gray-400 hover:text-gray-700 transition">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
      </div>
    </section>

    <footer class="bg-gray-800 py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center">
        <img src="/images/logo-light.svg" alt="Ratiba" class="h-10 mb-6" />
        <p class="text-center text-gray-400">
          &copy; {{ new Date().getFullYear() }} Ratiba. All rights
          reserved.
        </p>
        <p class="text-center text-gray-400 mt-2 space-x-4">
          <router-link to="/terms" class="hover:text-white"
            >Terms and Conditions</router-link
          >
          <router-link to="/privacy" class="hover:text-white"
            >Privacy Policy</router-link
          >
        </p>
      </div>
    </footer>
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";

export default {
  name: "Ratiba",
  data() {
    return {
      mobileMenuOpen: false,
      isScrolled: false,
      upcomingEvents: [],
      heroOffset: 0,
      eventTypes: [
        { icon: "fa-music", label: "Music & Concerts", bg: "bg-pink-50", text: "text-pink-600" },
        { icon: "fa-laptop-code", label: "Tech & Business", bg: "bg-indigo-50", text: "text-indigo-600" },
        { icon: "fa-utensils", label: "Food & Drink", bg: "bg-amber-50", text: "text-amber-600" },
        { icon: "fa-dumbbell", label: "Sports & Fitness", bg: "bg-emerald-50", text: "text-emerald-600" },
        { icon: "fa-palette", label: "Arts & Culture", bg: "bg-purple-50", text: "text-purple-600" },
        { icon: "fa-users", label: "Community", bg: "bg-sky-50", text: "text-sky-600" },
        { icon: "fa-theater-masks", label: "Comedy & Entertainment", bg: "bg-rose-50", text: "text-rose-600" },
        { icon: "fa-graduation-cap", label: "Education & Workshops", bg: "bg-teal-50", text: "text-teal-600" },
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
    this.initScrollAnimations();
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
#header {
  background-color: transparent;
  transition: background-color 0.3s;
  position: sticky;
}

#header.scrolled {
  background-color: white;
  /* width: 100%; */
}

#header.scrolled {
  box-shadow: 0 1px 0 rgba(15, 23, 42, 0.06), 0 8px 24px -16px rgba(15, 23, 42, 0.15);
}

#header a {
  color: white;
}

#header.scrolled a {
  color: gray;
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
  will-change: transform;
}

.hero-gradient-overlay {
  background: linear-gradient(
    135deg,
    rgba(49, 46, 129, 0.8) 0%,
    rgba(15, 23, 42, 0.72) 40%,
    rgba(236, 72, 153, 0.28) 70%,
    rgba(245, 158, 11, 0.3) 100%
  );
  background-size: 250% 250%;
  animation: heroGradientShift 14s ease-in-out infinite alternate;
}

@keyframes heroGradientShift {
  0% {
    background-position: 0% 50%;
  }
  100% {
    background-position: 100% 50%;
  }
}

.hero-orb {
  position: absolute;
  border-radius: 9999px;
  filter: blur(70px);
  opacity: 0.55;
  pointer-events: none;
}

.hero-orb-1 {
  width: 420px;
  height: 420px;
  top: -80px;
  left: -100px;
  background: radial-gradient(circle, rgba(236, 72, 153, 0.7), transparent 70%);
  animation: orbFloat1 9s ease-in-out infinite;
}

.hero-orb-2 {
  width: 360px;
  height: 360px;
  bottom: -60px;
  right: -80px;
  background: radial-gradient(circle, rgba(245, 158, 11, 0.6), transparent 70%);
  animation: orbFloat2 11s ease-in-out infinite;
}

.hero-orb-3 {
  width: 300px;
  height: 300px;
  top: 30%;
  right: 15%;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.65), transparent 70%);
  animation: orbFloat3 13s ease-in-out infinite;
}

@keyframes orbFloat1 {
  0%,
  100% {
    transform: translate(0, 0) scale(1);
  }
  50% {
    transform: translate(40px, 30px) scale(1.15);
  }
}

@keyframes orbFloat2 {
  0%,
  100% {
    transform: translate(0, 0) scale(1);
  }
  50% {
    transform: translate(-30px, -40px) scale(1.1);
  }
}

@keyframes orbFloat3 {
  0%,
  100% {
    transform: translate(0, 0) scale(1);
  }
  50% {
    transform: translate(-25px, 25px) scale(1.2);
  }
}

.hero-title {
  color: #ffffff;
  opacity: 0;
  filter: blur(16px);
  transform: scale(1.15);
  animation:
    heroTitleIn 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards,
    heroGlowPulse 3.2s ease-in-out 1.6s infinite;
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

@keyframes heroGlowPulse {
  0%,
  100% {
    text-shadow: 0 0 24px rgba(129, 140, 248, 0);
  }
  50% {
    text-shadow:
      0 0 28px rgba(129, 140, 248, 0.55),
      0 0 60px rgba(245, 158, 11, 0.25);
  }
}

@keyframes heroFadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.category-tile:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 24px -10px rgba(17, 24, 39, 0.15);
  border-color: transparent;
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

  .hero-gradient-overlay,
  .hero-orb {
    animation: none;
  }
}

@media (min-width: 768px) {
  .nav-link {
    padding: 0.5rem 1.5rem;
  }
}
</style>
