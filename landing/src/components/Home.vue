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
      <div class="hero-orb hero-orb-1"></div>
      <div class="hero-orb hero-orb-2"></div>
      <div class="hero-orb hero-orb-3"></div>

      <div class="firework firework-amber" style="top: 14%; left: 10%">
        <span v-for="n in 8" :key="'fw1-' + n" class="spark"></span>
      </div>
      <div class="firework firework-pink" style="top: 22%; right: 9%">
        <span v-for="n in 8" :key="'fw2-' + n" class="spark"></span>
      </div>
      <div class="firework firework-cyan" style="bottom: 14%; left: 16%">
        <span v-for="n in 8" :key="'fw3-' + n" class="spark"></span>
      </div>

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
          <span class="hero-event-pulse"></span>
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

      <div class="wave-divider">
        <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
          <path
            fill="#ffffff"
            d="M0,32 C 320,96 1120,-32 1440,32 L1440,74 L0,74 Z"
          ></path>
        </svg>
      </div>
    </section>

    <section class="bg-white border-b border-gray-100 py-10" id="stats">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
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
            <div class="stat-icon bg-amber-50 text-amber-600">
              <i class="fas fa-users"></i>
            </div>
            <div>
              <div class="stat-number">{{ statsAttendeesDisplay }}+</div>
              <div class="stat-label">Attendees Welcomed</div>
            </div>
          </div>
          <div class="stat-tile flex items-center justify-center gap-3 pt-6 sm:pt-0">
            <div class="stat-icon bg-pink-50 text-pink-600">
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

    <section class="relative bg-white py-20 overflow-hidden" id="categories">
      <div class="categories-bg"></div>
      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12" data-animate="fade-up">
          <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">What's on</span>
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

      <div class="wave-divider wave-divider-flip">
        <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
          <path
            fill="#f9fafb"
            d="M0,32 C 320,96 1120,-32 1440,32 L1440,74 L0,74 Z"
          ></path>
        </svg>
      </div>
    </section>

    <section class="relative bg-gray-50 py-24 overflow-hidden" id="about">
      <div class="categories-bg"></div>
      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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

      <div class="wave-divider">
        <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
          <path
            fill="#ffffff"
            d="M0,32 C 320,96 1120,-32 1440,32 L1440,74 L0,74 Z"
          ></path>
        </svg>
      </div>
    </section>

    <section class="relative bg-white py-24" id="upcoming">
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
              <span
                class="absolute bottom-3 right-3 text-xs font-bold px-3 py-1 rounded-full"
                :class="event.price ? 'bg-gray-900/80 text-white' : 'bg-emerald-500 text-white'"
              >
                {{ formatPrice(event.price) }}
              </span>
              <div
                v-if="eventRibbon(event, index)"
                class="ribbon"
                :class="eventRibbon(event, index).class"
              >
                {{ eventRibbon(event, index).label }}
              </div>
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

      <div class="wave-divider wave-divider-flip">
        <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
          <path
            fill="#f9fafb"
            d="M0,32 C 320,96 1120,-32 1440,32 L1440,74 L0,74 Z"
          ></path>
        </svg>
      </div>
    </section>

    <section class="relative bg-gray-50 py-24 overflow-hidden" id="contact">
      <div class="categories-bg"></div>
      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="contact-card relative overflow-hidden rounded-3xl px-6 py-14 sm:px-12 lg:px-16 sm:py-16">
          <div class="contact-orb contact-orb-1"></div>
          <div class="contact-orb contact-orb-2"></div>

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

            <div class="hidden lg:flex justify-center relative" data-animate="fade-left">
              <div class="contact-photo-blob"></div>
              <img
                src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=500&q=80"
                alt=""
                class="contact-photo relative"
              />
            </div>
          </div>
        </div>
      </div>

      <div class="wave-divider">
        <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
          <path
            fill="#111827"
            d="M0,32 C 320,96 1120,-32 1440,32 L1440,74 L0,74 Z"
          ></path>
        </svg>
      </div>
    </section>

    <footer class="bg-gray-900 pt-16 pb-8">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-10">
          <div class="col-span-2 sm:col-span-1">
            <a href="#" class="flex items-center gap-2 text-white font-bold text-lg mb-4">
              <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
              Ratiba
            </a>
            <p class="text-gray-400 text-sm leading-relaxed max-w-xs">
              Discover, RSVP and show up. Ratiba brings Kampala's best events
              to your fingertips.
            </p>
            <div class="flex gap-3 mt-5">
              <a href="#" aria-label="Twitter" class="footer-social">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" aria-label="Facebook" class="footer-social">
                <i class="fab fa-facebook"></i>
              </a>
              <a href="#" aria-label="Instagram" class="footer-social">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>

          <div>
            <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">
              Explore
            </h4>
            <ul class="space-y-3 text-gray-400 text-sm">
              <li><a href="#" class="hover:text-white transition">Home</a></li>
              <li><a href="#about" @click="scrollToSection('about', $event)" class="hover:text-white transition">About</a></li>
              <li><router-link to="/events" class="hover:text-white transition">Events</router-link></li>
              <li><a href="#contact" @click="scrollToSection('contact', $event)" class="hover:text-white transition">Contact</a></li>
            </ul>
          </div>

          <div>
            <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">
              Legal
            </h4>
            <ul class="space-y-3 text-gray-400 text-sm">
              <li>
                <router-link to="/terms" class="hover:text-white transition"
                  >Terms and Conditions</router-link
                >
              </li>
              <li>
                <router-link to="/privacy" class="hover:text-white transition"
                  >Privacy Policy</router-link
                >
              </li>
            </ul>
          </div>

          <div>
            <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">
              Get in Touch
            </h4>
            <ul class="space-y-3 text-gray-400 text-sm">
              <li>
                <a
                  href="mailto:eventsmanagement@gmail.com"
                  class="hover:text-white transition break-all"
                  >eventsmanagement@gmail.com</a
                >
              </li>
              <li>Kampala, Uganda</li>
            </ul>
          </div>
        </div>

        <div class="border-t border-gray-800 mt-12 pt-6">
          <p class="text-center text-gray-500 text-sm">
            &copy; {{ new Date().getFullYear() }} Ratiba. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/authStore";
import { consumePendingScroll } from "../scrollIntent";

export default {
  name: "Ratiba",
  data() {
    return {
      mobileMenuOpen: false,
      isScrolled: false,
      upcomingEvents: [],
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
      }
    },

    async fetchPublicStats() {
      try {
        const apiUrl = import.meta.env.VITE_API_URL;
        const { data } = await axios.get(`${apiUrl}/stats/public`);
        this.statsEventsTarget = data.events_count;
        this.statsAttendeesTarget = data.attendees_count;
        this.statsLoaded = true;
        this.maybeAnimateStats();
      } catch (error) {
        console.error(error);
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

.firework {
  position: absolute;
  width: 2px;
  height: 2px;
  pointer-events: none;
}

.firework .spark {
  position: absolute;
  top: 0;
  left: 0;
  width: 5px;
  height: 5px;
}

.firework .spark::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  border-radius: 9999px;
  background: #fff;
  box-shadow: 0 0 6px 2px currentColor, 0 0 16px 5px currentColor;
  animation: sparkBurst 3.6s ease-out infinite;
}

.firework::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  width: 8px;
  height: 8px;
  margin: -4px 0 0 -4px;
  border-radius: 9999px;
  background: radial-gradient(circle, #fff, currentColor 55%, transparent 75%);
  animation: fireworkFlash 3.6s ease-out infinite;
}

.firework-amber {
  color: #fbbf24;
}
.firework-pink {
  color: #f472b6;
}
.firework-cyan {
  color: #67e8f9;
}

.firework-pink .spark::before,
.firework-pink::after {
  animation-delay: 1.1s;
}
.firework-cyan .spark::before,
.firework-cyan::after {
  animation-delay: 2.2s;
}

@keyframes fireworkFlash {
  0%,
  55% {
    transform: scale(0);
    opacity: 0;
  }
  63% {
    transform: scale(1.4);
    opacity: 1;
  }
  80% {
    transform: scale(2.6);
    opacity: 0.35;
  }
  100% {
    transform: scale(3);
    opacity: 0;
  }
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

.hero-event-pulse {
  position: absolute;
  top: -3px;
  right: -3px;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: #f59e0b;
  box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.95);
}

.hero-event-pulse::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: #f59e0b;
  animation: heroPulseRing 1.8s ease-out infinite;
}

@keyframes heroPulseRing {
  0% {
    transform: scale(1);
    opacity: 0.7;
  }
  100% {
    transform: scale(2.4);
    opacity: 0;
  }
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
  animation: heroFloat1 7s ease-in-out infinite;
}

.hero-event-spot-2 {
  top: 56%;
  right: 4%;
  animation: heroFloat2 8s ease-in-out infinite 0.6s;
}

.hero-event-spot-3 {
  bottom: 15%;
  left: 10%;
  animation: heroFloat3 7.5s ease-in-out infinite 1.2s;
}

@keyframes heroFloat1 {
  0%, 100% { transform: rotate(-6deg) translateY(0); }
  50% { transform: rotate(-6deg) translateY(-10px); }
}

@keyframes heroFloat2 {
  0%, 100% { transform: rotate(5deg) translateY(0); }
  50% { transform: rotate(5deg) translateY(-12px); }
}

@keyframes heroFloat3 {
  0%, 100% { transform: rotate(-4deg) translateY(0); }
  50% { transform: rotate(-4deg) translateY(-9px); }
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

.wave-divider {
  position: absolute;
  bottom: -1px;
  left: 0;
  width: 100%;
  height: 50px;
  line-height: 0;
  z-index: 20;
}

.wave-divider svg {
  width: 100%;
  height: 100%;
  display: block;
}

.wave-divider-flip svg {
  transform: scaleX(-1);
}

@media (min-width: 640px) {
  .wave-divider {
    height: 74px;
  }
}

.firework .spark:nth-child(1) {
  transform: rotate(0deg);
}
.firework .spark:nth-child(2) {
  transform: rotate(45deg);
}
.firework .spark:nth-child(3) {
  transform: rotate(90deg);
}
.firework .spark:nth-child(4) {
  transform: rotate(135deg);
}
.firework .spark:nth-child(5) {
  transform: rotate(180deg);
}
.firework .spark:nth-child(6) {
  transform: rotate(225deg);
}
.firework .spark:nth-child(7) {
  transform: rotate(270deg);
}
.firework .spark:nth-child(8) {
  transform: rotate(315deg);
}

@keyframes sparkBurst {
  0%,
  55% {
    transform: translateY(0) scale(0.3);
    opacity: 0;
  }
  63% {
    transform: translateY(-6px) scale(1.1);
    opacity: 1;
  }
  100% {
    transform: translateY(-52px) scale(0.3);
    opacity: 0;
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

.contact-orb {
  position: absolute;
  border-radius: 9999px;
  filter: blur(60px);
  opacity: 0.5;
  pointer-events: none;
}

.contact-orb-1 {
  width: 280px;
  height: 280px;
  top: -100px;
  left: -60px;
  background: radial-gradient(circle, rgba(236, 72, 153, 0.6), transparent 70%);
}

.contact-orb-2 {
  width: 260px;
  height: 260px;
  bottom: -90px;
  right: -60px;
  background: radial-gradient(circle, rgba(56, 189, 248, 0.5), transparent 70%);
}

.contact-photo-blob {
  position: absolute;
  width: 320px;
  height: 320px;
  border-radius: 42% 58% 65% 35% / 45% 45% 55% 55%;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.05));
  transform: rotate(-6deg);
}

.contact-photo {
  width: 260px;
  height: 320px;
  object-fit: cover;
  border-radius: 38% 62% 68% 32% / 48% 42% 58% 52%;
  box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.35);
  transform: rotate(-3deg);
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

.footer-social {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 9999px;
  background: rgba(255, 255, 255, 0.08);
  color: #9ca3af;
  font-size: 0.95rem;
  transition: all 0.2s ease;
}

.footer-social:hover {
  background: #4f46e5;
  color: #fff;
  transform: translateY(-2px);
}

.category-tile:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 24px -10px rgba(17, 24, 39, 0.15);
  border-color: transparent;
}

.categories-bg {
  position: absolute;
  inset: 0;
  background-image: url("https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1600&q=60");
  background-size: cover;
  background-position: center 30%;
  filter: grayscale(1);
  opacity: 0.05;
  pointer-events: none;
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

  .hero-gradient-overlay,
  .hero-orb {
    animation: none;
  }

  .firework {
    display: none;
  }

  .hero-scroll-cue {
    animation: none;
  }

  .hero-event-spot-1,
  .hero-event-spot-2,
  .hero-event-spot-3 {
    animation: none;
  }

  .hero-event-pulse::after {
    animation: none;
  }
}

@media (min-width: 768px) {
  .nav-link {
    padding: 0.5rem 1.5rem;
  }
}
</style>
