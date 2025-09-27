import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import { useAuthStore } from '../stores/auth'
import ErrorHandler from '../utils/errorHandler'

export function useAuth() {
  const authStore = useAuthStore()
  const router = useRouter()
  const loading = ref(false)
  const error = ref(null)

  const user = computed(() => authStore.user)
  const isAuthenticated = computed(() => authStore.isAuthenticated)
  const token = computed(() => authStore.token)

  const login = async (credentials) => {
    loading.value = true
    error.value = null

    try {
      const response = await axios.post('/api/login', {
        email: credentials.email?.trim(),
        password: credentials.password
      })

      if (response.data.success) {
        await authStore.login(response.data)
        return response.data
      } else {
        throw new Error(response.data.message || 'Login failed')
      }
    } catch (err) {
      const errorInfo = ErrorHandler.handleApiError(err)
      error.value = errorInfo.message
      throw err
    } finally {
      loading.value = false
    }
  }

  const register = async (userData) => {
    loading.value = true
    error.value = null

    try {
      const response = await axios.post('/api/register', {
        name: userData.name?.trim(),
        email: userData.email?.trim(),
        password: userData.password,
        password_confirmation: userData.password_confirmation,
        phone: userData.phone?.trim()
      })

      if (response.data.success) {
        await authStore.login(response.data)
        return response.data
      } else {
        throw new Error(response.data.message || 'Registration failed')
      }
    } catch (err) {
      const errorInfo = ErrorHandler.handleApiError(err)
      error.value = errorInfo.message
      throw err
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    loading.value = true
    
    try {
      await authStore.logout()
      router.push('/login')
    } catch (err) {
      console.error('Logout error:', err)
      // Force logout even if API call fails
      authStore.forceLogout()
      router.push('/login')
    } finally {
      loading.value = false
    }
  }

  const checkAuth = async () => {
    try {
      await authStore.initializeAuth()
      return authStore.isAuthenticated
    } catch (err) {
      console.error('Auth check failed:', err)
      return false
    }
  }

  const redirectBasedOnRole = (userRole) => {
    switch (userRole) {
      case 'teacher':
        router.push('/teacher')
        break
      case 'student':
        router.push('/student')
        break
      case 'super_admin':
      case 'admin':
        window.location.href = 'http://localhost:8000/admin/dashboard'
        break
      default:
        router.push('/student')
    }
  }

  return {
    user,
    isAuthenticated,
    token,
    loading,
    error,
    login,
    register,
    logout,
    checkAuth,
    redirectBasedOnRole
  }
}