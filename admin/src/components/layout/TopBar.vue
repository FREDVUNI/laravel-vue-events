<template>
  <header class="bg-white shadow-sm relative z-40">
    <div class="flex items-center justify-between px-5 py-2">
      <button
        type="button"
        class="md:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100"
        aria-label="Toggle menu"
        @click="emit('toggle-sidebar')"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-6 w-6"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16"
          ></path>
        </svg>
      </button>
      <div
        ref="accountMenu"
        class="flex items-center hover:cursor-pointer ml-auto"
        @click="toggleDropdown"
      >
        <div
          class="h-8 w-8 rounded-full bg-indigo-500 text-white flex items-center justify-center text-sm font-semibold"
        >
          {{ initials }}
        </div>
        <span class="ml-2 text-gray-800">{{ userName || "Account" }}</span>
        <div class="relative ml-2">
          <button class="focus:outline-none">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-5 w-5 text-gray-600"
              viewBox="0 0 20 20"
              fill="currentColor"
            >
              <path
                fill-rule="evenodd"
                d="M10 12a2 2 0 100-4 2 2 0 000 4z"
                clip-rule="evenodd"
              />
              <path
                fill-rule="evenodd"
                d="M0 6a6 6 0 1110.268 3.902c1.35-.665 2.769-1.048 4.232-1.175A5.99 5.99 0 0110 16a5.99 5.99 0 01-4.5-2.073c1.463.127 2.882.51 4.232 1.175A6 6 0 010 6zm2 0a4 4 0 118 0 4 4 0 01-8 0z"
                clip-rule="evenodd"
              />
            </svg>
          </button>
          <div
            v-if="isDropdownOpen"
            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50"
          >
            <button
              type="button"
              class="block w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-200"
              @click="openProfile(false)"
            >
              Profile
            </button>
            <button
              type="button"
              class="block w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-200"
              @click="openProfile(true)"
            >
              Change Password
            </button>
            <a
              :href="landingUrl"
              class="block px-4 py-2 text-gray-800 hover:bg-gray-200"
              >Back to site</a
            >
            <div class="mt-1 pt-1 px-2 border-t border-gray-100">
              <button
                type="button"
                class="flex items-center gap-2 w-full text-left px-3 py-2 rounded-md font-semibold text-white bg-red-600 hover:bg-red-700 transition-colors"
                @click="logout"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-4"
                  viewBox="0 0 20 20"
                  fill="currentColor"
                >
                  <path
                    fill-rule="evenodd"
                    d="M3 3a1 1 0 011-1h7a1 1 0 110 2H5v12h6a1 1 0 110 2H4a1 1 0 01-1-1V3zm10.293 2.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L15.586 11H8a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z"
                    clip-rule="evenodd"
                  />
                </svg>
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <ProfileModal
    v-if="showProfileModal"
    :focus-password="focusPasswordOnOpen"
    @close="showProfileModal = false"
  />
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from "vue";
import axios from "axios";
import { useAuthStore } from "../../stores/authStore";
import { url, setHeaders } from "../api";
import ProfileModal from "../users/ProfileModal.vue";

const authStore = useAuthStore();

const emit = defineEmits(["toggle-sidebar"]);

const isDropdownOpen = ref(false);
const accountMenu = ref(null);
const showProfileModal = ref(false);
const focusPasswordOnOpen = ref(false);

function openProfile(focusPassword) {
  isDropdownOpen.value = false;
  focusPasswordOnOpen.value = focusPassword;
  showProfileModal.value = true;
}
const userName = ref("");
const landingUrl = `${import.meta.env.VITE_LANDING_URL}/`;
const initials = computed(() => {
  if (!userName.value) return "?";
  return userName.value
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join("");
});

function toggleDropdown() {
  isDropdownOpen.value = !isDropdownOpen.value;
}

function handleClickOutside(event) {
  if (isDropdownOpen.value && accountMenu.value && !accountMenu.value.contains(event.target)) {
    isDropdownOpen.value = false;
  }
}

function handleEscape(event) {
  if (event.key === "Escape") isDropdownOpen.value = false;
}

onMounted(() => {
  document.addEventListener("click", handleClickOutside);
  document.addEventListener("keydown", handleEscape);
});

onBeforeUnmount(() => {
  document.removeEventListener("click", handleClickOutside);
  document.removeEventListener("keydown", handleEscape);
});

function logout() {
  isDropdownOpen.value = false;
  authStore.clearToken();
  // Admin has no login page of its own; signing in only ever happens on the landing site.
  window.location.href = `${import.meta.env.VITE_LANDING_URL}/`;
}

async function fetchCurrentUser() {
  if (!authStore.token && !localStorage.getItem("token")) return;
  try {
    const response = await axios.get(`${url}/auth/user`, setHeaders());
    userName.value = response.data.name;
  } catch (error) {
    console.error(error);
  }
}

onMounted(fetchCurrentUser);
// The cross-app login handoff sets the token asynchronously (inside the
// router guard), after this component has already mounted, so watch it too.
watch(
  () => authStore.token,
  (token) => {
    if (token) fetchCurrentUser();
  },
);
</script>

<style scoped>
/* Add any additional scoped styles if needed */
</style>
