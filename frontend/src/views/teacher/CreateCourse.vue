<template>
  <TeacherLayout>
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-2xl font-bold text-gray-900">Create New Course</h2>
          <p class="text-gray-600 mt-1">Fill in the details to create your course</p>
        </div>

        <form @submit.prevent="createCourse" class="p-6 space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
              <input
                v-model="form.title"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Enter course title"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
              <select
                v-model="form.category_id"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="">Select Category</option>
                <option value="1">Quran Studies</option>
                <option value="2">Islamic History</option>
                <option value="3">Arabic Language</option>
                <option value="4">Hadith Studies</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
              <input
                v-model="form.price"
                type="number"
                step="0.01"
                min="0"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="0.00"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
              <select
                v-model="form.level"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="">Select Level</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
            <textarea
              v-model="form.description"
              rows="6"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              placeholder="Describe your course content, objectives, and what students will learn..."
            ></textarea>
          </div>

          <div class="flex justify-end space-x-4">
            <router-link to="/teacher/courses" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
              Cancel
            </router-link>
            <button
              type="submit"
              :disabled="loading"
              class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {{ loading ? 'Creating...' : 'Create Course' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import axios from 'axios'

export default {
  name: 'CreateCourse',
  components: { TeacherLayout },
  data() {
    return {
      loading: false,
      form: {
        title: '',
        description: '',
        category_id: '',
        price: '',
        level: ''
      }
    }
  },
  methods: {
    async createCourse() {
      this.loading = true
      try {
        await axios.post('/api/teacher/courses', this.form)
        this.$router.push('/teacher/courses')
      } catch (error) {
        console.error('Error creating course:', error)
        alert('Error creating course. Please try again.')
      } finally {
        this.loading = false
      }
    }
  }
}
</script>