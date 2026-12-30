<template>
  <div
    v-if="open"
    class="fixed inset-0 bg-black/50 z-30 md:hidden"
    @click="$emit('close')"
  ></div>

  <aside
    class="bg-gray-800 text-gray-100 w-64 py-4 px-6 h-screen overflow-y-auto fixed top-0 left-0 z-40 transition-transform duration-200 ease-in-out md:translate-x-0"
    :class="open ? 'translate-x-0' : '-translate-x-full'"
  >
    <div class="flex items-center justify-between mb-5 mt-5">
      <h3 class="text-2xl font-bold tracking-wider ml-3">Admin</h3>
      <button
        class="md:hidden p-2 rounded-md bg-gray-700 text-white"
        aria-label="Close menu"
        @click="$emit('close')"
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
            d="M6 18L18 6M6 6l12 12"
          ></path>
        </svg>
      </button>
    </div>

    <ul>
      <li>
        <router-link
          to="/"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/' }"
          @click="$emit('close')"
        >
          Dashboard
        </router-link>
      </li>
      <li>
        <router-link
          to="/attendee-management"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/attendee-management' }"
          @click="$emit('close')"
        >
          Attendee Management
        </router-link>
      </li>
      <li>
        <router-link
          to="/event-management"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/event-management' }"
          @click="$emit('close')"
        >
          Event Management
        </router-link>
      </li>
      <li v-if="isAdmin">
        <router-link
          to="/users"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/users' }"
          @click="$emit('close')"
        >
          Users
        </router-link>
      </li>
      <li v-if="isAdmin">
        <router-link
          to="/categories"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/categories' }"
          @click="$emit('close')"
        >
          Event Categories
        </router-link>
      </li>
      <li>
        <router-link
          to="/payment-management"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/payment-management' }"
          @click="$emit('close')"
        >
          Payments
        </router-link>
      </li>
      <li>
        <router-link
          to="/profile"
          class="block py-2 px-4 hover:bg-gray-700 rounded transition duration-300"
          :class="{ 'bg-gray-700': $route.path === '/profile' }"
          @click="$emit('close')"
        >
          Profile
        </router-link>
      </li>
    </ul>
  </aside>
</template>

<script>
import { useAuthStore } from "../../stores/authStore";

export default {
  props: {
    open: {
      type: Boolean,
      default: false,
    },
  },
  emits: ["close"],
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
  computed: {
    isAdmin() {
      return this.authStore.role === "admin";
    },
  },
};
</script>
