<template>
  <div class="min-h-screen bg-gradient-to-br from-emerald-50 to-teal-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900">Course Enrollment</h1>
            <p class="text-gray-600 mt-1">Complete your enrollment in this Islamic course</p>
          </div>
          <router-link to="/courses" class="text-emerald-600 hover:text-emerald-700 font-medium">
            ← Back to Courses
          </router-link>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-20">
      <div class="text-center">
        <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-emerald-600 mx-auto mb-4"></div>
        <p class="text-gray-600">Loading course details...</p>
      </div>
    </div>

    <!-- Course Not Found -->
    <div v-else-if="!selectedCourse" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
      <div class="bg-white rounded-2xl shadow-lg p-12">
        <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-6"></i>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Course Not Found</h2>
        <p class="text-gray-600 mb-8">The course you're looking for doesn't exist or has been removed.</p>
        <router-link to="/courses" class="bg-emerald-600 text-white px-8 py-3 rounded-xl hover:bg-emerald-700 transition-colors">
          Browse All Courses
        </router-link>
      </div>
    </div>

    <!-- Course Details & Enrollment -->
    <div v-else class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Course Details Card -->
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
        <!-- Course Header -->
        <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 p-8 text-white">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center mb-4">
                <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm font-medium mr-4">
                  {{ selectedCourse.level }}
                </span>
                <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm font-medium">
                  <i class="fas fa-clock mr-1"></i>{{ selectedCourse.duration_hours }} hours
                </span>
              </div>
              <h1 class="text-3xl font-bold mb-4">{{ selectedCourse.title }}</h1>
              <p class="text-emerald-100 text-lg mb-6">{{ selectedCourse.description }}</p>
              
              <div class="flex items-center">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                  <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div>
                  <p class="font-semibold">{{ selectedCourse.instructor }}</p>
                  <p class="text-emerald-100 text-sm">Course Instructor</p>
                </div>
              </div>
            </div>
            
            <div class="text-right">
              <div class="bg-white bg-opacity-20 rounded-2xl p-6">
                <p class="text-emerald-100 text-sm mb-2">Course Fee</p>
                <p class="text-4xl font-bold">${{ selectedCourse.price }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Course Features -->
        <div class="p-8">
          <h3 class="text-xl font-bold text-gray-900 mb-6">What You'll Learn</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="flex items-start">
              <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <i class="fas fa-check text-emerald-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Expert Instruction</h4>
                <p class="text-gray-600 text-sm">Learn from qualified Islamic scholars</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <i class="fas fa-book text-emerald-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Comprehensive Materials</h4>
                <p class="text-gray-600 text-sm">Access to course materials and resources</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <i class="fas fa-users text-emerald-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Personal Guidance</h4>
                <p class="text-gray-600 text-sm">One-on-one support from your assigned teacher</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <i class="fas fa-certificate text-emerald-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Certificate</h4>
                <p class="text-gray-600 text-sm">Receive certificate upon completion</p>
              </div>
            </div>
          </div>

          <!-- Enrollment Button -->
          <div class="text-center">
            <button
              @click="redirectToRegistration"
              class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-4 px-12 rounded-2xl transition-all duration-200 transform hover:scale-105 shadow-lg text-lg"
            >
              <i class="fas fa-user-plus mr-3"></i>Enroll in This Course
            </button>
            
            <p class="text-gray-500 text-sm mt-4">
              <i class="fas fa-shield-alt mr-1"></i>Secure enrollment with 30-day money-back guarantee
            </p>
          </div>
        </div>
      </div>

      <!-- Additional Info -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-lg p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4">
            <i class="fas fa-info-circle text-emerald-600 mr-2"></i>Course Information
          </h3>
          <div class="space-y-3">
            <div class="flex justify-between">
              <span class="text-gray-600">Duration:</span>
              <span class="font-semibold">{{ selectedCourse.duration_hours }} hours</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Level:</span>
              <span class="font-semibold">{{ selectedCourse.level }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Language:</span>
              <span class="font-semibold">English</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Access:</span>
              <span class="font-semibold">Lifetime</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4">
            <i class="fas fa-graduation-cap text-emerald-600 mr-2"></i>After Enrollment
          </h3>
          <div class="space-y-3 text-sm">
            <div class="flex items-start">
              <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
              <span class="text-gray-600">Admin will verify your payment</span>
            </div>
            <div class="flex items-start">
              <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
              <span class="text-gray-600">Qualified teacher will be assigned</span>
            </div>
            <div class="flex items-start">
              <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
              <span class="text-gray-600">Login credentials sent via email</span>
            </div>
            <div class="flex items-start">
              <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
              <span class="text-gray-600">Access to course materials</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Enrollment Modal -->
    <EnrollmentModal
      v-if="showEnrollmentModal && selectedCourse"
      :course="selectedCourse"
      @close="showEnrollmentModal = false"
      @enrolled="handleEnrollmentSuccess"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import EnrollmentModal from '../components/EnrollmentModal.vue'

const route = useRoute()
const router = useRouter()
const selectedCourse = ref(null)
const loading = ref(true)
const showEnrollmentModal = ref(false)

const fetchCourseDetails = async () => {
  try {
    const courseId = route.params.courseId
    
    if (!courseId) {
      // If no course ID, redirect to courses page
      router.push('/courses')
      return
    }

    const response = await fetch('/api/public/courses')
    const data = await response.json()
    
    if (data.success) {
      const course = data.data.find(c => c.id == courseId)
      
      if (course) {
        selectedCourse.value = {
          id: course.id,
          title: course.title,
          description: course.description || 'Learn and master this Islamic subject with expert guidance.',
          instructor: course.instructor?.name || 'Islamic Scholar',
          price: parseFloat(course.price),
          duration_hours: course.duration_hours || 30,
          category: 'Islamic Studies',
          level: course.level || 'Beginner'
        }
      }
    }
  } catch (error) {
    console.error('Error fetching course details:', error)
  } finally {
    loading.value = false
  }
}

const redirectToRegistration = async () => {
  // Check if user is already logged in
  const token = localStorage.getItem('auth_token')
  
  if (token) {
    try {
      // Verify token is still valid
      const response = await fetch('/api/me', {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json'
        }
      })
      
      if (response.ok) {
        // User is logged in, go directly to payment
        showEnrollmentModal.value = true
        return
      }
    } catch (error) {
      console.log('Token validation failed:', error)
    }
  }
  
  // User not logged in, store course info and redirect to registration
  localStorage.setItem('enrollCourseId', selectedCourse.value.id)
  localStorage.setItem('enrollCourseName', selectedCourse.value.title)
  localStorage.setItem('enrollCoursePrice', selectedCourse.value.price)
  
  // Redirect to registration page
  router.push('/register')
}

const handleEnrollmentSuccess = () => {
  showEnrollmentModal.value = false
  // Show success notification and redirect
  alert('🎉 Enrollment successful! Check your email for login details and course access.')
  router.push('/courses')
}

onMounted(() => {
  fetchCourseDetails()
})
</script>