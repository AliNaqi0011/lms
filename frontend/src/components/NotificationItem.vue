<template>
  <div 
    :class="[
      'p-3 rounded-lg border cursor-pointer transition-colors',
      notification.is_read ? 'bg-gray-50 border-gray-200' : 'bg-blue-50 border-blue-200'
    ]"
    @click="markAsRead"
  >
    <div class="flex items-start justify-between">
      <div class="flex-1">
        <h4 class="text-sm font-medium text-gray-900">{{ notification.title }}</h4>
        <p class="text-sm text-gray-600 mt-1">{{ notification.message }}</p>
        <p class="text-xs text-gray-500 mt-2">{{ timeAgo(notification.created_at) }}</p>
      </div>
      <div v-if="!notification.is_read" class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1"></div>
    </div>
  </div>
</template>

<script>
import { timeAgo } from '../utils/dateHelpers'

export default {
  name: 'NotificationItem',
  props: {
    notification: { type: Object, required: true }
  },
  emits: ['mark-read'],
  methods: {
    timeAgo,
    markAsRead() {
      if (!this.notification.is_read) {
        this.$emit('mark-read', this.notification.id)
      }
    }
  }
}
</script>