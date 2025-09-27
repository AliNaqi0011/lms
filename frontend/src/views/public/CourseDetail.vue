<template>
  <PublicLayout>
    <section class="bg-emerald-600 py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white mb-2">{{ course?.title || 'Course Details' }}</h1>
        <p class="text-emerald-100" v-if="course?.instructor">Instructor: {{ course.instructor }}</p>
      </div>
    </section>

    <section class="py-12 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="loading" class="flex justify-center items-center py-20">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
        </div>
        <div v-else-if="!course" class="text-center py-12">
          <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
          <h2 class="text-xl font-semibold mb-2">Course not found</h2>
          <router-link to="/courses" class="text-emerald-600 hover:text-emerald-700">Back to all courses</router-link>
        </div>
        <div v-else class="bg-white rounded-xl shadow-md border p-6 space-y-6">
          <p class="text-gray-700">{{ course.description }}</p>
          <div class="flex items-center justify-between">
            <div class="text-gray-600">Level: <span class="font-medium">{{ course.level }}</span></div>
            <div class="text-gray-600">Duration: <span class="font-medium">{{ course.duration_hours || 30 }} hours</span></div>
            <div class="text-emerald-700 font-bold text-xl">${{ Number(course.price).toFixed(2) }}</div>
          </div>
          <div class="pt-4">
            <router-link :to="`/enroll-courses/${course.id}`" class="inline-block bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700">
              Enroll Now
            </router-link>
          </div>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'

export default {
  name: 'CourseDetail',
  components: { PublicLayout },
  data() {
    return {
      course: null,
      loading: true
    }
  },
  async mounted() {
    const id = this.$route.params.id
    try {
      const res = await fetch(`${window.location.origin}/api/public/courses`)
      const data = await res.json()
      if (data.success) {
        const found = data.data.find(c => String(c.id) === String(id))
        if (found) {
          this.course = {
            id: found.id,
            title: found.title,
            description: found.description || 'Learn and master this Islamic subject with expert guidance.',
            instructor: found.instructor?.name || 'Islamic Scholar',
            price: parseFloat(found.price),
            duration_hours: found.duration_hours || 30,
            level: found.level || 'Beginner'
          }
        }
      }
    } catch (e) {
      console.error('Failed to load course', e)
    } finally {
      this.loading = false
    }
  }
}
</script>
