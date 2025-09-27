<template>
  <PublicLayout>
    <section class="py-24 bg-white">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>
        <p class="text-gray-600 mb-8">The page you are looking for could not be found.</p>
        <router-link to="/" class="bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700">Back to Home</router-link>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'

export default { name: 'NotFound', components: { PublicLayout } }
</script>
