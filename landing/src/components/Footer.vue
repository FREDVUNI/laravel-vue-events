<template>
  <footer class="bg-gray-900 pt-16 pb-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-10">
        <div class="col-span-2 sm:col-span-1">
          <router-link to="/" class="flex items-center gap-2 text-white font-bold text-lg mb-4">
            <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
            Ratiba
          </router-link>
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
            <li><router-link to="/" class="hover:text-white transition">Home</router-link></li>
            <li><a href="#about" @click="goHomeSection('about', $event)" class="hover:text-white transition">About</a></li>
            <li><router-link to="/events" class="hover:text-white transition">Events</router-link></li>
            <li><a href="#contact" @click="goHomeSection('contact', $event)" class="hover:text-white transition">Contact</a></li>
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
</template>

<script>
import { setPendingScroll } from "../scrollIntent";

export default {
  name: "SiteFooter",
  methods: {
    goHomeSection(id, event) {
      if (event) event.preventDefault();
      if (this.$route.path === "/") {
        const el = document.getElementById(id);
        if (el) {
          const top = el.getBoundingClientRect().top + window.scrollY - 80;
          window.scrollTo({ top, behavior: "smooth" });
        }
        return;
      }
      setPendingScroll(id);
      this.$router.push("/");
    },
  },
};
</script>

<style scoped>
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
</style>
