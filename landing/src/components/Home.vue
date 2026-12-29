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
          Karibu Events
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
          <li v-else>
            <router-link to="/login" class="text-gray-600 hover:text-gray-800"
              >Sign In</router-link
            >
          </li>
        </ul>
      </div>
      <div
        :class="{ block: mobileMenuOpen, hidden: !mobileMenuOpen }"
        class="md:hidden w-full"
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
          <li v-else>
            <router-link
              to="/login"
              class="block px-4 py-2 text-gray-600 hover:text-gray-800"
              >Sign In</router-link
            >
          </li>
        </ul>
      </div>
    </nav>

    <section
      id="hero"
      class="relative min-h-screen flex items-center justify-center text-center px-4"
    >
      <div class="relative z-10 max-w-3xl mx-auto">
        <span
          class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-amber-300 mb-5"
          >Kampala, Uganda</span
        >
        <h1 class="text-5xl sm:text-6xl font-extrabold text-white leading-tight">
          Welcome to Karibu Events
        </h1>
        <p class="mt-6 text-lg sm:text-xl text-gray-200 max-w-xl mx-auto">
          Discover, RSVP and show up &mdash; we bring the events to you.
        </p>
        <div class="hero-cta mt-10 flex flex-wrap items-center justify-center gap-4">
          <a
            href="#upcoming"
            class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition"
            >Explore Events</a
          >
          <a
            href="#about"
            class="inline-block border-2 border-white/50 hover:border-white text-white font-bold py-3 px-6 rounded-lg transition"
            >Learn More</a
          >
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
            Karibu Events makes it simple to publish an event, fill the room,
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
          class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition"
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
        <img src="/images/logo-light.svg" alt="Karibu Events" class="h-10 mb-6" />
        <p class="text-center text-gray-400">
          &copy; {{ new Date().getFullYear() }} Karibu Events. All rights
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
  name: "KaribuEvents",
  data() {
    return {
      mobileMenuOpen: false,
      isScrolled: false,
      upcomingEvents: [],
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
#hero {
  background-image:
    linear-gradient(135deg, rgba(49, 46, 129, 0.8), rgba(15, 23, 42, 0.75)),
    url("https://images.unsplash.com/photo-1603228254119-e6a4d095dc59?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80");
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  background-attachment: fixed;
}
#hero h1 {
  color: #ffffff;
  opacity: 0;
  letter-spacing: 0.08em;
  transform: translateY(40px) scale(1.04);
  animation: heroTitleIn 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
}

#hero p {
  opacity: 0;
  transform: translateY(24px);
  animation: heroFadeIn 0.9s ease-out 0.65s forwards;
}

#hero .hero-cta {
  opacity: 0;
  transform: translateY(18px);
  animation: heroFadeIn 0.9s ease-out 0.95s forwards;
}

@keyframes heroTitleIn {
  to {
    opacity: 1;
    letter-spacing: normal;
    transform: translateY(0) scale(1);
  }
}

@keyframes heroFadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  #hero {
    background-attachment: scroll;
  }
}

@media (prefers-reduced-motion: reduce) {
  #hero h1,
  #hero p,
  #hero .hero-cta {
    animation: none;
    opacity: 1;
    transform: none;
  }
}

@media (min-width: 768px) {
  .nav-link {
    padding: 0.5rem 1.5rem;
  }
}
</style>
