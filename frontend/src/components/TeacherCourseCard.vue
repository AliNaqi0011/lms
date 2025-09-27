<template>
  <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
    <div class="aspect-video bg-gradient-to-br from-emerald-400 to-teal-500 rounded-lg mb-4 flex items-center justify-center">
      <i class="fas fa-graduation-cap text-white text-2xl"></i>
    </div>
    <h4 class="font-semibold text-gray-900 mb-2">{{ course.title }}</h4>
    <p class="text-sm text-gray-600 mb-3">{{ course.description || 'No description available' }}</p>
    
    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
      <span>{{ course.students_count || 0 }} students</span>
      <span>{{ course.lessons_count || 0 }} lessons</span>
    </div>
    
    <div class="flex space-x-2">
      <button 
        @click="$emit('edit', course)"
        class="flex-1 bg-emerald-600 text-white py-2 px-3 rounded-lg hover:bg-emerald-700 transition-colors text-sm"
      >
        Edit Course
      </button>
      <button 
        @click="$emit('view-students', course)"
        class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-lg hover:bg-blue-700 transition-colors text-sm"
      >
        View Students
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TeacherCourseCard',
  props: {
    course: { type: Object, required: true }
  },
  emits: ['edit', 'view-students']
}
</script>