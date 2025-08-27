<template>
  <transition 
    name="modal"
    appear
  >
    <div 
      v-if="show"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="handleBackdropClick"
    >
      <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <transition 
          name="modal-backdrop"
          appear
        >
          <div 
            v-if="show"
            class="fixed inset-0 bg-black opacity-50"
            @click="handleBackdropClick"
          ></div>
        </transition>
        
        <transition 
          name="modal-content"
          appear
        >
          <div 
            v-if="show"
            class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <div class="flex items-center space-x-3">
                <div :class="getIconContainerClass()">
                  <component :is="getIcon()" :class="getIconClass()" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900">
                  {{ title }}
                </h3>
              </div>
              
              <button
                v-if="showCloseButton"
                @click="handleCancel"
                class="text-gray-400 hover:text-gray-600 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
            
            <!-- Content -->
            <div class="p-6">
              <p class="text-gray-600 text-sm leading-relaxed">
                {{ message }}
              </p>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-100 bg-gray-50 rounded-b-lg">
              <button
                v-if="showCancelButton"
                @click="handleCancel"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
                :disabled="loading"
              >
                {{ cancelText }}
              </button>
              
              <button
                @click="handleConfirm"
                :class="getConfirmButtonClass()"
                class="px-4 py-2 text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors inline-flex items-center"
                :disabled="loading"
              >
                <svg 
                  v-if="loading" 
                  class="animate-spin -ml-1 mr-2 h-4 w-4" 
                  fill="none" 
                  viewBox="0 0 24 24"
                >
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ loading ? loadingText : confirmText }}
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, computed, h } from 'vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: 'Onay'
  },
  message: {
    type: String,
    required: true
  },
  type: {
    type: String,
    default: 'warning', // warning, danger, info, success
    validator: (value) => ['warning', 'danger', 'info', 'success'].includes(value)
  },
  confirmText: {
    type: String,
    default: 'Evet'
  },
  cancelText: {
    type: String,
    default: 'İptal'
  },
  loadingText: {
    type: String,
    default: 'İşleniyor...'
  },
  showCancelButton: {
    type: Boolean,
    default: true
  },
  showCloseButton: {
    type: Boolean,
    default: true
  },
  closeOnBackdrop: {
    type: Boolean,
    default: true
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['confirm', 'cancel', 'close'])

const ExclamationTriangleIcon = () => h('svg', {
  class: 'w-6 h-6',
  fill: 'none',
  stroke: 'currentColor',
  viewBox: '0 0 24 24'
}, [
  h('path', {
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
    'stroke-width': '2',
    d: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z'
  })
])

const XCircleIcon = () => h('svg', {
  class: 'w-6 h-6',
  fill: 'none',
  stroke: 'currentColor',
  viewBox: '0 0 24 24'
}, [
  h('path', {
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
    'stroke-width': '2',
    d: 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'
  })
])

const InformationCircleIcon = () => h('svg', {
  class: 'w-6 h-6',
  fill: 'none',
  stroke: 'currentColor',
  viewBox: '0 0 24 24'
}, [
  h('path', {
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
    'stroke-width': '2',
    d: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
  })
])

const CheckCircleIcon = () => h('svg', {
  class: 'w-6 h-6',
  fill: 'none',
  stroke: 'currentColor',
  viewBox: '0 0 24 24'
}, [
  h('path', {
    'stroke-linecap': 'round',
    'stroke-linejoin': 'round',
    'stroke-width': '2',
    d: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
  })
])

const getIcon = () => {
  switch (props.type) {
    case 'danger':
      return XCircleIcon
    case 'info':
      return InformationCircleIcon
    case 'success':
      return CheckCircleIcon
    case 'warning':
    default:
      return ExclamationTriangleIcon
  }
}

const getIconContainerClass = () => {
  switch (props.type) {
    case 'danger':
      return 'flex items-center justify-center w-10 h-10 bg-red-100 rounded-full'
    case 'info':
      return 'flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full'
    case 'success':
      return 'flex items-center justify-center w-10 h-10 bg-green-100 rounded-full'
    case 'warning':
    default:
      return 'flex items-center justify-center w-10 h-10 bg-yellow-100 rounded-full'
  }
}

const getIconClass = () => {
  switch (props.type) {
    case 'danger':
      return 'text-red-600'
    case 'info':
      return 'text-blue-600'
    case 'success':
      return 'text-green-600'
    case 'warning':
    default:
      return 'text-yellow-600'
  }
}

const getConfirmButtonClass = () => {
  const baseClass = 'text-white focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed'
  
  switch (props.type) {
    case 'danger':
      return `${baseClass} bg-red-600 hover:bg-red-700 focus:ring-red-500`
    case 'info':
      return `${baseClass} bg-blue-600 hover:bg-blue-700 focus:ring-blue-500`
    case 'success':
      return `${baseClass} bg-green-600 hover:bg-green-700 focus:ring-green-500`
    case 'warning':
    default:
      return `${baseClass} bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500`
  }
}

const handleConfirm = () => {
  emit('confirm')
}

const handleCancel = () => {
  emit('cancel')
  emit('close')
}

const handleBackdropClick = () => {
  if (props.closeOnBackdrop && !props.loading) {
    handleCancel()
  }
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active,
.modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from,
.modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active,
.modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from,
.modal-content-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(-20px);
}
</style>
