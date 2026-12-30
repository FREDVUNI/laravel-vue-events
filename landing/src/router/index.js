import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/authStore";
import HomeView from "../views/HomeView.vue";
import EventsBrowseView from "../views/EventsBrowseView.vue";
import EventDetailsView from "../views/EventDetailsView.vue";
import LoginView from "../views/LoginView.vue";
import SignupView from "../views/SignupView.vue";
import TermsView from "../views/TermsView.vue";
import PrivacyView from "../views/PrivacyView.vue";
import NotFoundView from "../views/NotFoundView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      name: "home",
      component: HomeView,
    },
    {
      path: "/events",
      name: "events-browse",
      component: EventsBrowseView,
    },
    {
      path: "/events/:slug",
      name: "event-details",
      component: EventDetailsView,
    },
    {
      path: "/login",
      name: "login",
      component: LoginView,
    },
    {
      path: "/signup",
      name: "signup",
      component: SignupView,
    },
    {
      path: "/terms",
      name: "terms",
      component: TermsView,
    },
    {
      path: "/privacy",
      name: "privacy",
      component: PrivacyView,
    },
    {
      path: "/:catchAll(.*)",
      name: "not-found",
      component: NotFoundView,
    },
  ],
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) return savedPosition;
    return { top: 0 };
  },
});

// Signing out of the admin app hard-redirects here with ?logout=1 — the
// admin app's own logout only clears its own (separate-origin) storage, so
// landing must clear its own session too, or its navbar keeps showing the
// user as signed in.
router.beforeEach((to, from, next) => {
  if (to.query.logout) {
    useAuthStore().logout();
    const { logout: _logout, ...rest } = to.query;
    next({ path: to.path, query: rest, replace: true });
    return;
  }
  next();
});

export default router;
