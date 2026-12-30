<template>
  <div id="app" class="flex h-screen">
    <template v-if="!$route.name || $route.name !== 'not-found'">
      <SideBar :open="sidebarOpen" @close="sidebarOpen = false" @open-profile="openProfile" />
      <div class="flex flex-1 flex-col min-w-0 md:ml-64">
        <TopBar
          class="w-full"
          @toggle-sidebar="sidebarOpen = !sidebarOpen"
          @open-profile="openProfile"
        />
        <div class="flex-1 min-w-0">
          <router-view />
        </div>
      </div>
    </template>
    <template v-else>
      <div class="flex-1">
        <router-view />
      </div>
    </template>

    <ProfileModal
      v-if="showProfileModal"
      :focus-password="focusPasswordOnOpen"
      @close="showProfileModal = false"
    />
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterView } from "vue-router";
import SideBar from "./components/layout/SideBar.vue";
import TopBar from "./components/layout/TopBar.vue";
import ProfileModal from "./components/users/ProfileModal.vue";

const sidebarOpen = ref(false);
const showProfileModal = ref(false);
const focusPasswordOnOpen = ref(false);

function openProfile(focusPassword = false) {
  focusPasswordOnOpen.value = focusPassword;
  showProfileModal.value = true;
}
</script>

<style>
@import "vuetify/dist/vuetify.css";
</style>
