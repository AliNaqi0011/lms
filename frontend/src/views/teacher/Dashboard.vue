<template>
  <TeacherLayout>
    <div class="space-y-6">
      <!-- Loading State -->
      <div v-if="teacherStore.loading.dashboard" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
      </div>

      <!-- Error State -->
      <div v-else-if="teacherStore.errors.dashboard" class="bg-red-50 border border-red-200 rounded-lg p-4">
        <p class="text-red-800">{{ teacherStore.errors.dashboard }}</p>
        <button @click="loadDashboard" class="mt-2 text-red-600 hover:text-red-800">Try Again</button>
      </div>

      <!-- Dashboard Content -->
      <div v-else>
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-lg p-6 text-white">
          <h2 class="text-2xl font-bold mb-2">Assalamu Alaikum, {{ user?.name }}!</h2>
          <p class="text-emerald-100">Guide your students in their Islamic learning journey</p>
          <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div class="text-center">
              <div class="text-2xl font-bold">{{ dashboard.stats.active_courses }}</div>
              <div class="text-emerald-200">Active Courses</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">{{ dashboard.stats.total_students }}</div>
              <div class="text-emerald-200">Students</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">{{ dashboard.stats.pending_grading }}</div>
              <div class="text-emerald-200">Pending Grading</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">${{ dashboard.stats.total_earnings }}</div>
              <div class="text-emerald-200">Total Earnings</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <QuickActionCard 
            title="Create Course" 
            icon="plus-circle" 
            color="green" 
            @click="showCreateCourseModal = true" 
          />
          <QuickActionCard 
            title="Grade Assignments" 
            icon="clipboard-check" 
            color="orange" 
            :badge="dashboard.stats.pending_grading" 
            @click="$router.push('/teacher/grading')" 
          />
          <QuickActionCard 
            title="Take Attendance" 
            icon="user-check" 
            color="blue" 
            @click="$router.push('/teacher/attendance')" 
          />
          <QuickActionCard 
            title="View Earnings" 
            icon="dollar-sign" 
            color="purple" 
            @click="$router.push('/teacher/earnings')" 
          />
        </div>

        <!-- Today's Classes -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h3 class="text-lg font-semibold text-gray-900">Today's Classes</h3>
              <button @click="$router.push('/teacher/live-classes')" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                View All
              </button>
            </div>
          </div>
          <div class="p-6">
            <div v-if="dashboard.upcomingClasses.length === 0" class="text-center py-8">
              <i class="fas fa-calendar-day text-gray-400 text-3xl mb-3"></i>
              <p class="text-gray-500">No classes scheduled for today</p>
            </div>
            <div v-else class="space-y-3">
              <TeacherClassCard 
                v-for="cls in dashboard.upcomingClasses" 
                :key="cls.id" 
                :class-data="cls" 
                @start="startClass" 
                @take-attendance="takeAttendance" 
              />
            </div>
          </div>
        </div>

        <!-- Recent Activity & Notifications -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Recent Activity -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
            </div>
            <div class="p-6">
              <div v-if="dashboard.recentActivity.length === 0" class="text-center py-8">
                <i class="fas fa-clock text-gray-400 text-3xl mb-3"></i>
                <p class="text-gray-500">No recent activity</p>
              </div>
              <div v-else class="space-y-4">
                <ActivityItem 
                  v-for="activity in dashboard.recentActivity.slice(0, 5)" 
                  :key="activity.id" 
                  :activity="activity" 
                />
              </div>
            </div>
          </div>

          <!-- Notifications -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
              <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                <button @click="markAllAsRead" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                  Mark All Read
                </button>
              </div>
            </div>
            <div class="p-6">
              <div v-if="dashboard.notifications.length === 0" class="text-center py-8">
                <i class="fas fa-bell text-gray-400 text-3xl mb-3"></i>
                <p class="text-gray-500">No new notifications</p>
              </div>
              <div v-else class="space-y-3">
                <NotificationItem 
                  v-for="notification in dashboard.notifications.slice(0, 5)" 
                  :key="notification.id" 
                  :notification="notification" 
                  @mark-read="markAsRead" 
                />
              </div>
            </div>
          </div>
        </div>

        <!-- My Courses -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h3 class="text-lg font-semibold text-gray-900">My Courses</h3>
              <button @click="showCreateCourseModal = true" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-sm">
                Create Course
              </button>
            </div>
          </div>
          <div class="p-6">
            <div v-if="courses.length === 0" class="text-center py-8">
              <i class="fas fa-book text-gray-400 text-3xl mb-3"></i>
              <p class="text-gray-500">No courses created yet</p>
            </div>
            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <TeacherCourseCard 
                v-for="course in courses.slice(0, 6)" 
                :key="course.id" 
                :course="course" 
                @edit="editCourse" 
                @view-students="viewCourseStudents" 
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Course Modal -->
    <CreateCourseModal 
      v-if="showCreateCourseModal" 
      @close="showCreateCourseModal = false" 
      @created="onCourseCreated" 
    />
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import QuickActionCard from '../../components/QuickActionCard.vue'
import TeacherClassCard from '../../components/TeacherClassCard.vue'
import TeacherCourseCard from '../../components/TeacherCourseCard.vue'
import ActivityItem from '../../components/ActivityItem.vue'
import NotificationItem from '../../components/NotificationItem.vue'
import CreateCourseModal from '../../components/CreateCourseModal.vue'
import { useAuthStore } from '../../stores/auth'
import { useTeacherStore } from '../../stores/teacher'
import { formatDate, formatTime } from '../../utils/dateHelpers'
import axios from 'axios'

export default {
  name: 'TeacherDashboard',
  components: {
    TeacherLayout,
    QuickActionCard,
    TeacherClassCard,
    TeacherCourseCard,
    ActivityItem,
    NotificationItem,
    CreateCourseModal
  },
  setup() {
    const authStore = useAuthStore()
    const teacherStore = useTeacherStore()
    return { authStore, teacherStore }
  },
  data() {
    return {
      showCreateCourseModal: false
    }
  },
  computed: {
    user() {
      return this.authStore.user
    },
    dashboard() {
      return this.teacherStore.dashboard
    },
    courses() {
      return this.teacherStore.courses
    }
  },
  async mounted() {
    await this.loadDashboard()
    this.setupRealTimeUpdates()
  },
  methods: {
    formatDate,
    formatTime,
    
    async loadDashboard() {
      await Promise.all([
        this.teacherStore.fetchDashboardData(),
        this.teacherStore.fetchCourses()
      ])
    },
    
    setupRealTimeUpdates() {
      setInterval(() => {
        this.teacherStore.fetchDashboardData()
      }, 5 * 60 * 1000)
    },
    
    startClass(classData) {
      if (classData.meeting_url) {
        window.open(classData.meeting_url, '_blank')
      }
    },
    
    takeAttendance(classData) {
      this.$router.push(`/teacher/attendance/${classData.id}`)
    },
    
    editCourse(course) {
      this.$router.push(`/teacher/courses/${course.id}/edit`)
    },
    
    viewCourseStudents(course) {
      this.$router.push(`/teacher/courses/${course.id}/students`)
    },
    
    async onCourseCreated() {
      this.showCreateCourseModal = false
      await this.teacherStore.fetchCourses()
    },
    
    async markAsRead(notificationId) {
      try {
        await axios.post(`/api/teacher/notifications/${notificationId}/read`)
        await this.teacherStore.fetchDashboardData()
      } catch (error) {
        console.error('Failed to mark notification as read:', error)
      }
    },
    
    async markAllAsRead() {
      try {
        await axios.post('/api/teacher/notifications/mark-all-read')
        await this.teacherStore.fetchDashboardData()
      } catch (error) {
        console.error('Failed to mark all notifications as read:', error)
      }
    }
  }
}
</script>