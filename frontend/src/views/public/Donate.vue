<template>
  <PublicLayout>
    <!-- Hero Section -->
    <section class="bg-emerald-600 py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Support Islamic Education</h1>
        <p class="text-emerald-100 max-w-2xl mx-auto">Your donation helps us provide quality Islamic education to students worldwide</p>
      </div>
    </section>

    <!-- Donation Options -->
    <section class="py-16 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Make a Difference</h2>
          <p class="text-gray-600">Choose how you'd like to support our mission</p>
        </div>

        <!-- One-time Donation -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">One-time Donation</h3>
          
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <button 
              v-for="amount in donationAmounts" 
              :key="amount"
              @click="selectedAmount = amount"
              :class="selectedAmount === amount ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
              class="py-3 px-4 rounded-lg font-semibold transition-colors"
            >
              ${{ amount }}
            </button>
          </div>

          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Custom Amount</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
              <input
                v-model="customAmount"
                type="number"
                min="1"
                class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                placeholder="Enter amount"
              />
            </div>
          </div>

          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Donation Purpose</label>
            <select v-model="donationPurpose" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
              <option value="general">General Support</option>
              <option value="scholarships">Student Scholarships</option>
              <option value="technology">Technology Infrastructure</option>
              <option value="content">Course Development</option>
              <option value="teachers">Teacher Support</option>
            </select>
          </div>

          <button 
            @click="processDonation"
            :disabled="!finalAmount"
            class="w-full bg-emerald-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Donate ${{ finalAmount }} Now
          </button>
        </div>

        <!-- Monthly Subscription -->
        <div class="bg-gray-50 rounded-lg p-8">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Monthly Support</h3>
          <p class="text-gray-600 mb-6">Become a monthly supporter and help us plan for the future</p>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg p-6 border-2 border-gray-200 hover:border-emerald-500 transition-colors cursor-pointer">
              <h4 class="text-lg font-semibold text-gray-900 mb-2">Supporter</h4>
              <div class="text-3xl font-bold text-emerald-600 mb-4">$10<span class="text-sm text-gray-500">/month</span></div>
              <ul class="text-sm text-gray-600 space-y-2">
                <li>• Support 1 student monthly</li>
                <li>• Monthly impact report</li>
                <li>• Community access</li>
              </ul>
              <button class="w-full mt-6 bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700">
                Subscribe
              </button>
            </div>

            <div class="bg-white rounded-lg p-6 border-2 border-emerald-500 relative">
              <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-emerald-600 text-white px-4 py-1 rounded-full text-sm">
                Most Popular
              </div>
              <h4 class="text-lg font-semibold text-gray-900 mb-2">Advocate</h4>
              <div class="text-3xl font-bold text-emerald-600 mb-4">$25<span class="text-sm text-gray-500">/month</span></div>
              <ul class="text-sm text-gray-600 space-y-2">
                <li>• Support 3 students monthly</li>
                <li>• Quarterly video updates</li>
                <li>• Priority support</li>
                <li>• Special recognition</li>
              </ul>
              <button class="w-full mt-6 bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700">
                Subscribe
              </button>
            </div>

            <div class="bg-white rounded-lg p-6 border-2 border-gray-200 hover:border-emerald-500 transition-colors cursor-pointer">
              <h4 class="text-lg font-semibold text-gray-900 mb-2">Champion</h4>
              <div class="text-3xl font-bold text-emerald-600 mb-4">$50<span class="text-sm text-gray-500">/month</span></div>
              <ul class="text-sm text-gray-600 space-y-2">
                <li>• Support 5 students monthly</li>
                <li>• Direct teacher interaction</li>
                <li>• Annual appreciation event</li>
                <li>• Course naming rights</li>
              </ul>
              <button class="w-full mt-6 bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700">
                Subscribe
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Impact Section -->
    <section class="py-16 bg-emerald-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Your Impact</h2>
          <p class="text-gray-600">See how your donations make a difference</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="text-center">
            <div class="text-4xl font-bold text-emerald-600 mb-2">5,000+</div>
            <p class="text-gray-600">Students Supported</p>
          </div>
          <div class="text-center">
            <div class="text-4xl font-bold text-emerald-600 mb-2">50+</div>
            <p class="text-gray-600">Countries Reached</p>
          </div>
          <div class="text-center">
            <div class="text-4xl font-bold text-emerald-600 mb-2">100+</div>
            <p class="text-gray-600">Courses Available</p>
          </div>
          <div class="text-center">
            <div class="text-4xl font-bold text-emerald-600 mb-2">25+</div>
            <p class="text-gray-600">Qualified Teachers</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Payment Methods -->
    <section class="py-16 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Secure Payment Methods</h2>
        <div class="flex justify-center items-center space-x-8 opacity-60">
          <div class="text-2xl font-bold">PayPal</div>
          <div class="text-2xl font-bold">Stripe</div>
          <div class="text-2xl font-bold">JazzCash</div>
          <div class="text-2xl font-bold">Bank Transfer</div>
        </div>
        <p class="text-gray-500 mt-4">All donations are processed securely and are tax-deductible</p>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'

export default {
  name: 'PublicDonate',
  components: { PublicLayout },
  data() {
    return {
      selectedAmount: null,
      customAmount: '',
      donationPurpose: 'general',
      donationAmounts: [25, 50, 100, 250]
    }
  },
  computed: {
    finalAmount() {
      return this.customAmount || this.selectedAmount || 0
    }
  },
  methods: {
    processDonation() {
      // Integrate with payment gateway
      alert(`Processing donation of $${this.finalAmount} for ${this.donationPurpose}`)
    }
  },
  watch: {
    customAmount() {
      if (this.customAmount) {
        this.selectedAmount = null
      }
    },
    selectedAmount() {
      if (this.selectedAmount) {
        this.customAmount = ''
      }
    }
  }
}
</script>