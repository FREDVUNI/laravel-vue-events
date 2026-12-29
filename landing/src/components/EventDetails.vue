<template>
  <div class="bg-gray-100 min-h-screen py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <router-link to="/" class="text-indigo-600 hover:text-indigo-800"
        >&larr; Back to events</router-link
      >

      <div v-if="loading" class="text-center py-20 text-gray-600">
        Loading event...
      </div>

      <div v-else-if="error" class="text-center py-20 text-red-600">
        {{ error }}
      </div>

      <div v-else-if="event" class="bg-white rounded-lg shadow mt-6 overflow-hidden">
        <img
          :src="eventImageUrl(event.image)"
          :alt="event.title"
          class="w-full h-96 object-cover"
        />
        <div class="p-8">
          <h1 class="text-3xl font-bold text-gray-800">{{ event.title }}</h1>
          <p class="mt-2 text-gray-500">
            {{ formatDate(event.start_date) }} &mdash;
            {{ formatDate(event.end_date) }}
          </p>
          <p v-if="event.location" class="mt-1 text-gray-500">
            {{ event.location }}
          </p>
          <p class="mt-6 text-gray-700 whitespace-pre-line">
            {{ event.description }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "EventDetails",
  data() {
    return {
      event: null,
      loading: true,
      error: null,
    };
  },
  mounted() {
    this.fetchEvent();
  },
  methods: {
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
      if (!image) return "";
      if (/^https?:\/\//i.test(image)) return image;
      const apiUrl = import.meta.env.VITE_API_URL || "";
      return `${apiUrl.replace(/\/api\/?$/, "")}/uploads/events/${image}`;
    },
  },
};
</script>
