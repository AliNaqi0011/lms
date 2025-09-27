<template>
  <div class="flex items-start space-x-3">
    <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0">
      <i :class="iconClass" class="text-emerald-600 text-sm"></i>
    </div>
    <div class="flex-1 min-w-0">
      <p class="text-sm text-gray-900">{{ activity.message }}</p>
      <p class="text-xs text-gray-500 mt-1">{{ timeAgo(activity.created_at) }}</p>
    </div>
  </div>
</template>

<script>
import { timeAgo } from '../utils/dateHelpers'

export default {
  name: 'ActivityItem',
  props: {
    activity: { type: Object, required: true }
  },
  computed: {
    iconClass() {
      const iconMap = {
        assignment_submitted: 'fas fa-clipboard-check',
        course_enrolled: 'fas fa-book-open',
        exam_completed: 'fas fa-graduation-cap',
        payment_made: 'fas fa-credit-card'
      }
      return iconMap[this.activity.type] || 'fas fa-info-circle'
    }
  },
  methods: {
    timeAgo
  }
}
</script>