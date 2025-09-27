<template>
  <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="$emit('close')">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" @click.stop>
      <div class="flex justify-between items-center pb-3 border-b">
        <h3 class="text-lg font-semibold text-gray-900">Create New Course</h3>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      
      <form @submit.prevent="createCourse" class="pt-4">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Course Title</label>
            <input 
              v-model="form.title" 
              type="text" 
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
              placeholder="Enter course title"
            >
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea 
              v-model="form.description" 
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
              placeholder="Enter course description"
            ></textarea>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
              <input 
                v-model="form.price" 
                type="number" 
                min="0"
                step="0.01"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
                placeholder="0.00"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Duration (weeks)</label>
              <input 
                v-model="form.duration_weeks" 
                type="number" 
                min="1"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
                placeholder="4"
              >
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <select 
              v-model="form.category" 
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500"
            >
              <option value="">Select category</option>
              <option value="quran">Quran Studies</option>
              <option value="hadith">Hadith Studies</option>
              <option value="fiqh">Islamic Jurisprudence</option>
              <option value="history">Islamic History</option>
              <option value="arabic">Arabic Language</option>
            </select>
          </div>
        </div>
        
        <div class="flex justify-end space-x-3 pt-6 border-t mt-6">
          <button 
            type="button" 
            @click="$emit('close')"
            class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancel
          </button>
          <button 
            type="submit" 
            :disabled="loading"
            class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 disabled:opacity-50"
          >
            {{ loading ? 'Creating...' : 'Create Course' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { useTeacherStore } from '../stores/teacher'

export default {
  name: 'CreateCourseModal',
  emits: ['close', 'created'],
  setup() {
    const teacherStore = useTeacherStore()
    return { teacherStore }
  },
  data() {
    return {
      loading: false,
      form: {
        title: '',
        description: '',
        price: '',
        duration_weeks: 4,
        category: ''
      }
    }
  },
  methods: {
    async createCourse() {
      this.loading = true
      try {
        await this.teacherStore.createCourse(this.form)
        this.$emit('created')
      } catch (error) {
        alert(error)
      } finally {
        this.loading = false
      }
    }
  }
}
</script>