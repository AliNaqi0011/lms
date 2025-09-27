<template>
  <StudentLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Payment History</h2>

      <!-- Payment Summary -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-green-100 rounded-lg">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Total Paid</p>
              <p class="text-2xl font-semibold text-gray-900">${{ totalPaid }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-blue-100 rounded-lg">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Active Subscriptions</p>
              <p class="text-2xl font-semibold text-gray-900">{{ activeSubscriptions }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
          <div class="flex items-center">
            <div class="p-2 bg-purple-100 rounded-lg">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-600">Donations Made</p>
              <p class="text-2xl font-semibold text-gray-900">${{ totalDonations }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Payment History -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
            <select v-model="selectedFilter" class="border border-gray-300 rounded-lg px-3 py-2">
              <option value="all">All Transactions</option>
              <option value="subscriptions">Subscriptions</option>
              <option value="courses">Course Payments</option>
              <option value="donations">Donations</option>
            </select>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="payment in filteredPayments" :key="payment.id">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ payment.date }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ payment.description }}</div>
                  <div class="text-sm text-gray-500">{{ payment.details }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium" :class="getTypeClass(payment.type)">
                    {{ payment.type }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${{ payment.amount }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium" :class="getStatusClass(payment.status)">
                    {{ payment.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <button class="text-emerald-600 hover:text-emerald-900">Download Receipt</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Subscription Management -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Active Subscriptions</h3>
        </div>
        <div class="divide-y divide-gray-200">
          <div v-for="subscription in subscriptions" :key="subscription.id" class="p-6">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h4 class="text-lg font-medium text-gray-900">{{ subscription.plan }}</h4>
                <p class="text-sm text-gray-600 mt-1">{{ subscription.description }}</p>
                <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                  <span>Next billing: {{ subscription.nextBilling }}</span>
                  <span>${{ subscription.amount }}/{{ subscription.period }}</span>
                </div>
              </div>
              <div class="flex space-x-2">
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                  Manage
                </button>
                <button class="bg-red-100 text-red-700 px-4 py-2 rounded-lg hover:bg-red-200">
                  Cancel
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
  name: 'StudentPayments',
  components: { StudentLayout },
  data() {
    return {
      selectedFilter: 'all',
      totalPaid: 450,
      activeSubscriptions: 2,
      totalDonations: 150,
      payments: [
        {
          id: 1,
          date: '2024-01-15',
          description: 'Monthly Premium Subscription',
          details: 'Access to all courses and materials',
          type: 'Subscription',
          amount: 29.99,
          status: 'Completed'
        },
        {
          id: 2,
          date: '2024-01-10',
          description: 'Quran Recitation Course',
          details: 'One-time course enrollment',
          type: 'Course',
          amount: 99.99,
          status: 'Completed'
        },
        {
          id: 3,
          date: '2024-01-05',
          description: 'Masjid Construction Fund',
          details: 'Charitable donation',
          type: 'Donation',
          amount: 50.00,
          status: 'Completed'
        },
        {
          id: 4,
          date: '2024-01-01',
          description: 'Arabic Language Course',
          details: 'Advanced Arabic grammar and vocabulary',
          type: 'Course',
          amount: 149.99,
          status: 'Completed'
        }
      ],
      subscriptions: [
        {
          id: 1,
          plan: 'Premium Monthly',
          description: 'Access to all courses, live classes, and premium content',
          nextBilling: 'Feb 15, 2024',
          amount: 29.99,
          period: 'month'
        },
        {
          id: 2,
          plan: 'Study Materials Plus',
          description: 'Download unlimited study materials and resources',
          nextBilling: 'Feb 20, 2024',
          amount: 9.99,
          period: 'month'
        }
      ]
    }
  },
  computed: {
    filteredPayments() {
      if (this.selectedFilter === 'all') return this.payments
      return this.payments.filter(p => p.type.toLowerCase() === this.selectedFilter.slice(0, -1).toLowerCase())
    }
  },
  methods: {
    getTypeClass(type) {
      const classes = {
        'Subscription': 'bg-blue-100 text-blue-800',
        'Course': 'bg-green-100 text-green-800',
        'Donation': 'bg-purple-100 text-purple-800'
      }
      return classes[type] || 'bg-gray-100 text-gray-800'
    },
    getStatusClass(status) {
      const classes = {
        'Completed': 'bg-green-100 text-green-800',
        'Pending': 'bg-yellow-100 text-yellow-800',
        'Failed': 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    }
  }
}
</script>