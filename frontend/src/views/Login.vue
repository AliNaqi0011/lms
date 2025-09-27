<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
        <p class="mt-2 text-sm text-gray-600">Sign in to your Islamic LMS account</p>
      </div>

      <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ error }}
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200"
              placeholder="Enter your email"
            />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200"
              placeholder="Enter your password"
            />
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-emerald-700 hover:to-teal-700 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition duration-200 transform hover:scale-105 disabled:opacity-50"
          >
            <span v-if="loading">Signing in...</span>
            <span v-else>Sign In</span>
          </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-200">
          <p class="text-sm text-gray-600 text-center mb-4">Demo Accounts:</p>
          <div class="space-y-2 text-xs">
            <div class="flex justify-between bg-gray-50 p-2 rounded">
              <span class="font-medium">Teacher:</span>
              <span>teacher@islamiclms.com / password</span>
            </div>
            <div class="flex justify-between bg-gray-50 p-2 rounded">
              <span class="font-medium">Student:</span>
              <span>student@islamiclms.com / password</span>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center">
        <router-link to="/" class="text-sm text-emerald-600 hover:text-emerald-500 font-medium">
          ← Back to Home
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import { useAuth } from '../composables/useAuth'

export default {
  name: 'Login',
  setup() {
    const { login, loading, error, redirectBasedOnRole } = useAuth()
    
    return {
      login,
      loading,
      error,
      redirectBasedOnRole
    }
  },
  data() {
    return {
      form: {
        email: '',
        password: ''
      }
    }
  },
  methods: {
    async handleLogin() {
      if (!this.form.email || !this.form.password) {
        this.error = 'Please fill in all fields.'
        return
      }

      try {
        const response = await this.login(this.form)
        const userRole = response.user.role
        this.redirectBasedOnRole(userRole)
      } catch (error) {
        // Error is already handled in the composable
        console.error('Login failed:', error)
      }
    },
    
    clearError() {
      this.error = null
    }
  },
  
  watch: {
    'form.email'() {
      this.clearError()
    },
    'form.password'() {
      this.clearError()
    }
  }
}
</script>