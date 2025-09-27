<template>
  <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
    <div class="flex items-center">
      <div :class="iconClasses">
        <i :class="iconName" class="text-xl"></i>
      </div>
      <div class="ml-4">
        <p class="text-sm font-medium text-gray-600">{{ title }}</p>
        <p class="text-2xl font-semibold text-gray-900">{{ value }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'StatCard',
  props: {
    title: { type: String, required: true },
    value: { type: [String, Number], required: true },
    icon: { type: String, required: true },
    color: { type: String, default: 'blue' }
  },
  computed: {
    iconClasses() {
      const colorMap = {
        blue: 'p-2 bg-blue-100 rounded-lg',
        green: 'p-2 bg-green-100 rounded-lg',
        yellow: 'p-2 bg-yellow-100 rounded-lg',
        purple: 'p-2 bg-purple-100 rounded-lg',
        orange: 'p-2 bg-orange-100 rounded-lg'
      }
      return colorMap[this.color] || colorMap.blue
    },
    iconName() {
      const iconMap = {
        book: 'fas fa-book',
        'check-circle': 'fas fa-check-circle',
        clock: 'fas fa-clock',
        'clipboard-list': 'fas fa-clipboard-list',
        'academic-cap': 'fas fa-graduation-cap'
      }
      return iconMap[this.icon] || 'fas fa-chart-bar'
    }
  }
}
</script>