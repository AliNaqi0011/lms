<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
      <h3 class="text-lg font-semibold text-gray-900">Today's Prayer Times</h3>
      <p class="text-sm text-gray-600">{{ currentDate }}</p>
    </div>
    <div class="p-6">
      <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div 
          v-for="(time, prayer) in prayerTimes" 
          :key="prayer" 
          :class="[
            'text-center p-3 rounded-lg transition-colors',
            isCurrentPrayer(prayer) ? 'bg-emerald-50 border border-emerald-200' : 'hover:bg-gray-50'
          ]"
        >
          <p class="text-sm font-medium text-gray-600 capitalize mb-1">{{ prayer }}</p>
          <p class="text-lg font-semibold text-gray-900">{{ time }}</p>
          <div v-if="isCurrentPrayer(prayer)" class="mt-1">
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
              Current
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PrayerTimes',
  data() {
    return {
      prayerTimes: {
        fajr: '5:30 AM',
        dhuhr: '12:45 PM',
        asr: '4:20 PM',
        maghrib: '6:55 PM',
        isha: '8:15 PM'
      },
      currentPrayerIndex: 0
    }
  },
  computed: {
    currentDate() {
      return new Date().toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }
  },
  mounted() {
    this.updateCurrentPrayer()
    setInterval(this.updateCurrentPrayer, 60000) // Update every minute
  },
  methods: {
    isCurrentPrayer(prayer) {
      const prayers = Object.keys(this.prayerTimes)
      return prayers[this.currentPrayerIndex] === prayer
    },
    updateCurrentPrayer() {
      const now = new Date()
      const currentTime = now.getHours() * 60 + now.getMinutes()
      
      const prayerMinutes = {
        fajr: 5 * 60 + 30,
        dhuhr: 12 * 60 + 45,
        asr: 16 * 60 + 20,
        maghrib: 18 * 60 + 55,
        isha: 20 * 60 + 15
      }
      
      const prayers = Object.keys(prayerMinutes)
      let currentIndex = 0
      
      for (let i = 0; i < prayers.length; i++) {
        if (currentTime >= prayerMinutes[prayers[i]]) {
          currentIndex = i
        }
      }
      
      this.currentPrayerIndex = currentIndex
    }
  }
}
</script>