<template>
  <StudentLayout>
    <div class="space-y-6">
      <h2 class="text-2xl font-bold text-gray-900">Recorded Lectures</h2>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="aspect-video bg-gray-900 rounded-t-lg flex items-center justify-center">
              <button class="bg-white bg-opacity-20 rounded-full p-4 hover:bg-opacity-30 transition-colors">
                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8 5v14l11-7z"/>
                </svg>
              </button>
            </div>
            <div class="p-6">
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Introduction to Tajweed</h3>
              <p class="text-gray-600 mb-4">Learn the fundamental rules of Quranic recitation</p>
              <div class="flex items-center justify-between text-sm text-gray-500">
                <span>Duration: 45 minutes</span>
                <span>Sheikh Ahmad</span>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <h3 class="font-semibold text-gray-900">Lecture Playlist</h3>
          <div class="space-y-2">
            <div v-for="lecture in lectures" :key="lecture.id" class="bg-white rounded-lg p-4 border border-gray-200 hover:shadow-sm cursor-pointer">
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                  <svg class="w-8 h-8 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-gray-900 truncate">{{ lecture.title }}</p>
                  <p class="text-sm text-gray-500">{{ lecture.duration }}</p>
                </div>
                <div class="flex-shrink-0">
                  <span v-if="lecture.watched" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Watched
                  </span>
                </div>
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
  name: 'StudentLectures',
  components: { StudentLayout },
  data() {
    return {
      lectures: [
        { id: 1, title: 'Introduction to Tajweed', duration: '45 min', watched: true },
        { id: 2, title: 'Makharij al-Huruf', duration: '38 min', watched: true },
        { id: 3, title: 'Sifat al-Huruf', duration: '42 min', watched: false },
        { id: 4, title: 'Rules of Noon Sakinah', duration: '35 min', watched: false }
      ]
    }
  }
}
</script>