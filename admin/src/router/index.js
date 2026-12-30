import { createRouter, createWebHistory } from "vue-router";
import DashboardView from "../views/DashboardView.vue";
import ProfileView from "../views/users/ProfileView.vue";
import EventView from "../views/events/EventView.vue";
import UserView from "../views/users/UserView.vue";
import PaymentView from "../views/payments/PaymentView.vue";
import AttendeeView from "../views/attendees/AttendeeView.vue";
import CategoryView from "../views/categories/CategoryView.vue";
import NotFoundView from "../views/NotFoundView.vue";
import { useAuthStore } from "../stores/authStore";
import { toast } from "vue3-toastify";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      name: "home",
      component: DashboardView,
      meta: { requiresAuth: true },
    },
    {
      path: "/dashboard",
      redirect: "/",
    },
    {
      path: "/profile",
      name: "profile",
      component: ProfileView,
      meta: { requiresAuth: true },
    },
    {
      path: "/attendee-management",
      name: "attendees",
      component: AttendeeView,
      meta: { requiresAuth: true },
    },
    {
      path: "/event-management",
      name: "events",
      component: EventView,
      meta: { requiresAuth: true },
    },
    {
      path: "/users",
      name: "users",
      component: UserView,
      meta: { requiresAuth: true, adminOnly: true },
    },
    {
      path: "/categories",
      name: "categories",
      component: CategoryView,
      meta: { requiresAuth: true, adminOnly: true },
    },
    {
      path: "/payment-management",
      name: "payments",
      component: PaymentView,
      meta: { requiresAuth: true },
    },
    {
      path: "/:catchAll(.*)",
      name: "not-found",
      component: NotFoundView,
    },
  ],
});

// Admin has no login page of its own — signing in always happens on the
// landing site, which hands an authenticated session off to admin via a
// ?token=&role= redirect (see the guard below). Anyone who ends up here
// without a session, or who signs out, is sent back there.
const goToLanding = () => {
  window.location.href = `${import.meta.env.VITE_LANDING_URL}/`;
};

// Global navigation guard
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();

  // Seamless handoff from the landing site's login: ?token=...&role=...
  if (to.query.token) {
    authStore.setToken(to.query.token);
    authStore.setRole(to.query.role || authStore.role);
    const { token: _token, role: _role, ...rest } = to.query;
    next({ path: to.path, query: rest, replace: true });
    return;
  }

  const token = localStorage.getItem("token");
  const isAuthenticated = authStore.isAuthenticated || !!token;

  if (to.meta.requiresAuth && !isAuthenticated) {
    goToLanding();
    next(false);
  } else if (isAuthenticated && authStore.role === "attendee") {
    authStore.clearToken();
    goToLanding();
    next(false);
  } else if (to.meta.adminOnly && authStore.role !== "admin") {
    toast.error("You don't have access to that page.", {
      position: "top-right",
      timeout: 3000,
    });
    next("/");
  } else {
    next();
  }
});

export default router;
