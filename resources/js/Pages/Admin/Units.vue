<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Birimler</h1>
              <p class="mt-1 text-sm text-gray-600">Ürün birimlerini yönetin</p>
            </div>
            <button
              @click="openCreateModal"
              class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
            >
              <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Yeni Birim
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Birim adı, kısaltma veya açıklama..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadUnits"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option value="1">Aktif</option>
                <option value="0">Pasif</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadUnits"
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
                @change="loadUnits"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Oluşturma Tarihi</option>
                <option value="name">Ad</option>
                <option value="abbreviation">Kısaltma</option>
                <option value="type">Tür</option>
                <option value="conversion_factor">Çevrim Faktörü</option>
                <option value="is_active">Durum</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Yönü</label>
              <select
                v-model="filters.sortOrder"
                @change="loadUnits"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="asc">A-Z / Küçük-Büyük</option>
                <option value="desc">Z-A / Büyük-Küçük</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Units Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Loading -->
        <LoadingSpinner
          v-if="loading"
          :show="loading"
          overlay
          message="Birimler yükleniyor..."
        />

        <!-- Table -->
        <div v-else class="overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Birim
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Tür
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Temel Birim
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Durum
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Oluşturan
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    İşlemler
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-if="units.data && units.data.length === 0">
                  <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                      <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                      </svg>
                      <p class="text-lg font-medium">Hiç birim bulunamadı</p>
                      <p class="text-sm text-gray-400 mt-1">İlk biriminizi oluşturmak için "Yeni Birim" butonunu kullanın</p>
                    </div>
                  </td>
                </tr>
                <tr
                  v-for="unit in units.data"
                  :key="unit.id"
                  class="hover:bg-gray-50 transition-colors"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                          <span class="text-sm font-bold text-blue-600">{{ unit.abbreviation }}</span>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ unit.name }}</div>
                        <div v-if="unit.description" class="text-sm text-gray-500">{{ unit.description }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span v-if="unit.type" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                      {{ getUnitTypeLabel(unit.type) }}
                    </span>
                    <span v-else class="text-gray-400 text-sm">-</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div v-if="unit.base_unit" class="text-sm">
                      <div class="text-gray-900">{{ unit.base_unit.name }}</div>
                      <div v-if="unit.conversion_factor" class="text-gray-500">
                        1 {{ unit.abbreviation }} = {{ unit.conversion_factor }} {{ unit.base_unit.abbreviation }}
                      </div>
                    </div>
                    <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Temel Birim
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      :class="[
                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                        unit.is_active
                          ? 'bg-green-100 text-green-800'
                          : 'bg-red-100 text-red-800'
                      ]"
                    >
                      {{ unit.is_active ? 'Aktif' : 'Pasif' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <div v-if="unit.created_by">
                      <div>{{ unit.created_by.name }}</div>
                      <div class="text-xs">{{ formatDate(unit.created_at) }}</div>
                    </div>
                    <span v-else>-</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button
                        @click="viewUnit(unit)"
                        class="text-blue-600 hover:text-blue-900 p-1 rounded"
                        title="Görüntüle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </button>
                      <button
                        @click="editUnit(unit)"
                        class="text-yellow-600 hover:text-yellow-900 p-1 rounded"
                        title="Düzenle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                      </button>
                      <button
                        @click="deleteUnit(unit)"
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
          <div v-if="units.data && units.data.length > 0">
            <Pagination
              :current-page="units.page"
              :total-pages="units.totalPages"
              :total="units.total"
              :per-page="units.limit"
              @page-changed="changePage"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <UnitModal
      :show="showCreateModal || showEditModal"
      :unit="selectedUnit"
      :is-edit="showEditModal"
      :base-units="baseUnits"
      @close="closeModal"
      @saved="handleUnitSaved"
      @error="handleUnitError"
    />

    <!-- Detail Modal -->
    <UnitDetailModal
      :show="showDetailModal"
      :unit="selectedUnit"
      @close="showDetailModal = false"
      @edit="editUnit"
      @delete="deleteUnit"
    />

    <!-- Delete Confirmation -->
    <ConfirmModal
      :show="showDeleteModal"
      :message="`Bu birimi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Birim Sil'"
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
import UnitModal from '@/Components/Admin/Units/UnitModal.vue'
import UnitDetailModal from '@/Components/Admin/Units/UnitDetailModal.vue'

// Reactive state
const loading = ref(false)
const units = ref({ data: [], total: 0, page: 1, totalPages: 1, limit: 10 })
const baseUnits = ref([])

// Modals
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const showDeleteModal = ref(false)
const selectedUnit = ref(null)
const deleteLoading = ref(false)
const isEdit = ref(false)

// Toast reference
const toaster = ref(null)

// Filters
const filters = reactive({
  search: '',
  status: '',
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
    loadUnits()
  }, 500)
}

// Unit type labels mapping
const unitTypeLabels = {
  'adet': 'Adet',
  'ağırlık': 'Ağırlık',
  'hacim': 'Hacim',
  'uzunluk': 'Uzunluk',
  'alan': 'Alan',
  'paket': 'Paket',
  'koli': 'Koli',
  'düzine': 'Düzine',
  'kutu': 'Kutu',
  'set': 'Set',
  'diğer': 'Diğer'
}

// Methods
const loadUnits = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== '') {
        params.append(key, value)
      }
    })

    const response = await fetch(`/admin/units?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (!response.ok) {
      throw new Error('Failed to load units')
    }

    const data = await response.json()
    units.value = data
  } catch (error) {
    console.error('Error loading units:', error)
    toaster.value?.error('Birimler yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const loadBaseUnits = async () => {
  try {
    const response = await fetch('/admin/units/base-units', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (!response.ok) {
      throw new Error('Failed to load base units')
    }

    const data = await response.json()
    baseUnits.value = data.data || []
  } catch (error) {
    console.error('Error loading base units:', error)
  }
}

const changePage = (page) => {
  filters.page = page
  loadUnits()
}

const viewUnit = (unit) => {
  selectedUnit.value = unit
  showDetailModal.value = true
}

const openCreateModal = () => {
  selectedUnit.value = null
  isEdit.value = false
  showCreateModal.value = true
}

const editUnit = (unit) => {
  selectedUnit.value = unit
  showDetailModal.value = false
  isEdit.value = true
  showEditModal.value = true
}

const deleteUnit = (unit) => {
  selectedUnit.value = unit
  showDetailModal.value = false
  showDeleteModal.value = true
}

const confirmDelete = async () => {
  if (!selectedUnit.value) return

  deleteLoading.value = true
  try {
    const response = await fetch(`/admin/units/${selectedUnit.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      const errorData = await response.json()
      throw new Error(errorData.message || 'Silme işlemi başarısız')
    }

    toaster.value?.success('Birim başarıyla silindi')
    showDeleteModal.value = false
    selectedUnit.value = null
    loadUnits()
  } catch (error) {
    console.error('Error deleting unit:', error)
    toaster.value?.error(error.message || 'Birim silinirken bir hata oluştu')
  } finally {
    deleteLoading.value = false
  }
}

const closeModal = () => {
  showCreateModal.value = false
  showEditModal.value = false
  selectedUnit.value = null
  isEdit.value = false
}

const handleUnitSaved = (savedUnit) => {
  closeModal()
  loadUnits()
  loadBaseUnits()
  
  // Toaster mesajı göster
  if (savedUnit) {
    toaster.value?.success(`${savedUnit.name} (${savedUnit.abbreviation}) başarıyla ${isEdit.value ? 'güncellendi' : 'oluşturuldu'}`)
  }
}

const handleUnitError = (errorMessage) => {
  // Hata mesajını toaster ile göster
  toaster.value?.error(errorMessage || 'Birim işlemi sırasında bir hata oluştu')
}

const getUnitTypeLabel = (type) => {
  return unitTypeLabels[type] || type
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Lifecycle
onMounted(() => {
  loadUnits()
  loadBaseUnits()
})
</script>
