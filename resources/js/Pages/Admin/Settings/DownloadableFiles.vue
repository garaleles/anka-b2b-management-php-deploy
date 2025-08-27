<template>
  <AdminLayout>
    <Head title="İndirilebilir Dosyalar" />
    
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          
          <!-- Header -->
          <div class="p-6 border-b border-gray-200 bg-white">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
              <div>
                <h1 class="text-2xl font-bold text-gray-900">İndirilebilir Dosyalar</h1>
                <p class="mt-1 text-sm text-gray-600">Müşterilerinizin indirebileceği dosyaları yönetin</p>
              </div>
              <button
                @click="showUploadModal = true"
                class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Dosya Yükle
              </button>
            </div>
          </div>

          <!-- Filters -->
          <div class="p-6 border-b bg-gray-50">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select 
                  v-model="selectedCategory" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="">Tüm Kategoriler</option>
                  <option value="catalog">Katalog</option>
                  <option value="manual">Kullanım Kılavuzu</option>
                  <option value="price_list">Fiyat Listesi</option>
                  <option value="other">Diğer</option>
                </select>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Dosya adı ara..."
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loading" class="p-12 text-center">
            <LoadingSpinner />
          </div>

          <!-- Files Grid -->
          <div v-else-if="filteredFiles.length > 0" class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div
                v-for="file in filteredFiles"
                :key="file.id"
                class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow"
              >
                <div class="p-6">
                  <!-- File Info -->
                  <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                      <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ file.title }}</h3>
                      <p class="text-sm text-gray-600 mb-2">{{ file.description }}</p>
                      <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                          {{ getCategoryLabel(file.category) }}
                        </span>
                        <span>{{ formatFileSize(file.file_size) }}</span>
                        <span>{{ file.download_count }} indirme</span>
                      </div>
                    </div>
                  </div>

                  <!-- File Status -->
                  <div class="flex items-center gap-2 mb-4">
                    <span
                      :class="[
                        'px-2 py-1 text-xs rounded-full',
                        file.is_public 
                          ? 'bg-green-100 text-green-800' 
                          : 'bg-yellow-100 text-yellow-800'
                      ]"
                    >
                      {{ file.is_public ? 'Herkese Açık' : 'Sadece Üyeler' }}
                    </span>
                    <span
                      v-if="file.show_in_header"
                      class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded-full"
                    >
                      Header'da Göster
                    </span>
                  </div>

                  <!-- Actions -->
                  <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                    <!-- View/Download -->
                    <button
                      @click="downloadFile(file)"
                      class="flex items-center gap-1 px-3 py-1.5 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-md transition-colors"
                      title="İndir"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                      İndir
                    </button>

                    <!-- Edit -->
                    <button
                      @click="editFile(file)"
                      class="flex items-center gap-1 px-3 py-1.5 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-md transition-colors"
                      title="Düzenle"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                      Düzenle
                    </button>

                    <!-- Delete -->
                    <button
                      @click="confirmDelete(file)"
                      class="flex items-center gap-1 px-3 py-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-md transition-colors"
                      title="Sil"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      Sil
                    </button>

                    <!-- Toggles -->
                    <div class="flex items-center gap-1 ml-auto">
                      <button
                        @click="togglePublic(file)"
                        :class="[
                          'p-1.5 rounded-md transition-colors',
                          file.is_public
                            ? 'text-green-600 hover:text-green-800 hover:bg-green-50'
                            : 'text-gray-400 hover:text-gray-600 hover:bg-gray-50'
                        ]"
                        title="Herkese Açık"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                      </button>

                      <button
                        @click="toggleHeader(file)"
                        :class="[
                          'p-1.5 rounded-md transition-colors',
                          file.show_in_header
                            ? 'text-purple-600 hover:text-purple-800 hover:bg-purple-50'
                            : 'text-gray-400 hover:text-gray-600 hover:bg-gray-50'
                        ]"
                        title="Header'da Göster"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0l1 16h8l1-16"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M34 40h10v-4a6 6 0 00-10.712-3.714M34 40H14m20 0v-4a9.971 9.971 0 00-.712-3.714M14 40H4v-4a6 6 0 0110.713-3.714M14 40v-4c0-1.313.253-2.566.713-3.714m0 0A10.003 10.003 0 0124 26c4.21 0 7.813 2.602 9.288 6.286"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Dosya bulunamadı</h3>
            <p class="mt-1 text-sm text-gray-500">Arama kriterlerinize uygun dosya bulunmuyor.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals -->
    <UploadFileModal
      v-if="showUploadModal"
      @close="showUploadModal = false"
      @uploaded="handleFileUploaded"
    />

    <EditFileModal
      v-if="showEditModal && editingFile"
      :file="editingFile"
      @close="showEditModal = false"
      @updated="handleFileUpdated"
    />

    <ConfirmModal
      v-if="showConfirmModal && deletingFile"
      :title="'Dosyayı Sil'"
      :message="`${deletingFile.title} dosyasını silmek istediğinizden emin misiniz?`"
      @confirm="handleDelete"
      @cancel="showConfirmModal = false"
    />

    <Toaster />
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import UploadFileModal from '@/Components/Admin/DownloadableFiles/UploadFileModal.vue'
import EditFileModal from '@/Components/Admin/DownloadableFiles/EditFileModal.vue'
import Toaster from '@/Components/Toaster.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'

// Props from Inertia
const props = defineProps({
    files: {
        type: Array,
        default: () => []
    }
})

// Component State
const files = ref([])
const loading = ref(false)
const selectedCategory = ref('')
const searchQuery = ref('')
const showUploadModal = ref(false)
const showEditModal = ref(false)
const editingFile = ref(null)
const showConfirmModal = ref(false)
const deletingFile = ref(null)

// Initialize files from props
onMounted(() => {
    files.value = props.files || []
})

// Computed Properties
const filteredFiles = computed(() => {
    let filtered = files.value

    if (selectedCategory.value) {
        filtered = filtered.filter(file => file.category === selectedCategory.value)
    }

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        filtered = filtered.filter(file => 
            file.title.toLowerCase().includes(query) ||
            file.description.toLowerCase().includes(query)
        )
    }

    return filtered.sort((a, b) => {
        if (a.order !== b.order) {
            return a.order - b.order
        }
        return new Date(b.created_at) - new Date(a.created_at)
    })
})

// Helper Functions
const getCategoryLabel = (category) => {
    const labels = {
        catalog: 'Katalog',
        manual: 'Kullanım Kılavuzu',
        price_list: 'Fiyat Listesi',
        other: 'Diğer'
    }
    return labels[category] || category
}

const formatFileSize = (bytes) => {
    if (!bytes) return '0 B'
    const k = 1024
    const sizes = ['B', 'KB', 'MB', 'GB']
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

// Actions
const downloadFile = (file) => {
    window.location.href = `/downloadable-files/${file.id}/download`
}

const editFile = (file) => {
    editingFile.value = file
    showEditModal.value = true
}

const confirmDelete = (file) => {
    deletingFile.value = file
    showConfirmModal.value = true
}

const togglePublic = (file) => {
    router.patch(`/downloadable-files/${file.id}/toggle-public`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            file.is_public = !file.is_public
            // Show success message
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Dosya durumu güncellendi', type: 'success' }
            }))
        },
        onError: () => {
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Bir hata oluştu', type: 'error' }
            }))
        }
    })
}

const toggleHeader = (file) => {
    router.patch(`/downloadable-files/${file.id}/toggle-header`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            file.show_in_header = !file.show_in_header
            // Show success message
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Header durumu güncellendi', type: 'success' }
            }))
        },
        onError: () => {
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Bir hata oluştu', type: 'error' }
            }))
        }
    })
}

const handleDelete = () => {
    if (!deletingFile.value) return

    router.delete(`/downloadable-files/${deletingFile.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            // Remove from local array
            const index = files.value.findIndex(f => f.id === deletingFile.value.id)
            if (index > -1) {
                files.value.splice(index, 1)
            }
            
            showConfirmModal.value = false
            deletingFile.value = null
            
            // Show success message
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Dosya başarıyla silindi', type: 'success' }
            }))
        },
        onError: () => {
            window.dispatchEvent(new CustomEvent('show-toast', {
                detail: { message: 'Dosya silinirken bir hata oluştu', type: 'error' }
            }))
        }
    })
}

const handleFileUploaded = (newFile) => {
    files.value.unshift(newFile)
    showUploadModal.value = false
    
    // Show success message
    window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message: 'Dosya başarıyla yüklendi', type: 'success' }
    }))
}

const handleFileUpdated = (updatedFile) => {
    const index = files.value.findIndex(f => f.id === updatedFile.id)
    if (index > -1) {
        files.value[index] = updatedFile
    }
    
    showEditModal.value = false
    editingFile.value = null
    
    // Show success message
    window.dispatchEvent(new CustomEvent('show-toast', {
        detail: { message: 'Dosya başarıyla güncellendi', type: 'success' }
    }))
}
</script>
