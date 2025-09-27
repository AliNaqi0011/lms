<template>
  <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
    <div class="aspect-video bg-gradient-to-br from-emerald-400 to-teal-500 rounded-lg mb-4 flex items-center justify-center">
      <i class="fas fa-book-open text-white text-2xl"></i>
    </div>
    <h4 class="font-semibold text-gray-900 mb-2">{{ course.title }}</h4>
    <p class="text-sm text-gray-600 mb-3">Instructor: {{ course.instructor || 'Islamic Teacher' }}</p>
    <div class="mb-3">
      <div class="flex justify-between text-sm text-gray-600 mb-1">
        <span>Progress</span>
        <span>{{ course.progress || 0 }}%</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-2">
        <div 
          class="bg-emerald-600 h-2 rounded-full transition-all duration-300" 
          :style="`width: ${course.progress || 0}%`"
        ></div>
      </div>
    </div>
    <button 
      @click="$emit('continue', course)"
      class="w-full bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700 transition-colors"
    >
      Continue Learning
    </button>
  </div>
</template>

<script>
export default {
  name: 'CourseCard',
  props: {
    course: { type: Object, required: true }
  },
  emits: ['continue']
}
</script>