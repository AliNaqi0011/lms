<template>
  <TeacherLayout>
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">My Courses</h2>
        <router-link to="/teacher/create-course" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
          Create New Course
        </router-link>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="course in courses" :key="course.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
          <div class="aspect-video bg-gray-200 flex items-center justify-center">
            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
            </svg>
          </div>
          <div class="p-6">
            <div class="flex justify-between items-start mb-2">
              <h3 class="font-semibold text-gray-900">{{ course.title }}</h3>
              <span class="px-2 py-1 text-xs rounded-full" :class="getStatusClass(course.status)">
                {{ course.status }}
              </span>
            </div>
            <div class="space-y-2 text-sm text-gray-600 mb-4">
              <div class="flex justify-between">
                <span>Students:</span>
                <span>{{ course.students_count }}</span>
              </div>
              <div class="flex justify-between">
                <span>Lessons:</span>
                <span>{{ course.lessons_count }}</span>
              </div>
              <div class="flex justify-between">
                <span>Assignments:</span>
                <span>{{ course.assignments_count }}</span>
              </div>
              <div class="flex justify-between">
                <span>Price:</span>
                <span>${{ course.price }}</span>
              </div>
            </div>
            <div class="flex space-x-2">
              <router-link :to="`/teacher/courses/${course.id}/manage`" class="flex-1 bg-blue-600 text-white py-2 px-3 rounded text-center text-sm hover:bg-blue-700">
                Manage
              </router-link>
              <button @click="editCourse(course)" class="bg-gray-100 text-gray-700 py-2 px-3 rounded text-sm hover:bg-gray-200">
                Edit
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="courses.length === 0" class="text-center py-12">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No courses yet</h3>
        <p class="text-gray-600 mb-4">Create your first course to start teaching</p>
        <router-link to="/teacher/create-course" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
          Create Course
        </router-link>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import axios from 'axios'

export default {
  name: 'TeacherCourses',
  components: { TeacherLayout },
  data() {
    return {
      courses: []
    }
  },
  async mounted() {
    await this.loadCourses()
  },
  methods: {
    async loadCourses() {
      try {
        const response = await axios.get('/api/teacher/courses')
        this.courses = response.data.data
      } catch (error) {
        console.error('Error loading courses:', error)
      }
    },
    getStatusClass(status) {
      const classes = {
        'published': 'bg-green-100 text-green-800',
        'draft': 'bg-yellow-100 text-yellow-800',
        'archived': 'bg-gray-100 text-gray-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    editCourse(course) {
      // Implement edit functionality
      console.log('Edit course:', course)
    }
  }
}
</script>