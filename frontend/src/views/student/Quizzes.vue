<template>
  <StudentLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Quizzes & Exams</h2>

      <!-- Pending Quizzes -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Pending Quizzes</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="quiz in pendingQuizzes" :key="quiz.id" class="p-6">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ quiz.title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ quiz.course }}</p>
                <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ quiz.questions }} questions
                  </span>
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ quiz.duration }} minutes
                  </span>
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Due: {{ quiz.dueDate }}
                  </span>
                </div>
              </div>
              <div class="flex space-x-2">
                <button class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">
                  Start Quiz
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Completed Quizzes -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Completed Quizzes</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="quiz in completedQuizzes" :key="quiz.id" class="p-6">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ quiz.title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ quiz.course }}</p>
                <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                  <span>Completed: {{ quiz.completedDate }}</span>
                  <span>Attempts: {{ quiz.attempts }}</span>
                </div>
              </div>
              <div class="flex items-center space-x-4">
                <div class="text-right">
                  <div class="text-2xl font-bold" :class="getScoreColor(quiz.score)">
                    {{ quiz.score }}%
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ quiz.grade }}
                  </div>
                </div>
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                  View Results
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Upcoming Exams -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Upcoming Exams</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="exam in upcomingExams" :key="exam.id" class="p-6">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ exam.title }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ exam.course }}</p>
                <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                  <span>{{ exam.date }}</span>
                  <span>{{ exam.duration }} minutes</span>
                  <span>{{ exam.totalMarks }} marks</span>
                </div>
              </div>
              <div class="flex space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                  Scheduled
                </span>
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
  name: 'StudentQuizzes',
  components: { StudentLayout },
  data() {
    return {
      pendingQuizzes: [
        {
          id: 1,
          title: 'Tajweed Rules Assessment',
          course: 'Quran Recitation & Tajweed',
          questions: 15,
          duration: 30,
          dueDate: 'Tomorrow'
        },
        {
          id: 2,
          title: 'Arabic Grammar Quiz',
          course: 'Arabic Language',
          questions: 20,
          duration: 25,
          dueDate: 'In 3 days'
        }
      ],
      completedQuizzes: [
        {
          id: 3,
          title: 'Islamic History Quiz 1',
          course: 'Islamic History',
          score: 85,
          grade: 'A',
          completedDate: '2 days ago',
          attempts: 1
        },
        {
          id: 4,
          title: 'Hadith Knowledge Test',
          course: 'Hadith Studies',
          score: 92,
          grade: 'A+',
          completedDate: '1 week ago',
          attempts: 1
        }
      ],
      upcomingExams: [
        {
          id: 5,
          title: 'Mid-term Examination',
          course: 'Comprehensive Islamic Studies',
          date: 'Next Monday, 10:00 AM',
          duration: 120,
          totalMarks: 100
        }
      ]
    }
  },
  methods: {
    getScoreColor(score) {
      if (score >= 90) return 'text-green-600'
      if (score >= 80) return 'text-blue-600'
      if (score >= 70) return 'text-yellow-600'
      return 'text-red-600'
    }
  }
}
</script>