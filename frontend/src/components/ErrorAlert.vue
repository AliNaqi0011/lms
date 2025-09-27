<template>
  <div v-if="show" :class="alertClass" class="rounded-md p-4 mb-4">
    <div class="flex">
      <div class="flex-shrink-0">
        <component :is="iconComponent" class="h-5 w-5" :class="iconClass" />
      </div>
      <div class="ml-3">
        <h3 class="text-sm font-medium" :class="titleClass">
          {{ title }}
        </h3>
        <div class="mt-2 text-sm" :class="messageClass">
          <p>{{ message }}</p>
        </div>
        <div v-if="showRetry" class="mt-4">
          <div class="-mx-2 -my-1.5 flex">
            <button @click="$emit('retry')" class="bg-red-50 px-2 py-1.5 rounded-md text-sm font-medium text-red-800 hover:bg-red-100">
              Try Again
            </button>
            <button @click="dismiss" class="ml-3 bg-red-50 px-2 py-1.5 rounded-md text-sm font-medium text-red-800 hover:bg-red-100">
              Dismiss
            </button>
          </div>
        </div>
      </div>
      <div class="ml-auto pl-3">
        <div class="-mx-1.5 -my-1.5">
          <button @click="dismiss" class="inline-flex rounded-md p-1.5 hover:bg-red-100">
            <span class="sr-only">Dismiss</span>
            <svg class="h-5 w-5" :class="iconClass" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ErrorAlert',
  props: {
    show: {
      type: Boolean,
      default: true
    },
    type: {
      type: String,
      default: 'error',
      validator: value => ['error', 'warning', 'info', 'success'].includes(value)
    },
    title: {
      type: String,
      required: true
    },
    message: {
      type: String,
      required: true
    },
    showRetry: {
      type: Boolean,
      default: false
    },
    autoDismiss: {
      type: Number,
      default: 0
    }
  },
  computed: {
    alertClass() {
      const classes = {
        error: 'bg-red-50 border border-red-200',
        warning: 'bg-yellow-50 border border-yellow-200',
        info: 'bg-blue-50 border border-blue-200',
        success: 'bg-green-50 border border-green-200'
      }
      return classes[this.type]
    },
    iconComponent() {
      const icons = {
        error: 'ExclamationCircleIcon',
        warning: 'ExclamationTriangleIcon',
        info: 'InformationCircleIcon',
        success: 'CheckCircleIcon'
      }
      return icons[this.type]
    },
    iconClass() {
      const classes = {
        error: 'text-red-400',
        warning: 'text-yellow-400',
        info: 'text-blue-400',
        success: 'text-green-400'
      }
      return classes[this.type]
    },
    titleClass() {
      const classes = {
        error: 'text-red-800',
        warning: 'text-yellow-800',
        info: 'text-blue-800',
        success: 'text-green-800'
      }
      return classes[this.type]
    },
    messageClass() {
      const classes = {
        error: 'text-red-700',
        warning: 'text-yellow-700',
        info: 'text-blue-700',
        success: 'text-green-700'
      }
      return classes[this.type]
    }
  },
  mounted() {
    if (this.autoDismiss > 0) {
      setTimeout(() => {
        this.dismiss()
      }, this.autoDismiss)
    }
  },
  methods: {
    dismiss() {
      this.$emit('dismiss')
    }
  },
  emits: ['dismiss', 'retry']
}
</script>