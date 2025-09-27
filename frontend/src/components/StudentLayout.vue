<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
      <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4">
          <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <h1 class="text-xl font-semibold text-gray-900">Islamic LMS - Student Portal</h1>
        </div>
        <div class="flex items-center space-x-4">
          <div class="relative">
            <button class="p-2 text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-12"></path>
              </svg>
            </button>
          </div>
          <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-700">{{ user?.name }}</span>
            <button @click="logout" class="text-sm text-red-600 hover:text-red-800">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <div class="flex">
      <!-- Sidebar -->
      <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static lg:translate-x-0 inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform transition-transform duration-300 ease-in-out lg:shadow-none border-r border-gray-200">
        <nav class="mt-8 px-4">
          <ul class="space-y-2">
            <li><router-link to="/student" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700" :class="$route.path === '/student' ? 'bg-emerald-50 text-emerald-700' : ''">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path></svg>
              Dashboard
            </router-link></li>
            <li><router-link to="/student/courses" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700" :class="$route.path.includes('/courses') ? 'bg-emerald-50 text-emerald-700' : ''">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path></svg>
              My Courses
            </router-link></li>
            <li><router-link to="/student/lectures" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
              Recorded Lectures
            </router-link></li>
            <li><router-link to="/student/live-classes" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
              Live Classes
            </router-link></li>
            <li><router-link to="/student/materials" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
              Study Materials
            </router-link></li>
            <li><router-link to="/student/quizzes" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
              Quizzes & Exams
            </router-link></li>
            <li><router-link to="/student/assignments" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
              Assignments
            </router-link></li>
            <li><router-link to="/student/payments" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
              Payment History
            </router-link></li>
            <li><router-link to="/student/notifications" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-12"></path></svg>
              Notifications
            </router-link></li>
            <li><router-link to="/student/profile" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
              Profile
            </router-link></li>
          </ul>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 lg:ml-0">
        <div class="p-6">
          <slot />
        </div>
      </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-auto">
      <div class="px-6 py-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
          <p class="text-sm text-gray-600">© 2024 Islamic LMS. All rights reserved.</p>
          <div class="flex space-x-4 mt-2 md:mt-0">
            <a href="#" class="text-sm text-gray-600 hover:text-emerald-600">Help</a>
            <a href="#" class="text-sm text-gray-600 hover:text-emerald-600">Support</a>
            <a href="#" class="text-sm text-gray-600 hover:text-emerald-600">Privacy</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { useAuthStore } from '../stores/auth'

export default {
  name: 'StudentLayout',
  data() {
    return {
      sidebarOpen: false
    }
  },
  computed: {
    user() {
      const authStore = useAuthStore()
      return authStore.user
    }
  },
  methods: {
    async logout() {
      const authStore = useAuthStore()
      try {
        await authStore.logout()
      } catch (error) {
        console.error('Logout error:', error)
      }
      // Force clear all auth data
      authStore.clearAuth()
      localStorage.clear()
      // Force redirect using window.location
      window.location.href = '/login'
    }
  }
}
</script>