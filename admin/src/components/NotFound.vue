<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="max-w-md w-full text-center">
      <div
        class="mx-auto mb-6 h-20 w-20 rounded-2xl bg-indigo-50 flex items-center justify-center"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <p class="text-sm font-bold tracking-[0.2em] uppercase text-indigo-500 mb-2">Error 404</p>
      <h1 class="text-3xl font-bold text-gray-900 mb-3">Page not found</h1>
      <p class="text-gray-500 mb-8">
        The page you're looking for doesn't exist or may have moved.
      </p>
      <div class="flex items-center justify-center gap-3">
        <button
          type="button"
          @click="$router.back()"
          class="px-5 py-2.5 rounded-lg border border-gray-200 text-gray-700 font-semibold hover:bg-gray-100 transition"
        >
          Go back
        </button>
        <router-link
          to="/"
          class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition"
        >
          Go to dashboard
        </router-link>
      </div>
    </div>
  </div>
</template>
