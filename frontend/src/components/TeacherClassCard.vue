<template>
  <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
    <div class="flex items-center space-x-4">
      <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
        <i class="fas fa-chalkboard-teacher text-blue-600"></i>
      </div>
      <div>
        <h4 class="font-medium text-gray-900">{{ classData.title }}</h4>
        <p class="text-sm text-gray-500">
          {{ formatTime(classData.start_time) }} - {{ classData.course_name }}
        </p>
        <p class="text-xs text-gray-400">{{ classData.students_count || 0 }} students</p>
      </div>
    </div>
    <div class="flex items-center space-x-2">
      <span :class="statusBadgeClass">{{ classData.status }}</span>
      <button 
        v-if="classData.status === 'live'" 
        @click="$emit('start', classData)"
        class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors"
      >
        Join Class
      </button>
      <button 
        v-else-if="classData.status === 'upcoming'" 
        @click="$emit('start', classData)"
        class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors"
      >
        Start Class
      </button>
      <button 
        @click="$emit('take-attendance', classData)"
        class="bg-emerald-600 text-white px-3 py-1 rounded text-sm hover:bg-emerald-700 transition-colors"
      >
        Attendance
      </button>
    </div>
  </div>
</template>

<script>
import { formatTime } from '../utils/dateHelpers'

export default {
  name: 'TeacherClassCard',
  props: {
    classData: { type: Object, required: true }
  },
  emits: ['start', 'take-attendance'],
  computed: {
    statusBadgeClass() {
      const statusMap = {
        live: 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800',
        upcoming: 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800',
        completed: 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800'
      }
      return statusMap[this.classData.status] || statusMap.upcoming
    }
  },
  methods: {
    formatTime
  }
}
</script>