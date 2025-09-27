<template>
  <div class="flex items-center justify-center" :class="containerClass">
    <div class="relative">
      <div class="animate-spin rounded-full border-4 border-gray-200" :class="spinnerClass">
        <div class="absolute top-0 left-0 rounded-full border-4 border-transparent border-t-blue-600" :class="spinnerClass"></div>
      </div>
      <div v-if="text" class="mt-3 text-center">
        <p class="text-sm text-gray-600">{{ text }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'LoadingSpinner',
  props: {
    size: {
      type: String,
      default: 'md',
      validator: value => ['sm', 'md', 'lg', 'xl'].includes(value)
    },
    text: {
      type: String,
      default: ''
    },
    fullScreen: {
      type: Boolean,
      default: false
    }
  },
  computed: {
    spinnerClass() {
      const sizes = {
        sm: 'h-6 w-6',
        md: 'h-8 w-8',
        lg: 'h-12 w-12',
        xl: 'h-16 w-16'
      }
      return sizes[this.size]
    },
    containerClass() {
      return this.fullScreen ? 'fixed inset-0 bg-white bg-opacity-75 z-50' : 'p-4'
    }
  }
}
</script>