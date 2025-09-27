<template>
  <TeacherLayout>
    <div class="space-y-6">
      <!-- Welcome Section -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Live Classes Management</h2>
        <p class="text-blue-100">Schedule and manage your Islamic learning sessions</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-yellow-100 rounded-lg">
              <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Scheduled</p>
              <p class="text-2xl font-semibold text-gray-900">{{ scheduledCount }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <i class="fas fa-video text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Live Now</p>
              <p class="text-2xl font-semibold text-gray-900">{{ liveCount }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-gray-100 rounded-lg">
              <i class="fas fa-check-circle text-gray-600 text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Completed</p>
              <p class="text-2xl font-semibold text-gray-900">{{ completedCount }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Error Alert -->
      <ErrorAlert 
        v-if="error" 
        :show="!!error"
        :type="error.type"
        :title="error.title"
        :message="error.message"
        :show-retry="true"
        @dismiss="error = null"
        @retry="retryLastAction"
      />

      <!-- Classes Section -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 md:p-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-3 sm:space-y-0">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Your Live Classes</h3>
            <p class="text-gray-600 text-sm mt-1">Manage your scheduled Islamic learning sessions</p>
          </div>
          <button @click="showScheduleModal = true" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i> Schedule New Class
          </button>
        </div>

        <LoadingSpinner v-if="loading" text="Loading classes..." size="lg" />
        
        <div v-else-if="classes.length === 0" class="p-6 text-center">
          <i class="fas fa-video text-gray-400 text-4xl mb-4"></i>
          <h4 class="text-lg font-medium text-gray-900 mb-2">No Classes Scheduled</h4>
          <p class="text-gray-600 mb-4">Start by scheduling your first live Islamic learning session</p>
          <button @click="showScheduleModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            Schedule First Class
          </button>
        </div>
        
        <!-- Desktop Table -->
        <div v-else class="hidden md:block overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="cls in classes" :key="cls.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ cls.title }}</div>
                  <div v-if="cls.description" class="text-sm text-gray-500">{{ cls.description.substring(0, 50) }}...</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ cls.course?.title || 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(cls.scheduled_at) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ cls.duration }} min</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusBadge(cls.status)">{{ cls.status }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button v-if="cls.status === 'scheduled'" @click="startClass(cls)" class="text-green-600 hover:text-green-900">
                    Start Class
                  </button>
                  <button v-else @click="joinClass(cls)" class="text-blue-600 hover:text-blue-900">
                    Join Class
                  </button>
                  <button @click="deleteClass(cls.id)" class="text-red-600 hover:text-red-900 ml-2">
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Mobile Cards -->
        <div v-if="!loading && classes.length > 0" class="md:hidden space-y-4 p-4">
          <div v-for="cls in classes" :key="cls.id" class="bg-gray-50 rounded-lg p-4 space-y-3">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h4 class="font-medium text-gray-900">{{ cls.title }}</h4>
                <p class="text-sm text-gray-500">{{ cls.course?.title || 'N/A' }}</p>
              </div>
              <span :class="getStatusBadge(cls.status)">{{ cls.status }}</span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <span class="text-gray-500">Date:</span>
                <p class="font-medium">{{ formatDate(cls.scheduled_at) }}</p>
              </div>
              <div>
                <span class="text-gray-500">Duration:</span>
                <p class="font-medium">{{ cls.duration }} min</p>
              </div>
            </div>
            <div class="flex space-x-2 pt-2">
              <button 
                v-if="cls.status === 'scheduled'" 
                @click="startClass(cls)" 
                class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-green-700"
              >
                Start Class
              </button>
              <button 
                v-else 
                @click="joinClass(cls)" 
                class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700"
              >
                Join Class
              </button>
              <button 
                @click="deleteClass(cls.id)" 
                class="px-3 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
        
        <!-- Pagination -->
        <Pagination
          v-if="pagination.totalPages > 1"
          :current-page="pagination.currentPage"
          :total-pages="pagination.totalPages"
          :total="pagination.total"
          :per-page="pagination.perPage"
          @page-changed="onPageChange"
        />
      </div>
    </div>

    <!-- Schedule Modal -->
    <div v-if="showScheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 p-4" @click="showScheduleModal = false">
      <div class="relative top-4 md:top-20 mx-auto p-4 md:p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white" @click.stop>
        <div class="flex justify-between items-center pb-3 border-b">
          <h3 class="text-lg font-semibold text-gray-900">Schedule Live Class</h3>
          <button @click="showScheduleModal = false" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-times text-xl"></i>
          </button>
        </div>
        <form @submit.prevent="scheduleClass" class="pt-4">
          <div class="grid grid-cols-1 gap-4">
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Class Title</label>
              <input 
                v-model="newClass.title" 
                type="text" 
                required 
                :class="[
                  'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2',
                  validationErrors.title ? 'border-red-300 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500'
                ]"
              >
              <p v-if="validationErrors.title" class="mt-1 text-sm text-red-600">{{ validationErrors.title }}</p>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Student</label>
              <select 
                v-model="newClass.student_id" 
                @change="onStudentChange" 
                required 
                :class="[
                  'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2',
                  validationErrors.student_id ? 'border-red-300 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500'
                ]"
              >
                <option value="">Select Student</option>
                <option v-for="student in students" :key="student.id" :value="student.id">
                  {{ student.student_name || student.name }} - {{ student.course_name || 'Course' }}
                </option>
              </select>
              <p v-if="validationErrors.student_id" class="mt-1 text-sm text-red-600">{{ validationErrors.student_id }}</p>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
              <input v-model="selectedCourseName" readonly class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-600" placeholder="Course will be selected automatically">
              <input v-model="newClass.course_id" type="hidden">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
              <input 
                v-model="newClass.date" 
                type="date" 
                required 
                :class="[
                  'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2',
                  validationErrors.date ? 'border-red-300 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500'
                ]"
              >
              <p v-if="validationErrors.date" class="mt-1 text-sm text-red-600">{{ validationErrors.date }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Time</label>
              <input 
                v-model="newClass.time" 
                type="time" 
                required 
                :class="[
                  'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2',
                  validationErrors.time ? 'border-red-300 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500'
                ]"
              >
              <p v-if="validationErrors.time" class="mt-1 text-sm text-red-600">{{ validationErrors.time }}</p>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
              <input 
                v-model="newClass.duration" 
                type="number" 
                value="60" 
                required 
                :class="[
                  'w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2',
                  validationErrors.duration ? 'border-red-300 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500'
                ]"
              >
              <p v-if="validationErrors.duration" class="mt-1 text-sm text-red-600">{{ validationErrors.duration }}</p>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
              <textarea v-model="newClass.description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-6 border-t mt-6">
            <button type="button" @click="showScheduleModal = false" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">
              Cancel
            </button>
            <LoadingButton 
              :loading="submitting" 
              loading-text="Scheduling..." 
              variant="primary" 
              @click="scheduleClass"
            >
              Schedule Class
            </LoadingButton>
          </div>
        </form>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import LoadingSpinner from '../../components/LoadingSpinner.vue'
import LoadingButton from '../../components/LoadingButton.vue'
import ErrorAlert from '../../components/ErrorAlert.vue'
import Pagination from '../../components/Pagination.vue'
import ErrorHandler from '../../utils/errorHandler.js'
import Validator from '../../utils/validation.js'
import AuthGuard from '../../utils/auth.js'
import { apiCache } from '../../utils/performance.js'
import axios from 'axios'

export default {
  name: 'TeacherLiveClasses',
  components: { TeacherLayout, LoadingSpinner, LoadingButton, ErrorAlert, Pagination },
  data() {
    return {
      loading: true,
      submitting: false,
      error: null,
      validationErrors: {},
      pagination: {
        currentPage: 1,
        totalPages: 1,
        total: 0,
        perPage: 10
      },
      classes: [],
      courses: [],
      students: [],
      selectedCourseName: '',
      showScheduleModal: false,
      newClass: {
        title: '',
        student_id: '',
        course_id: '',
        date: '',
        time: '',
        duration: 60,
        description: ''
      }
    }
  },
  computed: {
    scheduledCount() {
      return Array.isArray(this.classes) ? this.classes.filter(cls => cls.status === 'scheduled').length : 0
    },
    liveCount() {
      return Array.isArray(this.classes) ? this.classes.filter(cls => cls.status === 'live').length : 0
    },
    completedCount() {
      return Array.isArray(this.classes) ? this.classes.filter(cls => cls.status === 'completed').length : 0
    }
  },
  mounted() {
    if (AuthGuard.checkTeacherAccess()) {
      this.loadClasses()
      this.loadStudents()
    }
  },
  methods: {
    async loadClasses() {
      try {
        this.loading = true
        this.error = null
        
        // Check cache first
        const cacheKey = 'teacher-live-classes'
        const cachedData = apiCache.get(cacheKey)
        
        if (cachedData) {
          this.classes = cachedData
          this.loading = false
          return
        }
        
        const response = await axios.get('/api/teacher/live-classes')
        const classes = Array.isArray(response.data) ? response.data : []
        
        // Cache the response
        apiCache.set(cacheKey, classes)
        this.classes = classes
      } catch (error) {
        this.error = ErrorHandler.handleApiError(error)
        this.classes = []
      } finally {
        this.loading = false
      }
    },
    async loadStudents() {
      try {
        const response = await axios.get('/api/teacher/assigned-students')
        const data = response.data
        this.students = Array.isArray(data.data) ? data.data : Array.isArray(data) ? data : []
      } catch (error) {
        console.error('Error loading students:', error)
        // Fallback mock data for testing
        this.students = [
          {
            id: 1,
            student_name: 'Ahmed Ali',
            name: 'Ahmed Ali',
            course_id: 1,
            course_name: 'Basic Quran'
          },
          {
            id: 2,
            student_name: 'Fatima Khan',
            name: 'Fatima Khan', 
            course_id: 2,
            course_name: 'Islamic Studies'
          }
        ]
      }
    },
    onStudentChange() {
      if (!this.students || !Array.isArray(this.students) || this.students.length === 0) {
        return
      }
      const selectedStudent = this.students.find(s => s.id == this.newClass.student_id)
      if (selectedStudent) {
        this.newClass.course_id = selectedStudent.course_id || selectedStudent.id
        this.selectedCourseName = selectedStudent.course_name || selectedStudent.name || 'Selected Course'
      } else {
        this.newClass.course_id = ''
        this.selectedCourseName = ''
      }
    },
    async scheduleClass() {
      if (!AuthGuard.checkTeacherAccess()) return
      
      // Validate form
      const validation = this.validateForm()
      if (!validation.isValid) {
        this.validationErrors = validation.errors
        return
      }
      
      try {
        this.submitting = true
        this.error = null
        this.validationErrors = {}
        await axios.post('/api/teacher/live-classes', this.newClass)
        this.showScheduleModal = false
        this.resetForm()
        // Clear cache and reload
        apiCache.clear()
        this.loadClasses()
        this.showSuccess('Class scheduled successfully!')
      } catch (error) {
        this.error = ErrorHandler.handleApiError(error)
      } finally {
        this.submitting = false
      }
    },
    async deleteClass(id) {
      if (!AuthGuard.checkTeacherAccess()) return
      
      if (confirm('Are you sure you want to delete this class?')) {
        try {
          await axios.delete(`/api/teacher/live-classes/${id}`)
          // Clear cache and reload
          apiCache.clear()
          this.loadClasses()
          alert('Class deleted successfully!')
        } catch (error) {
          alert('Error deleting class')
        }
      }
    },
    startClass(cls) {
      window.open(cls.start_url, '_blank')
    },
    joinClass(cls) {
      window.open(cls.join_url, '_blank')
    },
    getStatusBadge(status) {
      const badges = {
        'scheduled': 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800',
        'live': 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800',
        'completed': 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800'
      }
      return badges[status] || badges.scheduled
    },
    formatDate(date) {
      return new Date(date).toLocaleString()
    },
    validateForm() {
      const schema = {
        title: ['required', { type: 'minLength', min: 3 }],
        student_id: ['required'],
        date: ['required', 'futureDate'],
        time: ['required'],
        duration: ['required', { type: 'min', min: 15 }, { type: 'max', max: 480 }]
      }
      
      return Validator.validate(this.newClass, schema)
    },
    resetForm() {
      this.newClass = {
        title: '',
        student_id: '',
        course_id: '',
        date: '',
        time: '',
        duration: 60,
        description: ''
      }
      this.selectedCourseName = ''
      this.validationErrors = {}
    },
    retryLastAction() {
      this.error = null
      this.loadClasses()
      this.loadStudents()
    },
    onPageChange(page) {
      this.loadClasses(page)
    },
    showSuccess(message) {
      this.error = {
        type: 'success',
        title: 'Success',
        message
      }
      setTimeout(() => {
        this.error = null
      }, 3000)
    }
  }
}
</script>

