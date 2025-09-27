<template>
  <PublicLayout>
    <!-- Header -->
    <section class="bg-emerald-600 py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Course Catalog</h1>
        <p class="text-emerald-100 max-w-2xl mx-auto">Explore our comprehensive collection of Islamic courses taught by qualified scholars</p>
      </div>
    </section>

    <!-- Filters -->
    <section class="py-8 bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-4 items-center justify-between">
          <div class="flex flex-wrap gap-4">
            <select v-model="filters.category" class="border border-gray-300 rounded-lg px-4 py-2">
              <option value="">All Categories</option>
              <option value="quran">Quran Studies</option>
              <option value="arabic">Arabic Language</option>
              <option value="history">Islamic History</option>
              <option value="hadith">Hadith Studies</option>
            </select>
            
            <select v-model="filters.level" class="border border-gray-300 rounded-lg px-4 py-2">
              <option value="">All Levels</option>
              <option value="beginner">Beginner</option>
              <option value="intermediate">Intermediate</option>
              <option value="advanced">Advanced</option>
            </select>
            
            <select v-model="filters.price" class="border border-gray-300 rounded-lg px-4 py-2">
              <option value="">All Prices</option>
              <option value="free">Free</option>
              <option value="paid">Paid</option>
            </select>
          </div>
          
          <div class="flex items-center space-x-2">
            <span class="text-gray-600">{{ filteredCourses.length }} courses found</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Courses Grid -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-20">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="course in filteredCourses" :key="course.id" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
            <div class="aspect-video bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
              <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
              </svg>
            </div>
            <div class="p-6">
              <div class="flex items-center justify-between mb-2">
                <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs rounded-full">{{ course.category }}</span>
                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">{{ course.level }}</span>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ course.title }}</h3>
              <p class="text-gray-600 mb-4">{{ course.description }}</p>
              <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-gray-500">{{ course.instructor }}</span>
                <span class="text-lg font-bold text-emerald-600">${{ course.price }}</span>
              </div>
              <div class="flex items-center text-sm text-gray-500 mb-4">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ course.duration }} hours
              </div>
              <div class="flex space-x-2">
                <router-link :to="`/courses/${course.id}`" class="flex-1 bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors text-center">
                  View Details
                </router-link>
                <router-link :to="`/enroll-courses/${course.id}`" class="flex-1 bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700 transition-colors text-center">
                  Enroll Now
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'

export default {
  name: 'PublicCourses',
  components: { PublicLayout },
  data() {
    return {
      filters: {
        category: '',
        level: '',
        price: ''
      },
      courses: [],
      loading: true
    }
  },
  async mounted() {
    await this.fetchCourses()
  },
  methods: {
    async fetchCourses() {
      try {
        const response = await fetch('/api/public/courses')
        const data = await response.json()
        
        if (data.success) {
          this.courses = data.data.map(course => ({
            id: course.id,
            title: course.title,
            description: course.description || 'Learn and master this Islamic subject with expert guidance.',
            instructor: course.instructor?.name || 'Islamic Scholar',
            price: parseFloat(course.price),
            duration: course.duration_hours || 30,
            category: 'general',
            level: course.level?.toLowerCase() || 'beginner'
          }))
        }
      } catch (error) {
        console.error('Error fetching courses:', error)
      } finally {
        this.loading = false
      }
    }
  },
  computed: {
    filteredCourses() {
      return this.courses.filter(course => {
        const categoryMatch = !this.filters.category || course.category === this.filters.category
        const levelMatch = !this.filters.level || course.level === this.filters.level
        const priceMatch = !this.filters.price || 
          (this.filters.price === 'free' && course.price === 0) ||
          (this.filters.price === 'paid' && course.price > 0)
        
        return categoryMatch && levelMatch && priceMatch
      })
    }
  }
}
</script>