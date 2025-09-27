import { defineStore } from 'pinia'
import axios from 'axios'

axios.defaults.baseURL = '/'
axios.defaults.withCredentials = true

// Add token to requests if available
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  config.headers['X-Requested-With'] = 'XMLHttpRequest'
  return config
})

// Handle token expiration and errors
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Clear all auth data
      localStorage.removeItem('auth_token')
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      
      // Only redirect if not already on login page
      if (!window.location.pathname.includes('/login')) {
        window.location.href = '/login'
      }
    }
    return Promise.reject(error)
  }
)

export const useAuthStore = defineStore('auth', {
  state: () => {
    // Initialize from Laravel if available
    let user = null
    let isAuthenticated = false
    
    if (window.Laravel && window.Laravel.user && window.Laravel.isAuthenticated) {
      user = window.Laravel.user
      isAuthenticated = true
    } else {
      user = JSON.parse(localStorage.getItem('user') || 'null')
      isAuthenticated = !!localStorage.getItem('auth_token')
    }
    
    return {
      user,
      token: localStorage.getItem('auth_token') || null,
      isAuthenticated
    }
  },

  actions: {
    async login(authData) {
      try {
        this.token = authData.token
        this.user = authData.user
        this.isAuthenticated = true
        
        // Store in localStorage with consistent keys
        localStorage.setItem('auth_token', this.token)
        localStorage.setItem('user', JSON.stringify(this.user))
        
        return authData
      } catch (error) {
        this.clearAuth()
        throw error
      }
    },

    async initializeAuth() {
      // Check if user data is available from Laravel
      if (window.Laravel && window.Laravel.user && window.Laravel.isAuthenticated) {
        this.user = window.Laravel.user
        this.isAuthenticated = true
        localStorage.setItem('user', JSON.stringify(this.user))
        console.log('Auth initialized from Laravel:', this.user)
        return
      }
      
      const token = localStorage.getItem('auth_token')
      if (token && !this.user) {
        try {
          const response = await axios.get('/api/me')
          if (response.data.success) {
            this.user = response.data.user
            this.token = token
            this.isAuthenticated = true
            localStorage.setItem('user', JSON.stringify(this.user))
            console.log('Auth initialized from API:', this.user)
          } else {
            this.clearAuth()
          }
        } catch (error) {
          console.error('Auth initialization failed:', error)
          this.clearAuth()
        }
      }
    },

    async logout() {
      try {
        if (this.token) {
          await axios.post('/api/logout')
        }
      } catch (error) {
        console.error('Logout API error:', error)
      } finally {
        this.clearAuth()
      }
    },

    clearAuth() {
      this.user = null
      this.token = null
      this.isAuthenticated = false
      localStorage.removeItem('auth_token')
      localStorage.removeItem('token')
      localStorage.removeItem('user')
    },

    forceLogout() {
      this.clearAuth()
    }
  }
})