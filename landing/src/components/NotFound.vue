<template>
  <div class="min-h-screen flex flex-col">
    <nav class="bg-white border-b border-gray-100">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center py-4">
        <router-link to="/" class="flex items-center gap-2 text-lg font-bold text-gray-900">
          <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
          Ratiba
        </router-link>
      </div>
    </nav>

    <div class="flex-1 flex items-center justify-center px-4 py-16 not-found-bg">
      <div class="max-w-md w-full text-center bg-white rounded-3xl shadow-xl p-10">
        <p class="text-sm font-bold tracking-[0.2em] uppercase text-indigo-600 mb-2">Error 404</p>
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Page not found</h1>
        <p class="text-gray-500 mb-8">
          The page you're looking for doesn't exist or may have moved.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
          <router-link
            to="/events"
            class="w-full sm:w-auto px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition"
          >
            Browse events
          </router-link>
          <router-link
            to="/"
            class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition"
          >
            Go home
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.not-found-bg {
  background: radial-gradient(circle at 20% 20%, rgba(99, 102, 241, 0.08), transparent 45%),
    radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.08), transparent 45%);
}
</style>
