<template>
  <div class="min-h-screen bg-white">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <router-link to="/" class="flex items-center space-x-2">
              <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-sm">IL</span>
              </div>
              <span class="text-xl font-bold text-gray-900">Islamic LMS</span>
            </router-link>
          </div>
          
          <div class="hidden md:flex items-center space-x-8">
            <router-link to="/" class="text-gray-700 hover:text-emerald-600 font-medium">Home</router-link>
            <router-link to="/about" class="text-gray-700 hover:text-emerald-600 font-medium">About</router-link>
            <router-link to="/courses" class="text-gray-700 hover:text-emerald-600 font-medium">Courses</router-link>
            <router-link to="/blog" class="text-gray-700 hover:text-emerald-600 font-medium">Blog</router-link>
            <router-link to="/donate" class="text-gray-700 hover:text-emerald-600 font-medium">Donate</router-link>
            <router-link to="/contact" class="text-gray-700 hover:text-emerald-600 font-medium">Contact</router-link>
            <template v-if="isAuthenticated">
              <router-link :to="dashboardLink" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Dashboard</router-link>
              <button @click="logout" class="text-gray-700 hover:text-emerald-600 font-medium">Logout</button>
            </template>
            <template v-else>
              <router-link to="/login" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">Login</router-link>
            </template>
          </div>

          <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
        </div>

        <!-- Mobile Menu -->
        <div v-if="mobileMenuOpen" class="md:hidden py-4 border-t border-gray-200">
          <div class="flex flex-col space-y-2">
            <router-link to="/" class="text-gray-700 hover:text-emerald-600 py-2">Home</router-link>
            <router-link to="/about" class="text-gray-700 hover:text-emerald-600 py-2">About</router-link>
            <router-link to="/courses" class="text-gray-700 hover:text-emerald-600 py-2">Courses</router-link>
            <router-link to="/blog" class="text-gray-700 hover:text-emerald-600 py-2">Blog</router-link>
            <router-link to="/donate" class="text-gray-700 hover:text-emerald-600 py-2">Donate</router-link>
            <router-link to="/contact" class="text-gray-700 hover:text-emerald-600 py-2">Contact</router-link>
            <template v-if="isAuthenticated">
              <router-link :to="dashboardLink" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 mt-2">Dashboard</router-link>
              <button @click="logout" class="text-gray-700 hover:text-emerald-600 py-2 text-left">Logout</button>
            </template>
            <template v-else>
              <router-link to="/login" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 mt-2">Login</router-link>
            </template>
          </div>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main>
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <div class="flex items-center space-x-2 mb-4">
              <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-sm">IL</span>
              </div>
              <span class="text-xl font-bold">Islamic LMS</span>
            </div>
            <p class="text-gray-400">Empowering Islamic education through modern technology and traditional wisdom.</p>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Quick Links</h3>
            <div class="space-y-2">
              <router-link to="/courses" class="block text-gray-400 hover:text-white">Courses</router-link>
              <router-link to="/about" class="block text-gray-400 hover:text-white">About Us</router-link>
              <router-link to="/blog" class="block text-gray-400 hover:text-white">Blog</router-link>
              <router-link to="/contact" class="block text-gray-400 hover:text-white">Contact</router-link>
            </div>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Support</h3>
            <div class="space-y-2">
              <router-link to="/donate" class="block text-gray-400 hover:text-white">Donate</router-link>
              <a href="#" class="block text-gray-400 hover:text-white">Help Center</a>
              <a href="#" class="block text-gray-400 hover:text-white">Privacy Policy</a>
              <a href="#" class="block text-gray-400 hover:text-white">Terms of Service</a>
            </div>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Connect</h3>
            <div class="flex space-x-4">
              <a href="#" class="text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
              </a>
              <a href="#" class="text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
              </a>
            </div>
          </div>
        </div>
        
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
          <p>&copy; 2024 Islamic LMS. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { useAuthStore } from '../stores/auth'

export default {
  name: 'PublicLayout',
  data() {
    return {
      mobileMenuOpen: false
    }
  },
  computed: {
    isAuthenticated() {
      const store = useAuthStore()
      return store.isAuthenticated
    },
    user() {
      const store = useAuthStore()
      return store.user
    },
    dashboardLink() {
      const role = this.user?.role
      if (role === 'teacher') return '/teacher'
      if (role === 'student') return '/student'
      if (role === 'admin' || role === 'super_admin') return '/admin/dashboard'
      return '/login'
    }
  },
  methods: {
    async logout() {
      const store = useAuthStore()
      try {
        await store.logout()
        this.$router.push('/login')
      } catch (e) {
        this.$router.push('/login')
      }
    }
  }
}
</script>