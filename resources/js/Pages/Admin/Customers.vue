<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Müşteriler</h1>
              <p class="mt-1 text-sm text-gray-600">Müşteri bilgilerini yönetin ve e-posta gönderimi yapın</p>
            </div>
            <button
              @click="openCreateModal"
              class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
            >
              <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Yeni Müşteri
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats Cards -->
      <div v-if="stats" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Toplam Müşteri</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.total }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Doğrulanmış</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.verified }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Doğrulanmamış</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.unverified }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Kurumsal Müşteri</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.corporate }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 2xl:grid-cols-8 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Ad, soyad, e-posta, şirket..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Tipi</label>
              <select
                v-model="filters.type"
                @change="loadCustomers"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option value="individual">Bireysel</option>
                <option value="corporate">Kurumsal</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadCustomers"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option value="verified">Doğrulanmış</option>
                <option value="unverified">Doğrulanmamış</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadCustomers"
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
                @change="loadCustomers"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Kayıt Tarihi</option>
                <option value="name">Ad</option>
                <option value="lastname">Soyad</option>
                <option value="email">E-posta</option>
                <option value="companyname">Şirket Adı</option>
                <option value="is_verified">Doğrulama Durumu</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Yönü</label>
              <select
                v-model="filters.sortOrder"
                @change="loadCustomers"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="asc">A-Z / Küçük-Büyük</option>
                <option value="desc">Z-A / Büyük-Küçük</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Customers Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Loading -->
        <LoadingSpinner
          v-if="loading"
          :show="loading"
          overlay
          message="Müşteriler yükleniyor..."
        />

        <!-- Table -->
        <div v-else class="overflow-hidden">
          <div class="overflow-x-auto min-w-full">
            <table class="min-w-full divide-y divide-gray-200 w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">
                    Müşteri
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-48">
                    E-posta
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    Telefon
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    Tip
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    İskonto Oranı (%)
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">
                    Doğrulama
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    Siparişler
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">
                    Kayıt Tarihi
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    İşlemler
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-if="!customers?.data || customers.data.length === 0">
                  <td colspan="8" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                    Hiç müşteri bulunamadı
                  </td>
                </tr>
                <tr v-for="customer in (customers?.data || [])" :key="customer?.id || Math.random()" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10">
                        <img
                          v-if="customer.profile_pic?.url"
                          class="h-10 w-10 rounded-full object-cover"
                          :src="customer.profile_pic.url"
                          :alt="customer.name + ' profil fotoğrafı'"
                        />
                        <div
                          v-else
                          class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center"
                        >
                          <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                          </svg>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">
                          {{ customer.name }} {{ customer.lastname }}
                        </div>
                        <div v-if="customer.companyname" class="text-sm text-gray-500">
                          {{ customer.companyname }}
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ customer.email }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ customer.phone || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="[
                        customer.type === 'corporate'
                          ? 'bg-purple-100 text-purple-800'
                          : 'bg-blue-100 text-blue-800'
                      ]"
                    >
                      {{ customer.type === 'corporate' ? 'Kurumsal' : 'Bireysel' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ customer.discount_rate ?? 0 }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="[
                        customer.is_verified
                          ? 'bg-green-100 text-green-800'
                          : 'bg-red-100 text-red-800'
                      ]"
                    >
                      {{ customer.is_verified ? 'Doğrulandı' : 'Bekliyor' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                      {{ customer.orders_count || 0 }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(customer.created_at) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button
                        @click="viewCustomer(customer)"
                        class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 p-1 rounded transition-colors"
                        title="Görüntüle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </button>
                      <button
                        @click="editCustomer(customer)"
                        class="text-yellow-600 hover:text-yellow-900 hover:bg-yellow-50 p-1 rounded transition-colors"
                        title="Düzenle"
                      >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                      </button>
                      <button
                        @click="toggleVerified(customer)"
                        class="p-1 rounded transition-colors"
                        :class="[
                          customer.is_verified 
                            ? 'text-orange-600 hover:text-orange-900 hover:bg-orange-50' 
                            : 'text-green-600 hover:text-green-900 hover:bg-green-50'
                        ]"
                        :title="customer.is_verified ? 'Doğrulamayı Kaldır' : 'Doğrula'"
                      >
                        <svg v-if="customer.is_verified" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                      </button>
                      <button
                        @click="deleteCustomer(customer)"
                        class="text-red-600 hover:text-red-900 hover:bg-red-50 p-1 rounded transition-colors"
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
          <div v-if="customers.data && customers.data.length > 0" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="flex-1 flex justify-between sm:hidden">
              <button
                @click="changePage(customers.page - 1)"
                :disabled="customers.page <= 1"
                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Önceki
              </button>
              <button
                @click="changePage(customers.page + 1)"
                :disabled="customers.page >= customers.totalPages"
                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Sonraki
              </button>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700">
                  <span class="font-medium">{{ ((customers.page - 1) * customers.limit) + 1 }}</span>
                  -
                  <span class="font-medium">{{ Math.min(customers.page * customers.limit, customers.total) }}</span>
                  arası, toplam
                  <span class="font-medium">{{ customers.total }}</span>
                  sonuç
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  <!-- Previous button -->
                  <button
                    @click="changePage(customers.page - 1)"
                    :disabled="customers.page <= 1"
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span class="sr-only">Önceki</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                  </button>
                  
                  <!-- Page numbers -->
                  <template v-for="page in Math.min(5, customers.totalPages)" :key="page">
                    <button
                      v-if="page <= customers.totalPages"
                      @click="changePage(page)"
                      :class="[
                        'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                        page === customers.page
                          ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                          : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                      ]"
                    >
                      {{ page }}
                    </button>
                  </template>
                  
                  <!-- Next button -->
                  <button
                    @click="changePage(customers.page + 1)"
                    :disabled="customers.page >= customers.totalPages"
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span class="sr-only">Sonraki</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                  </button>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals -->
    <CustomerModal
      :show="showCreateModal || showEditModal"
      :customer="selectedCustomer"
      :is-edit="showEditModal"
      @close="closeModals"
      @saved="handleCustomerSaved"
      @error="handleCustomerError"
    />

    <CustomerDetailModal
      :show="showDetailModal"
      :customer="selectedCustomer"
      @close="showDetailModal = false"
      @edit="editCustomerFromDetail"
      @verification-toggled="handleVerificationToggled"
      @password-reset-sent="handlePasswordResetSent"
      @error="handleCustomerError"
    />

    <ConfirmModal
      :show="showDeleteModal"
      :message="`'${selectedCustomer?.name} ${selectedCustomer?.lastname}' müşterisini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Müşteri Sil'"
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
import CustomerModal from '@/Components/Admin/Customers/CustomerModal.vue'
import CustomerDetailModal from '@/Components/Admin/Customers/CustomerDetailModal.vue'

// Reactive state
const loading = ref(false)
const customers = ref({ 
  data: [], 
  total: 0, 
  page: 1, 
  totalPages: 1, 
  limit: 10 
})
const stats = ref(null)

// Modals
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const showDeleteModal = ref(false)
const selectedCustomer = ref(null)
const deleteLoading = ref(false)
const isEdit = ref(false)

// Toast reference
const toaster = ref(null)

// Filters
const filters = reactive({
  search: '',
  type: '',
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
    loadCustomers()
  }, 500)
}

// Methods
const loadCustomers = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== '') {
        params.append(key, value)
      }
    })

    const response = await fetch(`/admin/musteriler?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (!response.ok) {
      throw new Error('Failed to load customers')
    }

    const data = await response.json()
    
    // Data validation
    if (data && typeof data === 'object') {
      customers.value = {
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
    console.error('Error loading customers:', error)
    toaster.value?.error('Müşteriler yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const loadStats = async () => {
  try {
    const response = await fetch('/admin/musteriler-stats', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      if (data.success) {
        stats.value = data.data
      }
    }
  } catch (error) {
    console.error('Error loading stats:', error)
  }
}

const changePage = (page) => {
  filters.page = page
  loadCustomers()
}

const viewCustomer = (customer) => {
  selectedCustomer.value = customer
  showDetailModal.value = true
}

const openCreateModal = () => {
  selectedCustomer.value = null
  isEdit.value = false
  showCreateModal.value = true
}

const editCustomer = (customer) => {
  selectedCustomer.value = customer
  showDetailModal.value = false
  isEdit.value = true
  showEditModal.value = true
}

const deleteCustomer = (customer) => {
  selectedCustomer.value = customer
  showDetailModal.value = false
  showDeleteModal.value = true
}

const sendPasswordReset = async (customer) => {
  if (!customer || !customer.id) {
    toaster.value?.error('Geçersiz müşteri verisi')
    return
  }

  try {
    const response = await fetch(`/admin/musteriler/${customer.id}/send-password-reset`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}))
      throw new Error(errorData.message || 'Password reset email failed')
    }

    const data = await response.json()
    toaster.value?.success(data.message || `${customer.name} ${customer.lastname} adlı müşteriye şifre sıfırlama e-postası gönderildi`)
  } catch (error) {
    console.error('Error sending password reset:', error)
    toaster.value?.error(error.message || 'Şifre sıfırlama e-postası gönderilirken bir hata oluştu')
  }
}

const confirmDelete = async () => {
  if (!selectedCustomer.value) return

  deleteLoading.value = true
  try {
    const response = await fetch(`/admin/musteriler/${selectedCustomer.value.id}`, {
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
    customers.value.data = customers.value.data.filter(c => c.id !== selectedCustomer.value.id)
    customers.value.total -= 1

    toaster.value?.success(`${selectedCustomer.value.name} ${selectedCustomer.value.lastname} başarıyla silindi`)
    
    showDeleteModal.value = false
    selectedCustomer.value = null

    // Reload stats
    loadStats()

    // Reload if current page is empty
    if (customers.value.data.length === 0 && filters.page > 1) {
      filters.page -= 1
      loadCustomers()
    }
  } catch (error) {
    console.error('Error deleting customer:', error)
    toaster.value?.error(error.message || 'Müşteri silinirken bir hata oluştu')
  } finally {
    deleteLoading.value = false
  }
}

const closeModals = () => {
  showCreateModal.value = false
  showEditModal.value = false
  selectedCustomer.value = null
}

const handleCustomerSaved = (savedCustomer) => {
  if (!savedCustomer || !savedCustomer.id) {
    console.error('Invalid customer data received:', savedCustomer)
    toaster.value?.error('Geçersiz müşteri verisi alındı')
    return
  }

  if (showEditModal.value) {
    // Update existing customer
    const index = customers.value.data.findIndex(c => c.id === savedCustomer.id)
    if (index !== -1) {
      customers.value.data[index] = savedCustomer
    }
    toaster.value?.success(`${savedCustomer.name} ${savedCustomer.lastname} başarıyla güncellendi`)
  } else {
    // Add new customer to beginning
    customers.value.data.unshift(savedCustomer)
    customers.value.total += 1
    toaster.value?.success(`${savedCustomer.name} ${savedCustomer.lastname} başarıyla oluşturuldu`)
  }

  // Reload stats
  loadStats()

  // Modal'ı kapat
  closeModals()
}

const handleCustomerError = (error) => {
  toaster.value?.error(error.message || 'Bir hata oluştu')
}

// Detail modal'dan gelen metodlar
const editCustomerFromDetail = (customer) => {
  selectedCustomer.value = customer
  showDetailModal.value = false
  showEditModal.value = true
}

const handleVerificationToggled = (customer) => {
  // Update local data
  const index = customers.value.data.findIndex(c => c.id === customer.id)
  if (index !== -1) {
    customers.value.data[index] = { ...customers.value.data[index], ...customer }
  }
  
  // Update selected customer
  if (selectedCustomer.value?.id === customer.id) {
    selectedCustomer.value = { ...selectedCustomer.value, ...customer }
  }
  
  // Reload stats
  loadStats()
}

const handlePasswordResetSent = (message) => {
  toaster.value?.success(message)
}

// Helper methods
const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR')
}

const toggleVerified = async (customer) => {
  if (!customer || !customer.id) {
    toaster.value?.error('Geçersiz müşteri verisi')
    return
  }

  try {
    const response = await fetch(`/admin/musteriler/${customer.id}/toggle-verified`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (!response.ok) {
      throw new Error(data.message || 'İşlem başarısız')
    }

    if (!data.success || !data.data) {
      throw new Error(data.message || 'Geçersiz sunucu yanıtı')
    }

    // Update customer in list
    const index = customers.value.data.findIndex(c => c.id === customer.id)
    if (index !== -1) {
      customers.value.data[index] = data.data
    }
    
    // Update selected customer if it's the same
    if (selectedCustomer.value?.id === customer.id) {
      selectedCustomer.value = data.data
    }

    toaster.value?.success(
      data.data.is_verified ? 'Müşteri doğrulandı' : 'Müşteri doğrulaması kaldırıldı'
    )
    
    loadStats()
  } catch (error) {
    console.error('Error toggling verification:', error)
    toaster.value?.error(error.message || 'İşlem sırasında hata oluştu')
  }
}

// Initialize
onMounted(() => {
  loadCustomers()
  loadStats()
})
</script>
