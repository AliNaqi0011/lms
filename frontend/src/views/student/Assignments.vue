<template>
  <StudentLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Assignments</h2>

      <!-- Pending Assignments -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Pending Assignments</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="assignment in pendingAssignments" :key="assignment.id" class="p-6">
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ assignment.title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ assignment.course }}</p>
                <p class="text-sm text-gray-700 mt-2">{{ assignment.description }}</p>
                <div class="flex items-center mt-3 space-x-4 text-sm text-gray-500">
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Due: {{ assignment.dueDate }}
                  </span>
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    {{ assignment.maxMarks }} marks
                  </span>
                  <span :class="getPriorityClass(assignment.priority)">
                    {{ assignment.priority }} Priority
                  </span>
                </div>
              </div>
              <div class="flex space-x-2 ml-4">
                <button class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">
                  Submit Assignment
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Submitted Assignments -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Submitted Assignments</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="assignment in submittedAssignments" :key="assignment.id" class="p-6">
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ assignment.title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ assignment.course }}</p>
                <div class="flex items-center mt-3 space-x-4 text-sm text-gray-500">
                  <span>Submitted: {{ assignment.submittedDate }}</span>
                  <span>Due: {{ assignment.dueDate }}</span>
                  <span :class="getStatusClass(assignment.status)">
                    {{ assignment.status }}
                  </span>
                </div>
                <div v-if="assignment.feedback" class="mt-3 p-3 bg-gray-50 rounded-lg">
                  <p class="text-sm text-gray-700"><strong>Feedback:</strong> {{ assignment.feedback }}</p>
                </div>
              </div>
              <div class="flex items-center space-x-4 ml-4">
                <div v-if="assignment.marks !== null" class="text-right">
                  <div class="text-2xl font-bold" :class="getMarksColor(assignment.marks, assignment.maxMarks)">
                    {{ assignment.marks }}/{{ assignment.maxMarks }}
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ assignment.grade }}
                  </div>
                </div>
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                  View Submission
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </StudentLayout>
</template>

<script>
import StudentLayout from '../../components/StudentLayout.vue'

export default {
  name: 'StudentAssignments',
  components: { StudentLayout },
  data() {
    return {
      pendingAssignments: [
        {
          id: 1,
          title: 'Tajweed Practice Recording',
          course: 'Quran Recitation & Tajweed',
          description: 'Record yourself reciting Surah Al-Fatiha with proper Tajweed rules',
          dueDate: 'Tomorrow',
          maxMarks: 50,
          priority: 'High'
        },
        {
          id: 2,
          title: 'Arabic Translation Exercise',
          course: 'Arabic Language',
          description: 'Translate the given Arabic text to English with grammatical analysis',
          dueDate: 'In 3 days',
          maxMarks: 30,
          priority: 'Medium'
        }
      ],
      submittedAssignments: [
        {
          id: 3,
          title: 'Islamic History Essay',
          course: 'Islamic History',
          submittedDate: '2 days ago',
          dueDate: '3 days ago',
          status: 'Graded',
          marks: 42,
          maxMarks: 50,
          grade: 'A-',
          feedback: 'Excellent work! Your analysis of the Caliphate period was thorough and well-researched.'
        },
        {
          id: 4,
          title: 'Hadith Analysis',
          course: 'Hadith Studies',
          submittedDate: '1 week ago',
          dueDate: '1 week ago',
          status: 'Under Review',
          marks: null,
          maxMarks: 40,
          grade: null,
          feedback: null
        }
      ]
    }
  },
  methods: {
    getPriorityClass(priority) {
      const classes = {
        'High': 'text-red-600 font-medium',
        'Medium': 'text-yellow-600 font-medium',
        'Low': 'text-green-600 font-medium'
      }
      return classes[priority] || 'text-gray-600'
    },
    getStatusClass(status) {
      const classes = {
        'Graded': 'text-green-600 font-medium',
        'Under Review': 'text-yellow-600 font-medium',
        'Submitted': 'text-blue-600 font-medium'
      }
      return classes[status] || 'text-gray-600'
    },
    getMarksColor(marks, maxMarks) {
      const percentage = (marks / maxMarks) * 100
      if (percentage >= 90) return 'text-green-600'
      if (percentage >= 80) return 'text-blue-600'
      if (percentage >= 70) return 'text-yellow-600'
      return 'text-red-600'
    }
  }
}
</script>