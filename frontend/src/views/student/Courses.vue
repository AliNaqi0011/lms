<template>
  <StudentLayout>
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">My Courses</h2>
        <div class="flex space-x-2">
          <button @click="activeTab = 'ongoing'" :class="activeTab === 'ongoing' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700'" class="px-4 py-2 rounded-lg border">Ongoing</button>
          <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700'" class="px-4 py-2 rounded-lg border">Completed</button>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="course in filteredCourses" :key="course.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
          <div class="aspect-video bg-gray-200 flex items-center justify-center">
            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="p-6">
            <h3 class="font-semibold text-gray-900 mb-2">{{ course.title }}</h3>
            <p class="text-sm text-gray-600 mb-4">{{ course.instructor }}</p>
            <div class="mb-4">
              <div class="flex justify-between text-sm text-gray-600 mb-1">
                <span>Progress</span>
                <span>{{ course.progress }}%</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-emerald-600 h-2 rounded-full" :style="`width: ${course.progress}%`"></div>
              </div>
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700">
              {{ course.progress === 100 ? 'Review Course' : 'Continue Learning' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </StudentLayout>
</template>

<script>
import StudentLayout from '../../components/StudentLayout.vue'

export default {
  name: 'StudentCourses',
  components: { StudentLayout },
  data() {
    return {
      activeTab: 'ongoing',
      courses: [
        { id: 1, title: 'Quran Recitation & Tajweed', progress: 75, instructor: 'Sheikh Ahmad' },
        { id: 2, title: 'Islamic History', progress: 100, instructor: 'Dr. Fatima' },
        { id: 3, title: 'Arabic Language', progress: 60, instructor: 'Ustadh Omar' }
      ]
    }
  },
  computed: {
    filteredCourses() {
      return this.activeTab === 'ongoing' 
        ? this.courses.filter(c => c.progress < 100)
        : this.courses.filter(c => c.progress === 100)
    }
  }
}
</script>