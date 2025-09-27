<template>
  <StudentLayout>
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Notifications</h2>
        <div class="flex space-x-2">
          <button @click="markAllAsRead" class="text-sm text-emerald-600 hover:text-emerald-800">
            Mark all as read
          </button>
          <button @click="clearAll" class="text-sm text-red-600 hover:text-red-800">
            Clear all
          </button>
        </div>
      </div>

      <!-- Notification Filters -->
      <div class="flex space-x-2">
        <button 
          v-for="filter in filters" 
          :key="filter.key"
          @click="activeFilter = filter.key"
          :class="activeFilter === filter.key ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700'"
          class="px-4 py-2 rounded-lg border hover:shadow-sm transition-shadow"
        >
          {{ filter.label }}
          <span v-if="filter.count > 0" class="ml-2 px-2 py-1 text-xs rounded-full" :class="activeFilter === filter.key ? 'bg-emerald-500' : 'bg-gray-200'">
            {{ filter.count }}
          </span>
        </button>
      </div>

      <!-- Notifications List -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="divide-y divide-gray-200">
          <div 
            v-for="notification in filteredNotifications" 
            :key="notification.id"
            class="p-6 hover:bg-gray-50 transition-colors"
            :class="{ 'bg-blue-50': !notification.read }"
          >
            <div class="flex items-start space-x-4">
              <div class="flex-shrink-0">
                <div class="p-2 rounded-lg" :class="getIconClass(notification.type)">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path v-if="notification.type === 'class'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    <path v-else-if="notification.type === 'assignment'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    <path v-else-if="notification.type === 'result'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    <path v-else-if="notification.type === 'announcement'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-12"></path>
                  </svg>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                  <h4 class="text-sm font-medium text-gray-900">{{ notification.title }}</h4>
                  <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500">{{ notification.time }}</span>
                    <div v-if="!notification.read" class="w-2 h-2 bg-blue-600 rounded-full"></div>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mt-1">{{ notification.message }}</p>
                <div v-if="notification.action" class="mt-3">
                  <button class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">
                    {{ notification.action }}
                  </button>
                </div>
              </div>
              <div class="flex-shrink-0">
                <button @click="markAsRead(notification.id)" v-if="!notification.read" class="text-gray-400 hover:text-gray-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </button>
                <button @click="deleteNotification(notification.id)" class="text-gray-400 hover:text-red-600 ml-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <div v-if="filteredNotifications.length === 0" class="p-12 text-center">
          <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-12"></path>
          </svg>
          <p class="text-gray-500">No notifications found</p>
        </div>
      </div>
    </div>
  </StudentLayout>
</template>

<script>
import StudentLayout from '../../components/StudentLayout.vue'

export default {
  name: 'StudentNotifications',
  components: { StudentLayout },
  data() {
    return {
      activeFilter: 'all',
      notifications: [
        {
          id: 1,
          type: 'class',
          title: 'New Live Class Scheduled',
          message: 'Advanced Tajweed Rules class scheduled for tomorrow at 2:00 PM',
          time: '2 hours ago',
          read: false,
          action: 'Join Class'
        },
        {
          id: 2,
          type: 'result',
          title: 'Quiz Results Available',
          message: 'Your Islamic History Quiz results are now available. You scored 85%!',
          time: '1 day ago',
          read: false,
          action: 'View Results'
        },
        {
          id: 3,
          type: 'assignment',
          title: 'Assignment Due Reminder',
          message: 'Your Tajweed Practice Recording assignment is due in 2 days',
          time: '2 days ago',
          read: true,
          action: 'Submit Assignment'
        },
        {
          id: 4,
          type: 'announcement',
          title: 'New Course Available',
          message: 'Islamic Finance Fundamentals course is now available for enrollment',
          time: '3 days ago',
          read: true,
          action: 'Enroll Now'
        },
        {
          id: 5,
          type: 'result',
          title: 'Assignment Graded',
          message: 'Your Arabic Translation Exercise has been graded. Grade: A-',
          time: '1 week ago',
          read: true,
          action: 'View Feedback'
        }
      ]
    }
  },
  computed: {
    filters() {
      return [
        { key: 'all', label: 'All', count: this.notifications.length },
        { key: 'unread', label: 'Unread', count: this.notifications.filter(n => !n.read).length },
        { key: 'class', label: 'Classes', count: this.notifications.filter(n => n.type === 'class').length },
        { key: 'assignment', label: 'Assignments', count: this.notifications.filter(n => n.type === 'assignment').length },
        { key: 'result', label: 'Results', count: this.notifications.filter(n => n.type === 'result').length },
        { key: 'announcement', label: 'Announcements', count: this.notifications.filter(n => n.type === 'announcement').length }
      ]
    },
    filteredNotifications() {
      if (this.activeFilter === 'all') return this.notifications
      if (this.activeFilter === 'unread') return this.notifications.filter(n => !n.read)
      return this.notifications.filter(n => n.type === this.activeFilter)
    }
  },
  methods: {
    getIconClass(type) {
      const classes = {
        'class': 'bg-red-100 text-red-600',
        'assignment': 'bg-blue-100 text-blue-600',
        'result': 'bg-green-100 text-green-600',
        'announcement': 'bg-purple-100 text-purple-600'
      }
      return classes[type] || 'bg-gray-100 text-gray-600'
    },
    markAsRead(id) {
      const notification = this.notifications.find(n => n.id === id)
      if (notification) {
        notification.read = true
      }
    },
    markAllAsRead() {
      this.notifications.forEach(n => n.read = true)
    },
    deleteNotification(id) {
      const index = this.notifications.findIndex(n => n.id === id)
      if (index > -1) {
        this.notifications.splice(index, 1)
      }
    },
    clearAll() {
      this.notifications = []
    }
  }
}
</script>