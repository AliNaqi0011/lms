<template>
  <div 
    @click="$emit('click')"
    class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow cursor-pointer"
  >
    <div class="text-center">
      <div :class="iconClasses">
        <i :class="iconName" class="text-xl"></i>
      </div>
      <h4 class="font-semibold text-gray-900 mb-1 mt-3">{{ title }}</h4>
      <div v-if="badge" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
        {{ badge }}
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'QuickActionCard',
  props: {
    title: { type: String, required: true },
    icon: { type: String, required: true },
    color: { type: String, default: 'blue' },
    badge: { type: [String, Number], default: null }
  },
  emits: ['click'],
  computed: {
    iconClasses() {
      const colorMap = {
        red: 'p-3 bg-red-100 rounded-full w-12 h-12 mx-auto flex items-center justify-center',
        blue: 'p-3 bg-blue-100 rounded-full w-12 h-12 mx-auto flex items-center justify-center',
        green: 'p-3 bg-green-100 rounded-full w-12 h-12 mx-auto flex items-center justify-center',
        purple: 'p-3 bg-purple-100 rounded-full w-12 h-12 mx-auto flex items-center justify-center'
      }
      return colorMap[this.color] || colorMap.blue
    },
    iconName() {
      const iconMap = {
        video: 'fas fa-video',
        'clipboard-list': 'fas fa-clipboard-list',
        'academic-cap': 'fas fa-graduation-cap',
        'credit-card': 'fas fa-credit-card'
      }
      return iconMap[this.icon] || 'fas fa-circle'
    }
  }
}
</script>