<template>
  <TeacherLayout>
    <div class="space-y-6">
      <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">My Students</h2>
        <p class="text-emerald-100">Manage your assigned students</p>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Assigned Students</h3>
          <p class="text-gray-600 text-sm mt-1">Students enrolled in your courses</p>
        </div>
        
        <div v-if="loading" class="p-6 text-center">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600 mx-auto"></div>
          <p class="text-gray-600 mt-2">Loading students...</p>
        </div>
        
        <div v-else-if="students.length === 0" class="p-6 text-center">
          <i class="fas fa-user-graduate text-gray-400 text-4xl mb-4"></i>
          <h4 class="text-lg font-medium text-gray-900 mb-2">No Students Assigned</h4>
          <p class="text-gray-600">Students will appear here once admin assigns them to you</p>
        </div>
        
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrolled Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="student in students" :key="student.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                      <i class="fas fa-user text-emerald-600"></i>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ student.student_name }}</div>
                      <div class="text-sm text-gray-500">{{ student.student_email }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ student.course_name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.enrolled_date }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                    {{ student.payment_status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import axios from 'axios'

export default {
  name: 'TeacherStudents',
  components: { TeacherLayout },
  data() {
    return {
      loading: true,
      students: []
    }
  },
  mounted() {
    this.loadStudents()
  },
  methods: {
    async loadStudents() {
      try {
        this.loading = true
        const response = await axios.get('/api/teacher/assigned-students')
        this.students = Array.isArray(response.data.data) ? response.data.data : []
      } catch (error) {
        console.error('Error loading students:', error)
        this.students = []
      } finally {
        this.loading = false
      }
    }
  }
}
</script>