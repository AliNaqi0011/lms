<template>
  <div class="min-h-screen bg-gradient-to-br from-emerald-50 to-teal-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
      <!-- Header -->
      <div class="bg-gradient-to-r from-emerald-600 to-teal-600 p-6 text-white text-center">
        <h2 class="text-2xl font-bold">Create Account</h2>
        <p class="text-emerald-100 mt-1">Join Islamic LMS and start learning</p>
      </div>

      <!-- Course Info (if enrolling) -->
      <div v-if="enrollingCourse" class="bg-blue-50 border-b p-4">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
            <i class="fas fa-graduation-cap text-blue-600"></i>
          </div>
          <div>
            <p class="font-semibold text-gray-900">{{ enrollingCourse.name }}</p>
            <p class="text-sm text-gray-600">${{ enrollingCourse.price }} - After registration, you'll be redirected to complete enrollment</p>
          </div>
        </div>
      </div>

      <!-- Registration Form -->
      <div class="p-6">
        <form @submit.prevent="register" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              <i class="fas fa-user mr-1 text-emerald-600"></i>Full Name
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
              placeholder="Enter your full name"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              <i class="fas fa-envelope mr-1 text-emerald-600"></i>Email Address
            </label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
              placeholder="Enter your email"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              <i class="fas fa-phone mr-1 text-emerald-600"></i>Phone Number
            </label>
            <input
              v-model="form.phone"
              type="tel"
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
              placeholder="Enter your phone number"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              <i class="fas fa-lock mr-1 text-emerald-600"></i>Password
            </label>
            <input
              v-model="form.password"
              type="password"
              required
              minlength="8"
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
              placeholder="Create a password (min 8 characters)"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              <i class="fas fa-lock mr-1 text-emerald-600"></i>Confirm Password
            </label>
            <input
              v-model="form.password_confirmation"
              type="password"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
              placeholder="Confirm your password"
            />
          </div>

          <div class="flex items-start">
            <input
              v-model="form.agree_terms"
              type="checkbox"
              required
              class="mt-1 mr-3"
            />
            <label class="text-sm text-gray-600">
              I agree to the <a href="#" class="text-emerald-600 hover:underline">Terms of Service</a> 
              and <a href="#" class="text-emerald-600 hover:underline">Privacy Policy</a>
            </label>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 text-white py-3 rounded-xl hover:from-emerald-700 hover:to-teal-700 transition-all transform hover:scale-105 shadow-lg disabled:opacity-50"
          >
            <span v-if="loading">
              <i class="fas fa-spinner fa-spin mr-2"></i>Creating Account...
            </span>
            <span v-else>
              <i class="fas fa-user-plus mr-2"></i>Create Account
            </span>
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-gray-600">Already have an account?</p>
          <router-link to="/login" class="text-emerald-600 hover:text-emerald-700 font-medium">
            Sign in here
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const loading = ref(false)
const enrollingCourse = ref(null)

const form = ref({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
  agree_terms: false
})

const register = async () => {
  if (form.value.password !== form.value.password_confirmation) {
    alert('Passwords do not match!')
    return
  }

  loading.value = true

  try {
    const response = await fetch('http://localhost:8000/api/register', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        name: form.value.name,
        email: form.value.email,
        phone: form.value.phone,
        password: form.value.password,
        password_confirmation: form.value.password_confirmation
      })
    })

    const data = await response.json()
    console.log('Registration response:', data)

    if (response.ok && data.success) {
      // Store auth token
      localStorage.setItem('auth_token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))

      alert('🎉 Account created successfully!')

      // Check if user was enrolling in a course
      const courseId = localStorage.getItem('enrollCourseId')
      if (courseId) {
        // Clear enrollment data from localStorage
        localStorage.removeItem('enrollCourseId')
        localStorage.removeItem('enrollCourseName')
        localStorage.removeItem('enrollCoursePrice')
        
        // Redirect to enrollment page with payment
        router.push(`/enroll-courses/${courseId}`)
      } else {
        // Redirect to student dashboard
        router.push('/student')
      }
    } else {
      console.error('Registration failed:', data)
      const errorMsg = data.message || data.errors || 'Unknown error'
      alert('Registration failed: ' + JSON.stringify(errorMsg))
    }
  } catch (error) {
    console.error('Registration error:', error)
    alert('Registration failed. Please try again.')
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  // Check if user is enrolling in a course
  const courseId = localStorage.getItem('enrollCourseId')
  const courseName = localStorage.getItem('enrollCourseName')
  const coursePrice = localStorage.getItem('enrollCoursePrice')

  if (courseId && courseName && coursePrice) {
    enrollingCourse.value = {
      id: courseId,
      name: courseName,
      price: coursePrice
    }
  }
})
</script>