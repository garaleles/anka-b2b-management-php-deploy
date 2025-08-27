<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Markalar</h1>
              <p class="mt-1 text-sm text-gray-600">Marka bilgilerini yönetin</p>
            </div>
            <button
              @click="openCreateModal"
              class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
            >
              <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Yeni Marka
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 2xl:grid-cols-8 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Marka adı veya açıklama..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadBrands"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option value="1">Aktif</option>
                <option value="0">Pasif</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Ülke</label>
              <input
                v-model="filters.country"
                type="text"
                placeholder="Ülke adı..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadBrands"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Alanı</label>
              <select
                v-model="filters.sortBy"
                @change="loadBrands"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Oluşturma Tarihi</option>
                <option value="name">Marka Adı</option>
                <option value="country">Ülke</option>
                <option value="order">Sıra</option>
                <option value="is_active">Durum</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Yönü</label>
              <select
                v-model="filters.sortOrder"
                @change="loadBrands"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="asc">A-Z / Küçük-Büyük</option>
                <option value="desc">Z-A / Büyük-Küçük</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Brands Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Loading -->
        <LoadingSpinner
          v-if="loading"
          :show="loading"
          overlay
          message="Markalar yükleniyor..."
        />

        <!-- Table -->
        <div v-else class="overflow-hidden">
          <div class="overflow-x-auto min-w-full">
            <table class="min-w-full divide-y divide-gray-200 w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">
                    Marka
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    Ülke
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-48">
                    Website
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    Ürün Sayısı
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">
                    Durum
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">
                    Oluşturan
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    İşlemler
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-if="!brands?.data || brands.data.length === 0">
                  <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                    Hiç marka bulunamadı
                  </td>
                </tr>
                <tr v-for="brand in (brands?.data || [])" :key="brand?.id || Math.random()" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10">
                        <img
                          v-if="brand.logo?.url"
                          class="h-10 w-10 rounded-lg object-contain border border-gray-300 bg-gray-50"
                          :src="brand.logo.url"
                          :alt="brand.name + ' logosu'"
                        />
                        <div
                          v-else
                          class="h-10 w-10 rounded-lg bg-gray-200 flex items-center justify-center"
                        >
                          <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                          </svg>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ brand.name }}</div>
                        <div v-if="brand.description" class="text-sm text-gray-500 truncate max-w-sm">
                          {{ brand.description.substring(0, 80) }}{{ brand.description.length > 80 ? '...' : '' }}
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ brand.country || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a
                      v-if="brand.website"
                      :href="brand.website"
                      target="_blank"
                      class="text-blue-600 hover:text-blue-900 flex items-center"
                    >
                      <span class="truncate max-w-sm">{{ brand.website }}</span>
                      <svg class="ml-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                      </svg>
                    </a>
                    <span v-else class="text-gray-500">-</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                      {{ brand.products_count || 0 }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="[
                        brand.is_active
                          ? 'bg-green-100 text-green-800'
                          : 'bg-red-100 text-red-800'
                      ]"
                    >
                      {{ brand.is_active ? 'Aktif' : 'Pasif' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <div v-if="brand.created_by">
                      <div>{{ brand.created_by.name }}</div>
                      <div class="text-xs">{{ formatDate(brand.created_at) }}</div>
                    </div>
                    <span v-else>-</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button
                        @click="viewBrand(brand)"
                        class="text-blue-600 hover:text-blue-900 p-1 rounded"
                        title="Görüntüle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </button>
                      <button
                        @click="editBrand(brand)"
                        class="text-yellow-600 hover:text-yellow-900 p-1 rounded"
                        title="Düzenle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                      </button>
                      <button
                        @click="toggleBrandStatus(brand)"
                        class="p-1 rounded"
                        :class="[
                          brand.is_active 
                            ? 'text-orange-600 hover:text-orange-900' 
                            : 'text-green-600 hover:text-green-900'
                        ]"
                        :title="brand.is_active ? 'Pasif Yap' : 'Aktif Yap'"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                        </svg>
                      </button>
                      <button
                        @click="deleteBrand(brand)"
                        class="text-red-600 hover:text-red-900 p-1 rounded"
                        title="Sil"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <Pagination
            v-if="brands.data && brands.data.length > 0"
            :current-page="brands.page"
            :total-pages="brands.totalPages"
            :total="brands.total"
            :per-page="brands.limit"
            @page-changed="changePage"
            class="border-t border-gray-200"
          />
        </div>
      </div>
    </div>

    <!-- Modals -->
    <BrandModal
      :show="showCreateModal || showEditModal"
      :brand="selectedBrand"
      :is-edit="isEdit"
      @close="closeModals"
      @saved="handleBrandSaved"
      @error="handleBrandError"
    />

    <BrandDetailModal
      :show="showDetailModal"
      :brand="selectedBrand"
      @close="showDetailModal = false"
      @edit="editBrand"
      @delete="deleteBrand"
      @toggle-status="toggleBrandStatus"
    />

    <ConfirmModal
      :show="showDeleteModal"
      :message="`'${selectedBrand?.name}' markasını silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Marka Sil'"
      type="danger"
      :loading="deleteLoading"
      @confirm="confirmDelete"
      @cancel="showDeleteModal = false"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted, nextTick } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import BrandModal from '@/Components/Admin/Brands/BrandModal.vue'
import BrandDetailModal from '@/Components/Admin/Brands/BrandDetailModal.vue'

// Reactive state
const loading = ref(false)
const brands = ref({ 
  data: [], 
  total: 0, 
  page: 1, 
  totalPages: 1, 
  limit: 10 
})

// Modals
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const showDeleteModal = ref(false)
const selectedBrand = ref(null)
const deleteLoading = ref(false)
const isEdit = ref(false)

// Toast reference
const toaster = ref(null)

// Filters
const filters = reactive({
  search: '',
  status: '',
  country: '',
  page: 1,
  limit: 10,
  sortBy: 'created_at',
  sortOrder: 'desc'
})

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadBrands()
  }, 500)
}

// Methods
const loadBrands = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== '') {
        params.append(key, value)
      }
    })

    const response = await fetch(`/admin/brands?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (!response.ok) {
      throw new Error('Failed to load brands')
    }

    const data = await response.json()
    
    // Data validation
    if (data && typeof data === 'object') {
      brands.value = {
        data: Array.isArray(data.data) ? data.data : [],
        total: data.total || 0,
        page: data.page || 1,
        totalPages: data.totalPages || 1,
        limit: data.limit || 10
      }
    } else {
      throw new Error('Invalid response format')
    }
  } catch (error) {
    console.error('Error loading brands:', error)
    toaster.value?.error('Markalar yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const changePage = (page) => {
  filters.page = page
  loadBrands()
}

const viewBrand = (brand) => {
  selectedBrand.value = brand
  showDetailModal.value = true
}

const openCreateModal = () => {
  selectedBrand.value = null
  isEdit.value = false
  showCreateModal.value = true
}

const editBrand = (brand) => {
  selectedBrand.value = brand
  showDetailModal.value = false
  isEdit.value = true
  showEditModal.value = true
}

const deleteBrand = (brand) => {
  selectedBrand.value = brand
  showDetailModal.value = false
  showDeleteModal.value = true
}

const toggleBrandStatus = async (brand) => {
  if (!brand || !brand.id) {
    toaster.value?.error('Geçersiz marka verisi')
    return
  }

  try {
    const response = await fetch(`/admin/brands/${brand.id}/toggle-active`, {
      method: 'PATCH',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}))
      throw new Error(errorData.message || 'Status toggle failed')
    }

    const data = await response.json()
    
    if (!data || !data.data) {
      throw new Error('Geçersiz sunucu yanıtı')
    }
    
    // Update local data
    const index = brands.value.data.findIndex(b => b.id === brand.id)
    if (index !== -1) {
      brands.value.data[index].is_active = data.data.is_active
    }
    
    // Update selected brand if it's the same
    if (selectedBrand.value?.id === brand.id) {
      selectedBrand.value.is_active = data.data.is_active
    }

    toaster.value?.success(data.message || `${brand.name} markası ${data.data.is_active ? 'aktif' : 'pasif'} yapıldı`)
  } catch (error) {
    console.error('Error toggling brand status:', error)
    toaster.value?.error(error.message || 'Durum değiştirilirken bir hata oluştu')
  }
}

const confirmDelete = async () => {
  if (!selectedBrand.value) return

  deleteLoading.value = true
  try {
    const response = await fetch(`/admin/brands/${selectedBrand.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      const errorData = await response.json()
      throw new Error(errorData.message || 'Delete failed')
    }

    // Remove from local data
    brands.value.data = brands.value.data.filter(b => b.id !== selectedBrand.value.id)
    brands.value.total -= 1

    toaster.value?.success(`${selectedBrand.value.name} markası başarıyla silindi`)
    
    showDeleteModal.value = false
    selectedBrand.value = null

    // Reload if current page is empty
    if (brands.value.data.length === 0 && filters.page > 1) {
      filters.page -= 1
      loadBrands()
    }
  } catch (error) {
    console.error('Error deleting brand:', error)
    toaster.value?.error(error.message || 'Marka silinirken bir hata oluştu')
  } finally {
    deleteLoading.value = false
  }
}

const closeModals = () => {
  showCreateModal.value = false
  showEditModal.value = false
  selectedBrand.value = null
}

const handleBrandSaved = (savedBrand) => {
  if (!savedBrand || !savedBrand.id) {
    console.error('Invalid brand data received:', savedBrand)
    toaster.value?.error('Geçersiz marka verisi alındı')
    return
  }

  if (isEdit.value) {
    // Update existing brand
    const index = brands.value.data.findIndex(b => b.id === savedBrand.id)
    if (index !== -1) {
      brands.value.data[index] = savedBrand
    }
    toaster.value?.success(`${savedBrand.name} markası başarıyla güncellendi`)
  } else {
    // Add new brand to beginning
    brands.value.data.unshift(savedBrand)
    brands.value.total += 1
    toaster.value?.success(`${savedBrand.name} markası başarıyla oluşturuldu`)
  }

  // Modal'ı kapat
  closeModals()
}

const handleBrandError = (error) => {
  toaster.value?.error(error.message || 'Bir hata oluştu')
}

// Helper methods
const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR')
}

// Initialize
onMounted(() => {
  loadBrands()
})
</script>
