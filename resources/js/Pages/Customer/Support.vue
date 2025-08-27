<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="min-w-0">
            <h1 class="text-2xl font-bold text-gray-900">Destek Taleplerim</h1>
            <p class="mt-1 text-sm text-gray-600">Destek taleplerinizi görüntüleyin, oluşturun ve yönetin</p>
          </div>
          <button
            @click="openCreateModal"
            class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 w-full sm:w-auto"
          >
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Yeni Talep
          </button>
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
                placeholder="Başlık veya içerikte ara..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="s in statusOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Öncelik</label>
              <select
                v-model="filters.priority"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="p in priorityOptions" :key="p.value" :value="p.value">{{ p.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="filters.category"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="c in categoryOptions" :key="c.value" :value="c.value">{{ c.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadTickets"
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
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Oluşturma Tarihi</option>
                <option value="title">Başlık</option>
                <option value="priority">Öncelik</option>
                <option value="status">Durum</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Yönü</label>
              <select
                v-model="filters.sortOrder"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="desc">Yeni → Eski</option>
                <option value="asc">Eski → Yeni</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Tickets Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <LoadingSpinner
          v-if="loading"
          :show="loading"
          overlay
          message="Talepler yükleniyor..."
        />

        <div v-else class="overflow-hidden">
          <div class="overflow-x-auto min-w-full">
            <table class="min-w-full divide-y divide-gray-200 w-full table-fixed">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2 sm:w-1/3">
                    Başlık
                  </th>
                  <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-28 hidden md:table-cell">
                    Kategori
                  </th>
                  <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24 hidden sm:table-cell">
                    Öncelik
                  </th>
                  <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24 hidden lg:table-cell">
                    Durum
                  </th>
                  <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40 hidden md:table-cell">
                    Oluşturma
                  </th>
                  <th class="px-4 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    İşlemler
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-if="!tickets?.data || tickets.data.length === 0">
                  <td colspan="6" class="px-4 sm:px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                    Henüz talep bulunamadı
                  </td>
                </tr>
                <tr v-for="t in (tickets?.data || [])" :key="t?.id || Math.random()" class="hover:bg-gray-50">
                  <td class="px-4 sm:px-6 py-4 align-top">
                    <div class="flex flex-col gap-1 min-w-0">
                      <div class="text-sm font-medium text-gray-900 truncate">{{ t.title }}</div>
                      <div v-if="t.content" class="text-xs text-gray-500 truncate">{{ t.content.substring(0, 120) }}{{ (t.content?.length || 0) > 120 ? '...' : '' }}</div>
                    </div>
                  </td>
                  <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 hidden md:table-cell">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ mapCategory(t.category) }}</span>
                  </td>
                  <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="priorityBadgeClass(t.priority)">
                      {{ mapPriority(t.priority) }}
                    </span>
                  </td>
                  <td class="px-4 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="statusBadgeClass(t.status)">
                      {{ mapStatus(t.status) }}
                    </span>
                  </td>
                  <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell">
                    <div>
                      <div>{{ formatDate(t.created_at) }}</div>
                      <div v-if="t.updated_at" class="text-xs">Günc: {{ formatDate(t.updated_at) }}</div>
                    </div>
                  </td>
                  <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button @click="viewTicket(t)" class="text-blue-600 hover:text-blue-900 p-1 rounded" title="Görüntüle">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </button>
                      <button @click="editTicket(t)" class="text-yellow-600 hover:text-yellow-900 p-1 rounded" title="Düzenle">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                      </button>
                      <button v-if="isAdmin" @click="deleteTicket(t)" class="text-red-600 hover:text-red-900 p-1 rounded" title="Sil">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1 1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <Pagination
            v-if="tickets.data && tickets.data.length > 0"
            :current-page="tickets.page"
            :total-pages="tickets.totalPages"
            :total="tickets.total"
            :per-page="tickets.limit"
            @page-changed="changePage"
            class="border-t border-gray-200"
          />
        </div>
      </div>
    </div>

    <!-- Confirm Delete Modal -->
    <ConfirmModal
      :show="showDeleteModal"
      :message="`'${selectedTicket?.title}' talebini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Talep Sil'"
      type="danger"
      :loading="deleteLoading"
      @confirm="confirmDelete"
      @cancel="showDeleteModal = false"
    />

    <!-- Ticket Detail Modal -->
    <TicketDetailModal
      :show="showDetailModal"
      :ticket="selectedTicket"
      :status-options="statusMap"
      :priority-options="priorityMap"
      :category-options="categoryMapOptions"
      @close="showDetailModal = false"
    />

    <!-- Ticket Create/Edit Modal -->
    <TicketModal
      :show="showFormModal"
      :ticket="selectedTicket"
      :is-edit="isEditMode"
      :status-options="statusMap"
      :priority-options="priorityMap"
      :category-options="categoryMapOptions"
      @close="showFormModal = false"
      @saved="onTicketSaved"
      @error="onFormError"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import TicketDetailModal from '@/Components/Customer/TicketDetailModal.vue'
import TicketModal from '@/Components/Customer/TicketModal.vue'

// State
const loading = ref(false)
const tickets = ref({ data: [], total: 0, page: 1, totalPages: 1, limit: 10 })

// Auth / Role
const page = usePage()
const isAdmin = computed(() => {
  const u = page?.props?.auth?.user
  if (!u) return false
  return !!(u.is_admin === true || u.isAdmin === true || u.role === 'admin' || (Array.isArray(u.roles) && u.roles.includes('admin')))
})

// Modals & selection
const showDeleteModal = ref(false)
const selectedTicket = ref(null)
const deleteLoading = ref(false)
const showDetailModal = ref(false)
const showFormModal = ref(false)
const isEditMode = ref(false)

// Toast
const toaster = ref(null)

// Filters
const filters = reactive({
  search: '',
  status: '',
  priority: '',
  category: '',
  page: 1,
  limit: 10,
  sortBy: 'created_at',
  sortOrder: 'desc'
})

// Options (backend enum değerleriyle uyumlu)
const statusOptions = [
  { value: 'açık', label: 'Açık' },
  { value: 'işlemde', label: 'İşlemde' },
  { value: 'çözüldü', label: 'Çözüldü' },
  { value: 'kapatıldı', label: 'Kapatıldı' }
]
const priorityOptions = [
  { value: 'düşük', label: 'Düşük' },
  { value: 'normal', label: 'Normal' },
  { value: 'yüksek', label: 'Yüksek' },
  { value: 'acil', label: 'Acil' }
]
const categoryOptions = [
  { value: 'teknik', label: 'Teknik' },
  { value: 'sipariş', label: 'Sipariş' },
  { value: 'ödeme', label: 'Ödeme' },
  { value: 'iade', label: 'İade' },
  { value: 'diğer', label: 'Diğer' }
]

// Option maps for detail modal badges/labels
const statusMap = {
  'açık': { label: 'Açık', badge: 'bg-blue-100 text-blue-800' },
  'işlemde': { label: 'İşlemde', badge: 'bg-yellow-100 text-yellow-800' },
  'çözüldü': { label: 'Çözüldü', badge: 'bg-green-100 text-green-800' },
  'kapatıldı': { label: 'Kapatıldı', badge: 'bg-gray-200 text-gray-800' }
}
const priorityMap = {
  'düşük': { label: 'Düşük', badge: 'bg-green-100 text-green-800' },
  'normal': { label: 'Normal', badge: 'bg-blue-100 text-blue-800' },
  'yüksek': { label: 'Yüksek', badge: 'bg-orange-100 text-orange-800' },
  'acil': { label: 'Acil', badge: 'bg-red-100 text-red-800' }
}
const categoryMapOptions = {
  'teknik': { label: 'Teknik' },
  'sipariş': { label: 'Sipariş' },
  'ödeme': { label: 'Ödeme' },
  'iade': { label: 'İade' },
  'diğer': { label: 'Diğer' }
}

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadTickets()
  }, 500)
}

// Helpers
const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('tr-TR')
}
const mapPriority = (val) => priorityOptions.find(p => p.value === val)?.label || val || '-'
const mapCategory = (val) => categoryOptions.find(c => c.value === val)?.label || val || '-'
const mapStatus = (val) => statusOptions.find(s => s.value === val)?.label || val || '-'

const priorityBadgeClass = (val) => {
  switch (val) {
    case 'düşük': return 'bg-green-100 text-green-800'
    case 'normal': return 'bg-blue-100 text-blue-800'
    case 'yüksek': return 'bg-orange-100 text-orange-800'
    case 'acil': return 'bg-red-100 text-red-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}
const statusBadgeClass = (val) => {
  switch (val) {
    case 'açık': return 'bg-blue-100 text-blue-800'
    case 'işlemde': return 'bg-yellow-100 text-yellow-800'
    case 'çözüldü': return 'bg-green-100 text-green-800'
    case 'kapatıldı': return 'bg-gray-200 text-gray-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}

// Methods
const loadTickets = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== '') {
        params.append(key, value)
      }
    })

    // WEB route (session auth)
    const response = await fetch(`/tickets/my-tickets?${params.toString()}`, {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })
    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}))
      throw new Error(errorData.message || 'Talepler yüklenemedi')
    }

    const data = await response.json()
    // Beklenen format: { success, data: { tickets: [], total, totalPages } }
    const payload = data?.data || data
    const list = Array.isArray(payload?.tickets)
      ? payload.tickets
      : (Array.isArray(payload?.data) ? payload.data : (Array.isArray(payload) ? payload : []))

    tickets.value = {
      data: list,
      total: payload?.total || payload?.pagination?.total || list.length || 0,
      page: payload?.page || payload?.pagination?.page || filters.page,
      totalPages: payload?.totalPages || payload?.pagination?.totalPages || Math.max(1, Math.ceil((payload?.total || list.length || 0) / (payload?.limit || filters.limit))),
      limit: payload?.limit || payload?.pagination?.limit || filters.limit
    }
  } catch (error) {
    console.error('Error loading tickets:', error)
    toaster.value?.error(error.message || 'Talepler yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const changePage = (page) => {
  filters.page = page
  loadTickets()
}

const viewTicket = async (ticket) => {
  selectedTicket.value = ticket
  showDetailModal.value = true
}

const openCreateModal = () => {
  isEditMode.value = false
  selectedTicket.value = null
  showFormModal.value = true
}

const editTicket = (ticket) => {
  isEditMode.value = true
  selectedTicket.value = ticket
  showFormModal.value = true
}

const deleteTicket = (ticket) => {
  selectedTicket.value = ticket
  showDeleteModal.value = true
}

const confirmDelete = async () => {
  if (!selectedTicket.value) return
  if (!isAdmin.value) {
    toaster.value?.error('Bu işlemi yapmak için admin yetkisi gerekir.')
    showDeleteModal.value = false
    return
  }
  deleteLoading.value = true
  try {
    // Not: Silme işlemi admin yetkisi gerektirir (WEB route)
    // Route: DELETE /tickets/{id}
    const xsrfFromCookie = (() => {
      const match = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))
      return match ? decodeURIComponent(match.split('=')[1]) : ''
    })()
    const response = await fetch(`/tickets/${selectedTicket.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        // SPA + Sanctum: öncelik X-XSRF-TOKEN (cookie'den), meta fallback
        'X-XSRF-TOKEN': xsrfFromCookie,
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      credentials: 'same-origin'
    })

    if (!response.ok) {
      const status = response.status
      const errorData = await response.json().catch(() => ({}))
      if (status === 403) throw new Error('Bu işlemi yapmak için yetkiniz yok (403).')
      if (status === 405) throw new Error('Silme işlemi bu rotada desteklenmiyor (405).')
      if (status === 401) throw new Error('Oturum doğrulaması gerekli (401). Lütfen tekrar giriş yapın.')
      if (status === 419) throw new Error('Güvenlik doğrulaması başarısız (419). Sayfayı yenileyip tekrar deneyin.')
      throw new Error(errorData.message || 'Silme işlemi başarısız')
    }

    // Local state güncelleme
    tickets.value.data = tickets.value.data.filter(t => t.id !== selectedTicket.value.id)
    tickets.value.total = Math.max(0, (tickets.value.total || 1) - 1)
    toaster.value?.success('Talep başarıyla silindi')
  } catch (error) {
    console.error('Error deleting ticket:', error)
    toaster.value?.error(error.message || 'Talep silinirken bir hata oluştu')
  } finally {
    deleteLoading.value = false
    showDeleteModal.value = false
    selectedTicket.value = null
  }
}

const onTicketSaved = (saved) => {
  showFormModal.value = false
  // Listeyi yenile
  loadTickets()
  // Mesaj
  toaster.value?.success(isEditMode.value ? 'Talep güncellendi' : 'Talep oluşturuldu')
  // Temizlik
  isEditMode.value = false
  selectedTicket.value = null
}

const onFormError = (err) => {
  const msg = err?.message || err?.data?.message || 'İşlem sırasında bir hata oluştu'
  toaster.value?.error(msg)
}

onMounted(() => {
  loadTickets()
})
</script>
