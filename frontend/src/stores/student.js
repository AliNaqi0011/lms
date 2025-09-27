import { defineStore } from 'pinia'
import axios from 'axios'

export const useStudentStore = defineStore('student', {
  state: () => ({
    dashboard: {
      stats: {
        total_courses: 0,
        completed_courses: 0,
        in_progress: 0,
        pending_assignments: 0,
        upcoming_exams: 0,
        study_hours: 0
      },
      recentActivity: [],
      upcomingClasses: [],
      notifications: []
    },
    courses: [],
    assignments: [],
    exams: [],
    payments: [],
    messages: [],
    loading: {
      dashboard: false,
      courses: false,
      assignments: false,
      exams: false,
      payments: false
    },
    errors: {}
  }),

  actions: {
    async fetchDashboardData() {
      this.loading.dashboard = true
      try {
        const [statsRes, activityRes, classesRes, notificationsRes] = await Promise.all([
          axios.get('/api/student/dashboard/stats'),
          axios.get('/api/student/recent-activity'),
          axios.get('/api/student/upcoming-classes'),
          axios.get('/api/student/notifications')
        ])

        this.dashboard.stats = statsRes.data.data
        this.dashboard.recentActivity = activityRes.data.data
        this.dashboard.upcomingClasses = classesRes.data.data
        this.dashboard.notifications = notificationsRes.data.data
      } catch (error) {
        this.errors.dashboard = error.response?.data?.message || 'Failed to load dashboard'
      } finally {
        this.loading.dashboard = false
      }
    },

    async fetchCourses() {
      this.loading.courses = true
      try {
        const response = await axios.get('/api/student/courses')
        this.courses = response.data.data
      } catch (error) {
        this.errors.courses = error.response?.data?.message || 'Failed to load courses'
      } finally {
        this.loading.courses = false
      }
    },

    async fetchAssignments() {
      this.loading.assignments = true
      try {
        const response = await axios.get('/api/student/assignments')
        this.assignments = response.data.data
      } catch (error) {
        this.errors.assignments = error.response?.data?.message || 'Failed to load assignments'
      } finally {
        this.loading.assignments = false
      }
    },

    async submitAssignment(assignmentId, formData) {
      try {
        const response = await axios.post(`/api/student/assignments/${assignmentId}/submit`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        await this.fetchAssignments()
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Failed to submit assignment'
      }
    },

    async fetchExams() {
      this.loading.exams = true
      try {
        const response = await axios.get('/api/student/exams')
        this.exams = response.data.data
      } catch (error) {
        this.errors.exams = error.response?.data?.message || 'Failed to load exams'
      } finally {
        this.loading.exams = false
      }
    },

    async fetchPayments() {
      this.loading.payments = true
      try {
        const response = await axios.get('/api/student/payments')
        this.payments = response.data.data
      } catch (error) {
        this.errors.payments = error.response?.data?.message || 'Failed to load payments'
      } finally {
        this.loading.payments = false
      }
    },

    async makePayment(paymentData) {
      try {
        const response = await axios.post('/api/student/payments', paymentData)
        await this.fetchPayments()
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Payment failed'
      }
    }
  }
})