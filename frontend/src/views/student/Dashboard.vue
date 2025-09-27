<template>
  <StudentLayout>
    <div class="space-y-6">
      <!-- Loading State -->
      <div v-if="studentStore.loading.dashboard" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
      </div>

      <!-- Error State -->
      <div v-else-if="studentStore.errors.dashboard" class="bg-red-50 border border-red-200 rounded-lg p-4">
        <p class="text-red-800">{{ studentStore.errors.dashboard }}</p>
        <button @click="loadDashboard" class="mt-2 text-red-600 hover:text-red-800">Try Again</button>
      </div>

      <!-- Dashboard Content -->
      <div v-else>
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-lg p-6 text-white">
          <h2 class="text-2xl font-bold mb-2">Assalamu Alaikum, {{ user?.name }}!</h2>
          <p class="text-emerald-100">Continue your Islamic learning journey</p>
          <div class="mt-4 text-sm text-emerald-100">
            Last login: {{ formatDate(user?.last_login_at) }}
          </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
          <StatCard 
            title="Total Courses" 
            :value="dashboard.stats.total_courses" 
            icon="book" 
            color="blue" 
          />
          <StatCard 
            title="Completed" 
            :value="dashboard.stats.completed_courses" 
            icon="check-circle" 
            color="green" 
          />
          <StatCard 
            title="In Progress" 
            :value="dashboard.stats.in_progress" 
            icon="clock" 
            color="yellow" 
          />
          <StatCard 
            title="Pending Tasks" 
            :value="dashboard.stats.pending_assignments" 
            icon="clipboard-list" 
            color="orange" 
          />
          <StatCard 
            title="Upcoming Exams" 
            :value="dashboard.stats.upcoming_exams" 
            icon="academic-cap" 
            color="purple" 
          />
        </div>

        <!-- Upcoming Classes -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h3 class="text-lg font-semibold text-gray-900">Today's Classes</h3>
              <router-link to="/student/live-classes" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                View All
              </router-link>
            </div>
          </div>
          <div class="p-6">
            <div v-if="dashboard.upcomingClasses.length === 0" class="text-center py-8">
              <i class="fas fa-calendar-day text-gray-400 text-3xl mb-3"></i>
              <p class="text-gray-500">No classes scheduled for today</p>
            </div>
            <div v-else class="space-y-3">
              <ClassCard 
                v-for="cls in dashboard.upcomingClasses" 
                :key="cls.id" 
                :class-data="cls" 
                @join="joinClass" 
              />
            </div>
          </div>
        </div>

        <!-- Current Courses -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h3 class="text-lg font-semibold text-gray-900">My Courses</h3>
              <router-link to="/student/courses" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                View All
              </router-link>
            </div>
          </div>
          <div class="p-6">
            <div v-if="courses.length === 0" class="text-center py-8">
              <i class="fas fa-book text-gray-400 text-3xl mb-3"></i>
              <p class="text-gray-500">No courses enrolled yet</p>
            </div>
            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <CourseCard 
                v-for="course in courses.slice(0, 6)" 
                :key="course.id" 
                :course="course" 
                @continue="continueCourse" 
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

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
          </div>
          <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <QuickActionCard 
                title="Join Live Class" 
                icon="video" 
                color="red" 
                :badge="nextClassTime" 
                @click="$router.push('/student/live-classes')" 
              />
              <QuickActionCard 
                title="Assignments" 
                icon="clipboard-list" 
                color="green" 
                :badge="dashboard.stats.pending_assignments" 
                @click="$router.push('/student/assignments')" 
              />
              <QuickActionCard 
                title="Exams" 
                icon="academic-cap" 
                color="purple" 
                :badge="dashboard.stats.upcoming_exams" 
                @click="$router.push('/student/exams')" 
              />
              <QuickActionCard 
                title="Payments" 
                icon="credit-card" 
                color="blue" 
                @click="$router.push('/student/payments')" 
              />
            </div>
          </div>
        </div>

        <!-- Prayer Times -->
        <PrayerTimes />
      </div>
    </div>
  </StudentLayout>
</template>

<script>
import StudentLayout from '../../components/StudentLayout.vue'
import StatCard from '../../components/StatCard.vue'
import ClassCard from '../../components/ClassCard.vue'
import CourseCard from '../../components/CourseCard.vue'
import ActivityItem from '../../components/ActivityItem.vue'
import NotificationItem from '../../components/NotificationItem.vue'
import QuickActionCard from '../../components/QuickActionCard.vue'
import PrayerTimes from '../../components/PrayerTimes.vue'
import { useAuthStore } from '../../stores/auth'
import { useStudentStore } from '../../stores/student'
import { formatDate, formatTime } from '../../utils/dateHelpers'

export default {
  name: 'StudentDashboard',
  components: {
    StudentLayout,
    StatCard,
    ClassCard,
    CourseCard,
    ActivityItem,
    NotificationItem,
    QuickActionCard,
    PrayerTimes
  },
  setup() {
    const authStore = useAuthStore()
    const studentStore = useStudentStore()
    return { authStore, studentStore }
  },
  computed: {
    user() {
      return this.authStore.user
    },
    dashboard() {
      return this.studentStore.dashboard
    },
    courses() {
      return this.studentStore.courses
    },
    nextClassTime() {
      const nextClass = this.dashboard.upcomingClasses[0]
      return nextClass ? formatTime(nextClass.start_time) : null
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
        this.studentStore.fetchDashboardData(),
        this.studentStore.fetchCourses()
      ])
    },
    
    setupRealTimeUpdates() {
      // Refresh dashboard every 5 minutes
      setInterval(() => {
        this.studentStore.fetchDashboardData()
      }, 5 * 60 * 1000)
    },
    
    joinClass(classData) {
      if (classData.meeting_url) {
        window.open(classData.meeting_url, '_blank')
      }
    },
    
    continueCourse(course) {
      this.$router.push(`/student/courses/${course.id}`)
    },
    
    async markAsRead(notificationId) {
      try {
        await axios.post(`/api/student/notifications/${notificationId}/read`)
        await this.studentStore.fetchDashboardData()
      } catch (error) {
        console.error('Failed to mark notification as read:', error)
      }
    },
    
    async markAllAsRead() {
      try {
        await axios.post('/api/student/notifications/mark-all-read')
        await this.studentStore.fetchDashboardData()
      } catch (error) {
        console.error('Failed to mark all notifications as read:', error)
      }
    }
  }
}
</script>