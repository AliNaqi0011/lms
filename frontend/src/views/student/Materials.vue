<template>
  <StudentLayout>
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Study Materials</h2>
        <div class="flex space-x-2">
          <select v-model="selectedCategory" class="border border-gray-300 rounded-lg px-3 py-2">
            <option value="">All Categories</option>
            <option value="quran">Quran Studies</option>
            <option value="hadith">Hadith</option>
            <option value="fiqh">Fiqh</option>
            <option value="arabic">Arabic Language</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="material in filteredMaterials" :key="material.id" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center mb-4">
            <div class="p-2 rounded-lg" :class="getIconClass(material.type)">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="material.type === 'pdf'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                <path v-else-if="material.type === 'video'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <div class="ml-3">
              <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium" :class="getCategoryClass(material.category)">
                {{ material.category }}
              </span>
            </div>
          </div>
          
          <h3 class="font-semibold text-gray-900 mb-2">{{ material.title }}</h3>
          <p class="text-sm text-gray-600 mb-4">{{ material.description }}</p>
          
          <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
            <span>{{ material.size }}</span>
            <span>{{ material.uploadDate }}</span>
          </div>
          
          <button class="w-full bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700 flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Download
          </button>
        </div>
      </div>
    </div>
  </StudentLayout>
</template>

<script>
import StudentLayout from '../../components/StudentLayout.vue'

export default {
  name: 'StudentMaterials',
  components: { StudentLayout },
  data() {
    return {
      selectedCategory: '',
      materials: [
        {
          id: 1,
          title: 'Tajweed Rules Handbook',
          description: 'Complete guide to Quranic recitation rules',
          type: 'pdf',
          category: 'quran',
          size: '2.5 MB',
          uploadDate: '2 days ago'
        },
        {
          id: 2,
          title: 'Arabic Grammar Basics',
          description: 'Fundamental Arabic grammar concepts',
          type: 'pdf',
          category: 'arabic',
          size: '1.8 MB',
          uploadDate: '1 week ago'
        },
        {
          id: 3,
          title: 'Sahih Bukhari Collection',
          description: 'Selected authentic hadiths',
          type: 'pdf',
          category: 'hadith',
          size: '5.2 MB',
          uploadDate: '3 days ago'
        },
        {
          id: 4,
          title: 'Prayer Guidelines',
          description: 'Step-by-step prayer instructions',
          type: 'video',
          category: 'fiqh',
          size: '45 MB',
          uploadDate: '1 day ago'
        }
      ]
    }
  },
  computed: {
    filteredMaterials() {
      if (!this.selectedCategory) return this.materials
      return this.materials.filter(m => m.category === this.selectedCategory)
    }
  },
  methods: {
    getIconClass(type) {
      const classes = {
        pdf: 'bg-red-100 text-red-600',
        video: 'bg-blue-100 text-blue-600',
        audio: 'bg-green-100 text-green-600'
      }
      return classes[type] || 'bg-gray-100 text-gray-600'
    },
    getCategoryClass(category) {
      const classes = {
        quran: 'bg-emerald-100 text-emerald-800',
        hadith: 'bg-blue-100 text-blue-800',
        fiqh: 'bg-purple-100 text-purple-800',
        arabic: 'bg-yellow-100 text-yellow-800'
      }
      return classes[category] || 'bg-gray-100 text-gray-800'
    }
  }
}
</script>