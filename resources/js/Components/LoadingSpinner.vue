<template>
  <div v-if="show" :class="containerClass">
    <div class="flex flex-col items-center justify-center space-y-3">
      <div :class="spinnerClass">
        <svg class="animate-spin h-8 w-8" fill="none" viewBox="0 0 24 24">
          <circle 
            class="opacity-25" 
            cx="12" 
            cy="12" 
            r="10" 
            stroke="currentColor" 
            stroke-width="4"
          ></circle>
          <path 
            class="opacity-75" 
            fill="currentColor" 
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
      </div>
      <p v-if="message" :class="messageClass">{{ message }}</p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  message: {
    type: String,
    default: ''
  },
  overlay: {
    type: Boolean,
    default: false
  },
  size: {
    type: String,
    default: 'medium', // small, medium, large
    validator: (value) => ['small', 'medium', 'large'].includes(value)
  },
  color: {
    type: String,
    default: 'blue', // blue, gray, white
    validator: (value) => ['blue', 'gray', 'white'].includes(value)
  }
})

const containerClass = computed(() => {
  if (props.overlay) {
    return 'fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-80'
  }
  return 'flex items-center justify-center p-4'
})

const spinnerClass = computed(() => {
  const sizeClasses = {
    small: 'h-6 w-6',
    medium: 'h-8 w-8',
    large: 'h-12 w-12'
  }
  
  const colorClasses = {
    blue: 'text-blue-600',
    gray: 'text-gray-600',
    white: 'text-white'
  }
  
  return `${sizeClasses[props.size]} ${colorClasses[props.color]}`
})

const messageClass = computed(() => {
  const colorClasses = {
    blue: 'text-blue-600',
    gray: 'text-gray-600',
    white: 'text-white'
  }
  
  return `text-sm font-medium ${colorClasses[props.color]}`
})
</script>
