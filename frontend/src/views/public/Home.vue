<template>
  <PublicLayout>
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
          <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6" v-html="heroSection.title || defaultHero.title">
          </h1>
          <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto" v-html="heroSection.subtitle || defaultHero.subtitle">
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <router-link to="/courses" class="bg-emerald-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-emerald-700 transition-colors">
              Browse Courses
            </router-link>
            <router-link to="/login" class="border-2 border-emerald-600 text-emerald-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-emerald-50 transition-colors">
              Start Learning
            </router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Courses -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Courses</h2>
          <p class="text-gray-600 max-w-2xl mx-auto">Discover our most popular courses designed to deepen your understanding of Islam</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="course in featuredCourses" :key="course.id" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
            <div class="aspect-video bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
              <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
              </svg>
            </div>
            <div class="p-6">
              <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ course.title }}</h3>
              <p class="text-gray-600 mb-4">{{ course.description }}</p>
              <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-gray-500">{{ course.instructor }}</span>
                <span class="text-lg font-bold text-emerald-600">${{ course.price }}</span>
              </div>
              <router-link :to="`/courses/${course.id}`" class="w-full bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700 transition-colors block text-center">
                Learn More
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">What Our Students Say</h2>
          <p class="text-gray-600">Hear from our community of learners</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="testimonial in testimonials" :key="testimonial.id" class="bg-white rounded-lg p-6 shadow-md">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
                <span class="text-white font-semibold">{{ testimonial.name.charAt(0) }}</span>
              </div>
              <div class="ml-4">
                <h4 class="font-semibold text-gray-900">{{ testimonial.name }}</h4>
                <p class="text-sm text-gray-600">{{ testimonial.course }}</p>
              </div>
            </div>
            <p class="text-gray-700 italic">"{{ testimonial.message }}"</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-emerald-600">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Begin Your Islamic Journey?</h2>
        <p class="text-emerald-100 mb-8 max-w-2xl mx-auto">Join thousands of students learning authentic Islamic knowledge from qualified scholars worldwide.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <router-link to="/login" class="bg-white text-emerald-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
            Get Started Today
          </router-link>
          <router-link to="/donate" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
            Support Our Mission
          </router-link>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'
import axios from 'axios'

export default {
  name: 'PublicHome',
  components: { PublicLayout },
  data() {
    return {
      heroSection: {},
      defaultHero: {
        title: 'Learn Islam with <span class="text-emerald-600">Excellence</span>',
        subtitle: 'Join thousands of students worldwide in authentic Islamic education. Learn Quran, Arabic, Islamic History, and more from qualified scholars.'
      },
      featuredCourses: [
        {
          id: 1,
          title: 'Quran Recitation & Tajweed',
          description: 'Master the art of beautiful Quran recitation with proper Tajweed rules',
          instructor: 'Sheikh Ahmad',
          price: 99.99
        },
        {
          id: 2,
          title: 'Islamic History',
          description: 'Journey through the rich history of Islamic civilization',
          instructor: 'Dr. Fatima',
          price: 79.99
        },
        {
          id: 3,
          title: 'Arabic Language Fundamentals',
          description: 'Learn Arabic grammar, vocabulary, and conversation skills',
          instructor: 'Ustadh Omar',
          price: 149.99
        }
      ],
      testimonials: [
        {
          id: 1,
          name: 'Aisha Rahman',
          course: 'Quran Studies',
          message: 'The quality of teaching is exceptional. I have improved my recitation tremendously.'
        },
        {
          id: 2,
          name: 'Muhammad Ali',
          course: 'Arabic Language',
          message: 'Finally found a course that makes Arabic grammar easy to understand. Highly recommended!'
        },
        {
          id: 3,
          name: 'Fatima Khan',
          course: 'Islamic History',
          message: 'Beautifully structured course that brings Islamic history to life. Amazing experience!'
        }
      ]
    }
  },
  async mounted() {
    await this.loadContent()
  },
  methods: {
    async loadContent() {
      try {
        const [heroResponse, coursesResponse, testimonialsResponse] = await Promise.all([
          axios.get('/api/public/hero-sections/home'),
          axios.get('/api/public/featured-courses'),
          axios.get('/api/public/testimonials')
        ])
        
        if (heroResponse.data.data.length > 0) {
          this.heroSection = heroResponse.data.data[0]
        }
        
        if (coursesResponse.data.data.length > 0) {
          this.featuredCourses = coursesResponse.data.data
        }
        
        if (testimonialsResponse.data.data.length > 0) {
          this.testimonials = testimonialsResponse.data.data
        }
      } catch (error) {
        console.error('Error loading content:', error)
      }
    }
  }
}
</script>