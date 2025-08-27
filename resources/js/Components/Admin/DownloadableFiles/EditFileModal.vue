<template>
  <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
      <!-- Header -->
      <div class="flex justify-between items-center pb-3 border-b">
        <h3 class="text-lg font-semibold text-gray-900">Dosya Düzenle</h3>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Current File Info -->
      <div class="mt-6 mb-6 p-4 bg-gray-50 rounded-lg">
        <div class="flex items-center gap-3">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
          </div>
          <div class="flex-1">
            <p class="text-sm font-medium text-gray-900">{{ file.original_file_name }}</p>
            <p class="text-xs text-gray-500">{{ formatFileSize(file.file_size) }} • {{ file.download_count }} indirme</p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <form @submit.prevent="updateFile" class="space-y-4">
        <!-- Title -->
        <div>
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
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
          <textarea
            v-model="form.description"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Dosya açıklaması"
          ></textarea>
        </div>

        <!-- Category -->
        <div>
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
        <div class="space-y-3">
          <div class="flex items-center">
            <input
              v-model="form.is_public"
              type="checkbox"
              id="edit_is_public"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="edit_is_public" class="ml-2 block text-sm text-gray-700">
              Herkese açık dosya (Genel kullanıcılar indirebilir)
            </label>
          </div>
          
          <div class="flex items-center">
            <input
              v-model="form.show_in_header"
              type="checkbox"
              id="edit_show_in_header"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="edit_show_in_header" class="ml-2 block text-sm text-gray-700">
              Header bölümünde göster
            </label>
          </div>
        </div>

        <!-- Order -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sıra</label>
          <input
            v-model.number="form.order"
            type="number"
            min="0"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Gösterim sırası (0 = en üstte)"
          />
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-3 border-t">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors"
            :disabled="updating"
          >
            İptal
          </button>
          <button
            type="submit"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors disabled:opacity-50"
            :disabled="!form.title || updating"
          >
            {{ updating ? 'Güncelleniyor...' : 'Güncelle' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  file: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['close', 'updated'])

// Form data
const form = ref({
  title: '',
  description: '',
  category: '',
  is_public: false,
  show_in_header: false,
  order: 1
})

const loading = ref(false)

// Initialize form
onMounted(() => {
  if (props.file) {
    form.value = {
      title: props.file.title || '',
      description: props.file.description || '',
      category: props.file.category || '',
      is_public: props.file.is_public || false,
      show_in_header: props.file.show_in_header || false,
      order: props.file.order || 1
    }
  }
})

// Watch for file changes
watch(() => props.file, (newFile) => {
  if (newFile) {
    form.value = {
      title: newFile.title || '',
      description: newFile.description || '',
      category: newFile.category || '',
      is_public: newFile.is_public || false,
      show_in_header: newFile.show_in_header || false,
      order: newFile.order || 1
    }
  }
})

// Form validation
const isValid = computed(() => {
  return form.value.title.trim() && 
         form.value.category && 
         form.value.order > 0
})

// Category options
const categoryOptions = [
  { value: 'catalog', label: 'Katalog' },
  { value: 'manual', label: 'Kullanım Kılavuzu' },
  { value: 'price_list', label: 'Fiyat Listesi' },
  { value: 'other', label: 'Diğer' }
]

// Update file
const updateFile = () => {
  if (!isValid.value || !props.file) return

  loading.value = true

  router.put(`/downloadable-files/${props.file.id}`, form.value, {
    preserveScroll: true,
    onSuccess: (page) => {
      loading.value = false
      emit('updated', page.props.file || form.value)
      emit('close')
      
      // Show success message
      window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message: 'Dosya başarıyla güncellendi', type: 'success' }
      }))
    },
    onError: (errors) => {
      loading.value = false
      console.error('Update error:', errors)
      
      // Show error message
      const errorMessage = Object.values(errors)[0] || 'Güncelleme sırasında bir hata oluştu'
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
</script>
