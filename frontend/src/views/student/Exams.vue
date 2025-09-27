<template>
  <StudentLayout>
    <div class="space-y-6">
      <div class="bg-white rounded-lg shadow-sm border p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Exams</h2>
          <router-link to="/student" class="text-emerald-600 hover:text-emerald-700 text-sm">Back to Dashboard</router-link>
        </div>
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
        </div>
        <div v-else>
          <div v-if="exams.length === 0" class="text-center text-gray-500 py-12">
            No upcoming exams
          </div>
          <div v-else class="space-y-4">
            <div v-for="exam in exams" :key="exam.id" class="border rounded-lg p-4">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-semibold">{{ exam.title }}</h3>
                  <p class="text-gray-600 text-sm">{{ exam.date }} • {{ exam.duration }} mins</p>
                </div>
                <button class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-sm">View Details</button>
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
import { useStudentStore } from '../../stores/student'

export default {
  name: 'StudentExams',
  components: { StudentLayout },
  data() {
    return {
      loading: false
    }
  },
  computed: {
    exams() {
      const store = useStudentStore()
      return store.exams || []
    }
  },
  async mounted() {
    const store = useStudentStore()
    this.loading = true
    try {
      await store.fetchExams()
    } finally {
      this.loading = false
    }
  }
}
</script>
