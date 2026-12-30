<template>
  <div id="app" class="flex h-screen">
    <template v-if="!$route.name || $route.name !== 'not-found'">
      <SideBar :open="sidebarOpen" @close="sidebarOpen = false" />
      <div class="flex flex-1 flex-col min-w-0 md:ml-64">
        <TopBar class="w-full" @toggle-sidebar="sidebarOpen = !sidebarOpen" />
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
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterView } from "vue-router";
import SideBar from "./components/layout/SideBar.vue";
import TopBar from "./components/layout/TopBar.vue";

const sidebarOpen = ref(false);
</script>

<style>
@import "vuetify/dist/vuetify.css";
</style>
