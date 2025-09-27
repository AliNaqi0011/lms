import { defineStore } from 'pinia'
import axios from 'axios'

export const useTeacherStore = defineStore('teacher', {
  state: () => ({
    dashboard: {
      stats: {
        active_courses: 0,
        total_students: 0,
        pending_grading: 0,
        upcoming_classes: 0,
        total_earnings: 0
      },
      recentActivity: [],
      upcomingClasses: [],
      notifications: []
    },
    courses: [],
    students: [],
    assignments: [],
    earnings: [],
    loading: {
      dashboard: false,
      courses: false,
      students: false,
      assignments: false
    },
    errors: {}
  }),

  actions: {
    async fetchDashboardData() {
      this.loading.dashboard = true
      try {
        const [statsRes, activityRes, classesRes, notificationsRes] = await Promise.all([
          axios.get('/api/teacher/dashboard/stats'),
          axios.get('/api/teacher/recent-activity'),
          axios.get('/api/teacher/upcoming-classes'),
          axios.get('/api/teacher/notifications')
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
        const response = await axios.get('/api/teacher/courses')
        this.courses = response.data.data
      } catch (error) {
        this.errors.courses = error.response?.data?.message || 'Failed to load courses'
      } finally {
        this.loading.courses = false
      }
    },

    async createCourse(courseData) {
      try {
        const response = await axios.post('/api/teacher/courses', courseData)
        await this.fetchCourses()
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Failed to create course'
      }
    },

    async updateCourse(courseId, courseData) {
      try {
        const response = await axios.put(`/api/teacher/courses/${courseId}`, courseData)
        await this.fetchCourses()
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Failed to update course'
      }
    },

    async fetchStudents() {
      this.loading.students = true
      try {
        const response = await axios.get('/api/teacher/students')
        this.students = response.data.data
      } catch (error) {
        this.errors.students = error.response?.data?.message || 'Failed to load students'
      } finally {
        this.loading.students = false
      }
    },

    async gradeAssignment(assignmentId, studentId, gradeData) {
      try {
        const response = await axios.post(`/api/teacher/assignments/${assignmentId}/grade`, {
          student_id: studentId,
          ...gradeData
        })
        await this.fetchAssignments()
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Failed to grade assignment'
      }
    },

    async markAttendance(classId, attendanceData) {
      try {
        const response = await axios.post(`/api/teacher/classes/${classId}/attendance`, attendanceData)
        return response.data
      } catch (error) {
        throw error.response?.data?.message || 'Failed to mark attendance'
      }
    }
  }
})