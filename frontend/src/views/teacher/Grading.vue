<template>
  <TeacherLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Assignment Grading</h2>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Pending Submissions</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="submission in submissions" :key="submission.id" class="p-6">
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ submission.assignment_title }}</h4>
                <p class="text-sm text-gray-600 mt-1">Course: {{ submission.course_title }}</p>
                <p class="text-sm text-gray-600">Student: {{ submission.student_name }}</p>
                <p class="text-sm text-gray-500 mt-2">Submitted: {{ submission.submitted_at }}</p>
              </div>
              <div class="flex space-x-2 ml-4">
                <button @click="openGradingModal(submission)" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                  Grade Assignment
                </button>
              </div>
            </div>
          </div>
        </div>

        <div v-if="submissions.length === 0" class="p-12 text-center">
          <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <p class="text-gray-500">No pending submissions</p>
        </div>
      </div>
    </div>

    <!-- Grading Modal -->
    <div v-if="showGradingModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Grade Assignment</h3>
        
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Marks (out of {{ selectedSubmission?.max_marks }})
            </label>
            <input
              v-model="gradingForm.marks"
              type="number"
              :max="selectedSubmission?.max_marks"
              min="0"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            />
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Feedback</label>
            <textarea
              v-model="gradingForm.feedback"
              rows="4"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              placeholder="Provide feedback to the student..."
            ></textarea>
          </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6">
          <button @click="closeGradingModal" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
            Cancel
          </button>
          <button @click="submitGrade" :disabled="grading" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
            {{ grading ? 'Grading...' : 'Submit Grade' }}
          </button>
        </div>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'
import axios from 'axios'

export default {
  name: 'TeacherGrading',
  components: { TeacherLayout },
  data() {
    return {
      submissions: [],
      showGradingModal: false,
      selectedSubmission: null,
      grading: false,
      gradingForm: {
        marks: '',
        feedback: ''
      }
    }
  },
  async mounted() {
    await this.loadSubmissions()
  },
  methods: {
    async loadSubmissions() {
      try {
        const response = await axios.get('/api/teacher/pending-submissions')
        this.submissions = response.data.data
      } catch (error) {
        console.error('Error loading submissions:', error)
      }
    },
    openGradingModal(submission) {
      this.selectedSubmission = submission
      this.gradingForm = { marks: '', feedback: '' }
      this.showGradingModal = true
    },
    closeGradingModal() {
      this.showGradingModal = false
      this.selectedSubmission = null
    },
    async submitGrade() {
      this.grading = true
      try {
        await axios.post(`/api/teacher/grade-assignment/${this.selectedSubmission.id}`, this.gradingForm)
        await this.loadSubmissions()
        this.closeGradingModal()
      } catch (error) {
        console.error('Error grading assignment:', error)
        alert('Error grading assignment. Please try again.')
      } finally {
        this.grading = false
      }
    }
  }
}
</script>