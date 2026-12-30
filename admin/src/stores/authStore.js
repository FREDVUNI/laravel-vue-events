import { defineStore } from "pinia";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    isAuthenticated: false,
    token: localStorage.getItem("token") || null,
    role: localStorage.getItem("role") || null,
  }),
  actions: {
    initializeAuth() {
      // Sync isAuthenticated with token on app startup
      this.isAuthenticated = !!this.token;
      this.role = localStorage.getItem("role") || null;
    },
    setAuthenticated(value) {
      this.isAuthenticated = value;
     },
    setToken(token) {
      this.token = token;
      this.isAuthenticated = true; // Automatically set authenticated when token is set
      localStorage.setItem("token", token);
    },
    setRole(role) {
      this.role = role;
      localStorage.setItem("role", role);
    },
    clearToken() {
      this.token = null;
      this.isAuthenticated = false; // Automatically clear authenticated state
      this.role = null;
      localStorage.removeItem("token");
      localStorage.removeItem("role");
    },
  },
});
