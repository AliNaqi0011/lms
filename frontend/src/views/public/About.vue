<template>
  <PublicLayout>
    <!-- Hero Section -->
    <section class="bg-emerald-600 py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">About Islamic LMS</h1>
        <p class="text-emerald-100 max-w-2xl mx-auto">Dedicated to providing authentic Islamic education through modern technology</p>
      </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
            <p class="text-gray-600 mb-6">
              To make authentic Islamic education accessible to Muslims worldwide through innovative online learning platforms, 
              connecting students with qualified scholars and preserving traditional Islamic knowledge for future generations.
            </p>
            <p class="text-gray-600">
              We believe that every Muslim deserves access to quality Islamic education, regardless of their geographical location 
              or circumstances. Our platform bridges the gap between traditional Islamic scholarship and modern learning needs.
            </p>
          </div>
          <div class="bg-emerald-50 p-8 rounded-lg">
            <h3 class="text-2xl font-bold text-emerald-800 mb-4">Our Vision</h3>
            <p class="text-emerald-700">
              To become the world's leading platform for Islamic education, fostering a global community of learners 
              who are well-versed in Islamic knowledge and capable of contributing positively to society.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- History -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Our History</h2>
          <p class="text-gray-600 max-w-2xl mx-auto">Founded with a vision to democratize Islamic education</p>
        </div>
        
        <div class="space-y-8">
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
              <span class="text-white font-bold">2020</span>
            </div>
            <div class="ml-6">
              <h3 class="text-lg font-semibold text-gray-900">Foundation</h3>
              <p class="text-gray-600">Islamic LMS was founded by a group of Islamic scholars and technology experts</p>
            </div>
          </div>
          
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
              <span class="text-white font-bold">2021</span>
            </div>
            <div class="ml-6">
              <h3 class="text-lg font-semibold text-gray-900">First Courses</h3>
              <p class="text-gray-600">Launched our first set of courses in Quran studies and Arabic language</p>
            </div>
          </div>
          
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
              <span class="text-white font-bold">2023</span>
            </div>
            <div class="ml-6">
              <h3 class="text-lg font-semibold text-gray-900">Global Expansion</h3>
              <p class="text-gray-600">Reached students in over 50 countries with multilingual support</p>
            </div>
          </div>
          
          <div class="flex items-center">
            <div class="flex-shrink-0 w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
              <span class="text-white font-bold">2024</span>
            </div>
            <div class="ml-6">
              <h3 class="text-lg font-semibold text-gray-900">Advanced Features</h3>
              <p class="text-gray-600">Introduced live classes, interactive assignments, and community features</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Teachers -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Qualified Teachers</h2>
          <p class="text-gray-600 max-w-2xl mx-auto">Learn from experienced scholars with authentic Islamic knowledge</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="teacher in teachers" :key="teacher.id" class="text-center">
            <div class="w-32 h-32 bg-emerald-600 rounded-full mx-auto mb-4 flex items-center justify-center">
              <span class="text-white text-2xl font-bold">{{ teacher.name.split(' ').map(n => n[0]).join('') }}</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ teacher.name }}</h3>
            <p class="text-emerald-600 font-medium mb-2">{{ teacher.title }}</p>
            <p class="text-gray-600 text-sm">{{ teacher.specialization }}</p>
            <p class="text-gray-500 text-sm mt-2">{{ teacher.experience }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Values -->
    <section class="py-16 bg-emerald-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Values</h2>
          <p class="text-gray-600">The principles that guide everything we do</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="text-center">
            <div class="w-16 h-16 bg-emerald-600 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Authenticity</h3>
            <p class="text-gray-600 text-sm">All our content is verified by qualified Islamic scholars</p>
          </div>
          
          <div class="text-center">
            <div class="w-16 h-16 bg-emerald-600 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Accessibility</h3>
            <p class="text-gray-600 text-sm">Making Islamic education available to everyone, everywhere</p>
          </div>
          
          <div class="text-center">
            <div class="w-16 h-16 bg-emerald-600 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Excellence</h3>
            <p class="text-gray-600 text-sm">Committed to the highest standards in education and service</p>
          </div>
          
          <div class="text-center">
            <div class="w-16 h-16 bg-emerald-600 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Community</h3>
            <p class="text-gray-600 text-sm">Building a supportive global community of learners</p>
          </div>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>

<script>
import PublicLayout from '../../components/PublicLayout.vue'

export default {
  name: 'PublicAbout',
  components: { PublicLayout },
  data() {
    return {
      teachers: [
        {
          id: 1,
          name: 'Sheikh Ahmad Rahman',
          title: 'Senior Quran Instructor',
          specialization: 'Tajweed & Quranic Studies',
          experience: '15+ years of teaching experience'
        },
        {
          id: 2,
          name: 'Dr. Fatima Al-Zahra',
          title: 'Islamic History Professor',
          specialization: 'Islamic Civilization & History',
          experience: '12+ years in academia'
        },
        {
          id: 3,
          name: 'Ustadh Omar Malik',
          title: 'Arabic Language Expert',
          specialization: 'Classical & Modern Arabic',
          experience: '10+ years of language instruction'
        }
      ]
    }
  }
}
</script>