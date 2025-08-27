<template>
  <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
      <!-- Header -->
      <div class="flex justify-between items-center pb-3 border-b">
        <h3 class="text-lg font-semibold text-gray-900">Dosya Yükle</h3>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Form -->
      <form @submit.prevent="uploadFile" class="mt-6">
        <!-- File Upload -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-2">Dosya Seçin</label>
          <div 
            @drop="onDrop"
            @dragover.prevent
            @dragenter.prevent
            :class="{'border-blue-500 bg-blue-50': isDragging}"
            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center transition-colors"
          >
            <input
              ref="fileInput"
              type="file"
              @change="onFileSelect"
              class="hidden"
              accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.7z,.jpg,.jpeg,.png,.gif,.txt,.csv"
            />
            
            <div v-if="!selectedFile">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
              </svg>
              <p class="mt-2 text-sm text-gray-600">
                Dosyayı sürükleyip bırakın veya 
                <button type="button" @click="$refs.fileInput.click()" class="text-blue-600 hover:text-blue-700 font-medium">
                  buraya tıklayın
                </button>
              </p>
              <p class="text-xs text-gray-500 mt-1">PDF, DOC, XLS, PPT, ZIP, Resim dosyaları desteklenir</p>
            </div>
            
            <div v-else class="flex items-center justify-center gap-3">
              <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                </div>
              </div>
              <div class="flex-1 text-left">
                <p class="text-sm font-medium text-gray-900">{{ selectedFile.name }}</p>
                <p class="text-xs text-gray-500">{{ formatFileSize(selectedFile.size) }}</p>
              </div>
              <button 
                type="button" 
                @click="removeFile" 
                class="text-gray-400 hover:text-red-600"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Title -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Başlık *</label>
          <input
            v-model="form.title"
            type="text"
            required
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Dosya başlığı"
          />
        </div>

        <!-- Description -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
          <textarea
            v-model="form.description"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Dosya açıklaması"
          ></textarea>
        </div>

        <!-- Category -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
          <select
            v-model="form.category"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Kategori Seçin</option>
            <option value="catalog">Katalog</option>
            <option value="manual">Kullanım Kılavuzu</option>
            <option value="price_list">Fiyat Listesi</option>
            <option value="other">Diğer</option>
          </select>
        </div>

        <!-- Options -->
        <div class="mb-6 space-y-3">
          <div class="flex items-center">
            <input
              v-model="form.is_public"
              type="checkbox"
              id="is_public"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="is_public" class="ml-2 block text-sm text-gray-700">
              Herkese açık dosya (Genel kullanıcılar indirebilir)
            </label>
          </div>
          
          <div class="flex items-center">
            <input
              v-model="form.show_in_header"
              type="checkbox"
              id="show_in_header"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="show_in_header" class="ml-2 block text-sm text-gray-700">
              Header bölümünde göster
            </label>
          </div>
        </div>

        <!-- Order -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-2">Sıra</label>
          <input
            v-model.number="form.order"
            type="number"
            min="0"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Gösterim sırası (0 = en üstte)"
          />
        </div>

        <!-- Loading state -->
        <div v-if="uploading" class="mb-4">
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" :style="`width: ${uploadProgress}%`"></div>
          </div>
          <p class="text-sm text-gray-600 mt-1">Yükleniyor... %{{ uploadProgress }}</p>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-3 border-t">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors"
            :disabled="uploading"
          >
            İptal
          </button>
          <button
            type="submit"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors disabled:opacity-50"
            :disabled="!selectedFile || !form.title || uploading"
          >
            {{ uploading ? 'Yükleniyor...' : 'Yükle' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'

const emit = defineEmits(['close', 'uploaded'])

// Form data
const form = ref({
  title: '',
  description: '',
  category: '',
  is_public: true,
  show_in_header: false,
  order: 1,
  file: null
})

const loading = ref(false)
const isDragOver = ref(false)
const uploadProgress = ref(0)

// Form validation
const isValid = computed(() => {
  return form.value.title.trim() && 
         form.value.category && 
         form.value.file &&
         form.value.order > 0
})

// Category options
const categoryOptions = [
  { value: 'catalog', label: 'Katalog' },
  { value: 'manual', label: 'Kullanım Kılavuzu' },
  { value: 'price_list', label: 'Fiyat Listesi' },
  { value: 'other', label: 'Diğer' }
]

// File handling
const handleFileSelect = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.value.file = file
    
    // Auto-generate title from filename if empty
    if (!form.value.title.trim()) {
      form.value.title = file.name.replace(/\.[^/.]+$/, '')
    }
  }
}

const handleDrop = (event) => {
  event.preventDefault()
  isDragOver.value = false
  
  const files = event.dataTransfer.files
  if (files.length > 0) {
    form.value.file = files[0]
    
    // Auto-generate title from filename if empty
    if (!form.value.title.trim()) {
      form.value.title = files[0].name.replace(/\.[^/.]+$/, '')
    }
  }
}

const handleDragOver = (event) => {
  event.preventDefault()
  isDragOver.value = true
}

const handleDragLeave = (event) => {
  event.preventDefault()
  isDragOver.value = false
}

// Upload file
const uploadFile = () => {
  if (!isValid.value) return

  loading.value = true
  uploadProgress.value = 0

  // Create FormData
  const formData = new FormData()
  formData.append('title', form.value.title)
  formData.append('description', form.value.description)
  formData.append('category', form.value.category)
  formData.append('is_public', form.value.is_public ? '1' : '0')
  formData.append('show_in_header', form.value.show_in_header ? '1' : '0')
  formData.append('order', form.value.order)
  formData.append('file', form.value.file)

  router.post('/downloadable-files', formData, {
    preserveScroll: true,
    forceFormData: true,
    onProgress: (progress) => {
      uploadProgress.value = Math.round(progress.percentage || 0)
    },
    onSuccess: (page) => {
      loading.value = false
      
      emit('uploaded', page.props.file || form.value)
      emit('close')
      
      // Reset form
      form.value = {
        title: '',
        description: '',
        category: '',
        is_public: true,
        show_in_header: false,
        order: 1,
        file: null
      }
      
      // Show success message
      window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message: 'Dosya başarıyla yüklendi', type: 'success' }
      }))
    },
    onError: (errors) => {
      loading.value = false
      console.error('Upload error:', errors)
      
      // Show error message
      const errorMessage = Object.values(errors)[0] || 'Yükleme sırasında bir hata oluştu'
      window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message: errorMessage, type: 'error' }
      }))
    }
  })
}

// Close modal
const closeModal = () => {
  emit('close')
}

// Handle outside click
const handleOutsideClick = (event) => {
  if (event.target === event.currentTarget) {
    closeModal()
  }
}

// Format file size
const formatFileSize = (bytes) => {
  if (!bytes) return '0 B'
  const k = 1024
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}
</script>
