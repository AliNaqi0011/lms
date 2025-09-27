<template>
  <TeacherLayout>
    <div class="space-y-6">
      <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Earnings Overview</h2>
        <p class="text-purple-100">Track your teaching income</p>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
        <i class="fas fa-chart-line text-gray-400 text-4xl mb-4"></i>
        <h4 class="text-lg font-medium text-gray-900 mb-2">Earnings Feature Coming Soon</h4>
        <p class="text-gray-600">We're working on bringing you detailed earnings analytics and reports.</p>
      </div>
    </div>
  </TeacherLayout>
</template>

<script>
import TeacherLayout from '../../components/TeacherLayout.vue'

export default {
  name: 'TeacherEarnings',
  components: { TeacherLayout }
}
</script>