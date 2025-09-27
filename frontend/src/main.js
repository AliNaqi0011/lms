import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import { useAuthStore } from './stores/auth'
import axios from 'axios'
import sessionManager from './utils/sessionManager.js'
import './style.css'

// Configure axios
axios.defaults.baseURL = '/'
axios.defaults.headers.common['Accept'] = 'application/json'
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'

// Add request interceptor for session management
axios.interceptors.response.use(
  response => {
    // Update activity on successful API calls
    if (sessionManager && sessionManager.updateActivity) {
      sessionManager.updateActivity()
    }
    return response
  },
  error => {
    // Handle session expiry
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)
app.config.globalProperties.$http = axios

// Initialize auth state
const authStore = useAuthStore()
authStore.initializeAuth()

console.log('Mounting Vue app...');
try {
  app.mount('#app');
  console.log('Vue app mounted successfully');
} catch (error) {
  console.error('Vue app mounting failed:', error);
  document.getElementById('app').innerHTML = '<div style="padding: 20px; color: red;">Vue app failed to load: ' + error.message + '</div>';
}