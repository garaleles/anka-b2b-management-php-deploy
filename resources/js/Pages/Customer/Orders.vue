<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Siparişlerim</h1>
              <p class="mt-1 text-sm text-gray-600">
                {{ stats.total_orders }} sipariş, toplam {{ formatPrice(stats.total_spent) }} alışveriş
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Sipariş</p>
                <p class="text-2xl font-bold text-gray-900">{{ stats.total_orders }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Bekleyen</p>
                <p class="text-2xl font-bold text-gray-900">{{ stats.pending_orders }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Teslim Edilen</p>
                <p class="text-2xl font-bold text-gray-900">{{ stats.delivered_orders }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Sipariş Tutarı</p>
                <p class="text-2xl font-bold text-gray-900">{{ formatPrice(stats.total_spent) }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Simple Filters -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                @input="debounceSearch"
                type="text"
                placeholder="Sipariş no veya ürün adı..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              />
            </div>

            <!-- Status Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="applyFilters"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tüm Durumlar</option>
                <option v-for="(label, value) in statusOptions" :key="value" :value="value">
                  {{ label }}
                </option>
              </select>
            </div>

            <!-- Sort By -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sırala</label>
              <select
                v-model="filters.sort_by"
                @change="applyFilters"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Tarihe Göre</option>
                <option value="order_number">Sipariş No</option>
                <option value="total">Tutara Göre</option>
                <option value="status">Duruma Göre</option>
              </select>
            </div>

            <!-- Sort Order -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
              <select
                v-model="filters.sort_order"
                @change="applyFilters"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="desc">Azalan</option>
                <option value="asc">Artan</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Orders List -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Siparişler</h2>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="flex justify-center py-12">
            <LoadingSpinner />
          </div>

          <!-- Empty State -->
          <div v-else-if="orders.data.length === 0" class="text-center py-12">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Henüz sipariş yok</h3>
            <p class="mt-2 text-sm text-gray-500">
              İlk siparişinizi vermek için alışverişe başlayın.
            </p>
            <div class="mt-6">
              <Link
                :href="route('customer.urunler')"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Alışverişe Başla
              </Link>
            </div>
          </div>

          <!-- Orders -->
          <div v-else class="divide-y divide-gray-200">
            <div
              v-for="order in orders.data"
              :key="order.id"
              class="p-6 hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-start justify-between">
                <!-- Order Info -->
                <div class="flex-1">
                  <div class="flex items-center space-x-4 mb-3">
                    <h3 class="text-lg font-medium text-gray-900">
                      Sipariş #{{ order.order_number }}
                    </h3>
                    <span
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="getStatusClass(order.status)"
                    >
                      {{ getStatusText(order.status) }}
                    </span>
                    <span v-if="order.is_paid" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Ödendi
                    </span>
                    <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                      Ödenmedi
                    </span>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600 mb-4">
                    <div>
                      <span class="font-medium">Tarih:</span>
                      {{ formatDate(order.created_at) }}
                    </div>
                    <div>
                      <span class="font-medium">Ödeme:</span>
                      {{ getPaymentMethodText(order.payment_method) }}
                    </div>
                    <div>
                      <span class="font-medium">Toplam:</span>
                      <span class="font-bold text-green-600">{{ formatPrice(order.total) }}</span>
                    </div>
                  </div>

                  <!-- Order Items Preview -->
                  <div class="flex items-center space-x-4 mb-4">
                    <div class="flex -space-x-2">
                      <div
                        v-for="(item, index) in order.order_items.slice(0, 3)"
                        :key="item.id"
                        class="w-10 h-10 bg-gray-100 rounded-lg border-2 border-white overflow-hidden"
                      >
                        <img
                          v-if="item.product && item.product.main_image"
                          :src="item.product.main_image"
                          :alt="item.name"
                          class="w-full h-full object-cover"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                          </svg>
                        </div>
                      </div>
                      <div v-if="order.order_items.length > 3" class="w-10 h-10 bg-gray-200 rounded-lg border-2 border-white flex items-center justify-center">
                        <span class="text-xs font-medium text-gray-600">+{{ order.order_items.length - 3 }}</span>
                      </div>
                    </div>
                    <div class="text-sm text-gray-600">
                      {{ order.order_items.length }} ürün, {{ getTotalQuantity(order.order_items) }} adet
                    </div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col space-y-2 ml-6">
                  <button
                    @click="viewOrder(order)"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Detay
                  </button>

                  <button
                    @click="exportToPdf(order)"
                    class="inline-flex items-center px-3 py-2 border border-green-300 shadow-sm text-sm leading-4 font-medium rounded-md text-green-700 bg-white hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                  >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    PDF İndir
                  </button>

                  <button
                    v-if="canCancelOrder(order)"
                    @click="cancelOrder(order)"
                    :disabled="cancellingOrderId === order.id"
                    class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg v-if="cancellingOrderId === order.id" class="animate-spin -ml-1 mr-2 h-4 w-4 text-red-700" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    İptal Et
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination -->
          <div v-if="orders.data.length > 0" class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-700">
                {{ orders.from }}-{{ orders.to }} arası, toplam {{ orders.total }} sipariş
              </div>
              <div class="flex items-center space-x-2">
                <button
                  @click="changePage(orders.current_page - 1)"
                  :disabled="orders.current_page <= 1"
                  class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Önceki
                </button>
                <span class="px-3 py-2 text-sm font-medium text-gray-700">
                  {{ orders.current_page }} / {{ orders.last_page }}
                </span>
                <button
                  @click="changePage(orders.current_page + 1)"
                  :disabled="orders.current_page >= orders.last_page"
                  class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Sonraki
                </button>
              </div>
            </div>
          </div>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <OrderDetailModal
      :show="showOrderDetail"
      :order="selectedOrder"
      @close="showOrderDetail = false"
    />

    <!-- Cancel Confirmation Modal -->
    <ConfirmModal
      :show="showCancelModal"
      :message="`'${selectedOrder?.order_number}' numaralı siparişi iptal etmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Siparişi İptal Et'"
      type="danger"
      :loading="cancellingOrderId !== null"
      @confirm="confirmCancelOrder"
      @cancel="showCancelModal = false"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import OrderDetailModal from '@/Components/Customer/OrderDetailModal.vue'
import Toaster from '@/Components/Toaster.vue'

// Props
const props = defineProps({
  orders: Object,
  stats: Object,
  filters: Object,
  statusOptions: Object,
})

// Order Status Constants (from Order model)
const ORDER_STATUS = {
  BEKLIYOR: 'bekliyor',
  HAZIRLANIYOR: 'hazirlaniyor',
  KARGOLANDI: 'kargolandi',
  TESLIM_EDILDI: 'teslim_edildi',
  IPTAL_EDILDI: 'iptal_edildi',
  IADE_EDILDI: 'iade_edildi',
  KISMI_IADE: 'kismi_iade'
}

// Reactive state
const loading = ref(false)
const showOrderDetail = ref(false)
const showCancelModal = ref(false)
const selectedOrder = ref(null)
const cancellingOrderId = ref(null)

// Filters
const filters = reactive({
  status: props.filters.status || '',
  search: props.filters.search || '',
  sort_by: props.filters.sort_by || 'created_at',
  sort_order: props.filters.sort_order || 'desc',
  per_page: props.filters.per_page || 10,
})

// Toast reference
const toaster = ref(null)

// Search debounce
let searchTimeout = null

// Methods
const applyFilters = () => {
  const params = new URLSearchParams()
  
  Object.keys(filters).forEach(key => {
    if (filters[key]) {
      params.append(key, filters[key])
    }
  })

  router.visit(`${route('customer.siparislerim')}?${params.toString()}`, {
    preserveState: true,
    preserveScroll: true,
  })
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    applyFilters()
  }, 500)
}

const changePage = (page) => {
  if (page < 1 || page > props.orders.last_page) return
  
  const params = new URLSearchParams(window.location.search)
  params.set('page', page)
  
  router.visit(`${route('customer.siparislerim')}?${params.toString()}`, {
    preserveState: true,
    preserveScroll: true,
  })
}

const viewOrder = (order) => {
  selectedOrder.value = order
  showOrderDetail.value = true
}

const canCancelOrder = (order) => {
  // Order modelindeki enum değerlerini kullanıyoruz
  const cancelableStatuses = [ORDER_STATUS.BEKLIYOR, ORDER_STATUS.HAZIRLANIYOR]
  const nonCancelableStatuses = [ORDER_STATUS.KARGOLANDI, ORDER_STATUS.TESLIM_EDILDI, ORDER_STATUS.IPTAL_EDILDI]
  
  return cancelableStatuses.includes(order.status) && !nonCancelableStatuses.includes(order.status)
}

const cancelOrder = (order) => {
  selectedOrder.value = order
  showCancelModal.value = true
}

const confirmCancelOrder = async () => {
  if (!selectedOrder.value) return

  cancellingOrderId.value = selectedOrder.value.id
  
  try {
    const response = await fetch(route('customer.siparislerim.cancel', selectedOrder.value.id), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (data.success) {
      toaster.value?.success('Sipariş başarıyla iptal edildi')
      showCancelModal.value = false
      selectedOrder.value = null
      
      // Refresh page
      router.reload()
    } else {
      throw new Error(data.message || 'Sipariş iptal edilirken hata oluştu')
    }
  } catch (error) {
    console.error('Error cancelling order:', error)
    toaster.value?.error(error.message || 'Sipariş iptal edilirken hata oluştu')
  } finally {
    cancellingOrderId.value = null
  }
}

const exportToPdf = (order) => {
  // PDF export URL'ini oluştur
  const pdfUrl = `/customer/siparislerim/${order.id}/pdf`
  
  // PDF'i yeni pencerede aç (download başlatır)
  window.open(pdfUrl, '_blank')
  
  toaster.value?.success('PDF indirme başlatıldı')
}

// Helper methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0)
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getStatusClass = (status) => {
  switch (status) {
    case 'bekliyor':
      return 'bg-yellow-100 text-yellow-800'
    case 'hazirlaniyor':
      return 'bg-blue-100 text-blue-800'
    case 'kargolandi':
      return 'bg-purple-100 text-purple-800'
    case 'teslim_edildi':
      return 'bg-green-100 text-green-800'
    case 'iptal_edildi':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

const getStatusText = (status) => {
  return props.statusOptions[status] || status
}

const getPaymentMethodText = (method) => {
  switch (method) {
    case 'cari_hesap':
      return 'Cari Hesap'
    case 'havale':
      return 'Banka Transferi'
    case 'kredi_karti':
      return 'Kredi Kartı'
    default:
      return method
  }
}

const getTotalQuantity = (items) => {
  return items.reduce((total, item) => total + item.quantity, 0)
}
</script>