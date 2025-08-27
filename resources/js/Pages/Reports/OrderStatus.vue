<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <a
                href="/reports"
                class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700"
              >
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Raporlar
              </a>
              <span class="text-gray-300">/</span>
              <h1 class="text-2xl font-bold text-gray-900">Sipariş Durum Raporu</h1>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadOrderStatusData"
                class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="daily">Günlük</option>
                <option value="weekly">Haftalık</option>
                <option value="monthly">Aylık</option>
                <option value="yearly">Yıllık</option>
                <option value="custom">Özel Tarih</option>
              </select>
              <button
                @click="exportReport"
                :disabled="loading || !orderStatusData?.length"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export
              </button>
              <button
                @click="refreshData"
                :disabled="loading"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg class="h-4 w-4 mr-2" :class="{ 'animate-spin': loading }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Yenile
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Date Range Selector (Custom Period) -->
    <div v-if="selectedPeriod === 'custom'" class="bg-gray-50 border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center space-x-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Başlangıç Tarihi</label>
            <input
              v-model="customDateRange.startDate"
              type="date"
              class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bitiş Tarihi</label>
            <input
              v-model="customDateRange.endDate"
              type="date"
              class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </div>
          <div class="pt-6">
            <button
              @click="loadOrderStatusData"
              class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-900 focus:ring ring-green-300 transition ease-in-out duration-150"
            >
              Uygula
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Loading -->
      <LoadingSpinner
        v-if="loading"
        :show="loading"
        overlay
        message="Sipariş durum raporu yükleniyor..."
      />

      <!-- Order Status Report Content -->
      <div v-else-if="orderStatusData?.length > 0" class="space-y-8">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Sipariş</p>
                <p class="text-2xl font-semibold text-gray-900">{{ getTotalOrders() }}</p>
                <p class="text-xs text-gray-500">{{ getPeriodText() }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Başarı Oranı</p>
                <p class="text-2xl font-semibold text-gray-900">{{ getSuccessRate() }}%</p>
                <p class="text-xs text-gray-500">tamamlanan sipariş</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">İptal Oranı</p>
                <p class="text-2xl font-semibold text-gray-900">{{ getCancellationRate() }}%</p>
                <p class="text-xs text-gray-500">iptal edilen sipariş</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Gelir</p>
                <p class="text-2xl font-semibold text-gray-900">{{ formatCurrency(getTotalRevenue()) }}</p>
                <p class="text-xs text-gray-500">tüm durumlar</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Status Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Status Distribution Chart -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Sipariş Durumu Dağılımı</h3>
            <div class="space-y-4">
              <div
                v-for="status in orderStatusData"
                :key="status.status"
                class="flex items-center justify-between p-4 rounded-lg"
                :class="getStatusBgColor(status.status)"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-4 h-4 rounded-full" :class="getStatusColor(status.status)"></div>
                  <div>
                    <div class="text-sm font-medium text-gray-900">{{ status.status }}</div>
                    <div class="text-xs text-gray-500">{{ status.percentage }}% ({{ status.count }} sipariş)</div>
                  </div>
                </div>
                <div class="text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(status.revenue) }}</div>
                  <div class="text-xs text-gray-500">gelir</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Status Performance Metrics -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Performans Metrikleri</h3>
            <div class="space-y-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Yüksek Durum</span>
                <span class="text-sm font-semibold text-gray-900">{{ getHighestStatusByCount().status || '-' }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Düşük Durum</span>
                <span class="text-sm font-semibold text-gray-900">{{ getLowestStatusByCount().status || '-' }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Karlı Durum</span>
                <span class="text-sm font-semibold text-gray-900">{{ getHighestStatusByRevenue().status || '-' }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Ortalama Sipariş Değeri</span>
                <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(getAverageOrderValue()) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Aktif Sipariş Oranı</span>
                <span class="text-sm font-semibold text-gray-900">{{ getActiveOrderRate() }}%</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Problem Oranı</span>
                <span class="text-sm font-semibold text-gray-900">{{ getProblemRate() }}%</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Detailed Status Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Detaylı Sipariş Durum Analizi</h3>
            <p class="text-sm text-gray-600 mt-1">{{ getPeriodText() }} sipariş durumlarının detaylı analizi</p>
          </div>
          
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sipariş Sayısı</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yüzde</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Toplam Gelir</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ortalama Değer</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr 
                  v-for="status in orderStatusData" 
                  :key="status.status"
                  class="hover:bg-gray-50"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-4 h-4 rounded-full mr-3" :class="getStatusColor(status.status)"></div>
                      <span class="text-sm font-medium text-gray-900">{{ status.status }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ status.count }}</div>
                    <div class="text-xs text-gray-500">sipariş</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-full bg-gray-200 rounded-full h-2 mr-3" style="width: 60px;">
                        <div 
                          class="h-2 rounded-full" 
                          :class="getStatusColor(status.status)"
                          :style="{ width: `${status.percentage}%` }"
                        ></div>
                      </div>
                      <span class="text-sm font-medium text-gray-900">{{ status.percentage }}%</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(status.revenue) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ formatCurrency(status.revenue / status.count) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span 
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStatusBadgeColor(status.status)"
                    >
                      {{ getStatusIndicator(status.status) }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- No Data State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Veri Bulunamadı</h3>
        <p class="mt-2 text-sm text-gray-500">Seçilen tarih aralığında sipariş durumu verisi bulunmuyor.</p>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'

// Reactive state
const loading = ref(false)
const orderStatusData = ref([])
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Toast reference
const toaster = ref(null)

// Methods
const loadOrderStatusData = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams({
      period: selectedPeriod.value
    })

    // Add custom dates if selected
    if (selectedPeriod.value === 'custom') {
      if (customDateRange.startDate) {
        params.append('startDate', customDateRange.startDate)
      }
      if (customDateRange.endDate) {
        params.append('endDate', customDateRange.endDate)
      }
    }

    const response = await fetch(`/reports/order-status-data?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      credentials: 'same-origin'
    })

    if (!response.ok) {
      if (response.status === 401) {
        toaster.value?.error('Oturum süreniz dolmuş. Lütfen tekrar giriş yapın.')
        window.location.href = '/login'
        return
      }
      throw new Error(`HTTP ${response.status}: ${response.statusText}`)
    }

    const result = await response.json()
    
    if (result.success) {
      orderStatusData.value = result.data || []
    } else {
      throw new Error(result.message || 'Failed to load data')
    }
  } catch (error) {
    console.error('Error loading order status data:', error)
    toaster.value?.error('Sipariş durum raporu yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadOrderStatusData()
}

const exportReport = () => {
  // TODO: Implement export functionality
  toaster.value?.info('Export özelliği yakında eklenecek')
}

// Helper methods
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '₺0,00'
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(amount)
}

const getPeriodText = () => {
  const periods = {
    daily: 'Bugün',
    weekly: 'Bu hafta',
    monthly: 'Bu ay',
    yearly: 'Bu yıl',
    custom: 'Seçilen dönem'
  }
  return periods[selectedPeriod.value] || 'Bu dönem'
}

const getTotalOrders = () => {
  return orderStatusData.value.reduce((total, status) => total + (status.count || 0), 0)
}

const getTotalRevenue = () => {
  return orderStatusData.value.reduce((total, status) => total + (status.revenue || 0), 0)
}

const getSuccessRate = () => {
  const totalOrders = getTotalOrders()
  if (totalOrders === 0) return 0
  
  const successStatuses = ['Teslim Edildi', 'Kargolandi', 'Kargoda']
  const successOrders = orderStatusData.value
    .filter(status => successStatuses.includes(status.status))
    .reduce((total, status) => total + status.count, 0)
  
  return ((successOrders / totalOrders) * 100).toFixed(1)
}

const getCancellationRate = () => {
  const totalOrders = getTotalOrders()
  if (totalOrders === 0) return 0
  
  const cancelledOrders = orderStatusData.value
    .filter(status => status.status === 'İptal Edildi')
    .reduce((total, status) => total + status.count, 0)
  
  return ((cancelledOrders / totalOrders) * 100).toFixed(1)
}

const getAverageOrderValue = () => {
  const totalOrders = getTotalOrders()
  const totalRevenue = getTotalRevenue()
  return totalOrders > 0 ? totalRevenue / totalOrders : 0
}

const getActiveOrderRate = () => {
  const totalOrders = getTotalOrders()
  if (totalOrders === 0) return 0
  
  const activeStatuses = ['Bekliyor', 'Hazırlanıyor', 'Kargolandi', 'Kargoda']
  const activeOrders = orderStatusData.value
    .filter(status => activeStatuses.includes(status.status))
    .reduce((total, status) => total + status.count, 0)
  
  return ((activeOrders / totalOrders) * 100).toFixed(1)
}

const getProblemRate = () => {
  const totalOrders = getTotalOrders()
  if (totalOrders === 0) return 0
  
  const problemStatuses = ['İptal Edildi', 'İade Edildi', 'Kısmi İade']
  const problemOrders = orderStatusData.value
    .filter(status => problemStatuses.includes(status.status))
    .reduce((total, status) => total + status.count, 0)
  
  return ((problemOrders / totalOrders) * 100).toFixed(1)
}

const getHighestStatusByCount = () => {
  return orderStatusData.value.reduce((max, status) => 
    status.count > (max.count || 0) ? status : max, {})
}

const getLowestStatusByCount = () => {
  return orderStatusData.value.reduce((min, status) => 
    status.count < (min.count || Infinity) ? status : min, {})
}

const getHighestStatusByRevenue = () => {
  return orderStatusData.value.reduce((max, status) => 
    status.revenue > (max.revenue || 0) ? status : max, {})
}

const getStatusColor = (status) => {
  const colors = {
    'Teslim Edildi': 'bg-green-500',
    'Kargolandi': 'bg-blue-500',
    'Kargoda': 'bg-blue-400',
    'Hazırlanıyor': 'bg-yellow-500',
    'Bekliyor': 'bg-orange-500',
    'İptal Edildi': 'bg-red-500',
    'İade Edildi': 'bg-gray-500',
    'Kısmi İade': 'bg-gray-400'
  }
  return colors[status] || 'bg-gray-400'
}

const getStatusBgColor = (status) => {
  const colors = {
    'Teslim Edildi': 'bg-green-50',
    'Kargolandi': 'bg-blue-50',
    'Kargoda': 'bg-blue-50',
    'Hazırlanıyor': 'bg-yellow-50',
    'Bekliyor': 'bg-orange-50',
    'İptal Edildi': 'bg-red-50',
    'İade Edildi': 'bg-gray-50',
    'Kısmi İade': 'bg-gray-50'
  }
  return colors[status] || 'bg-gray-50'
}

const getStatusBadgeColor = (status) => {
  const colors = {
    'Teslim Edildi': 'bg-green-100 text-green-800',
    'Kargolandi': 'bg-blue-100 text-blue-800',
    'Kargoda': 'bg-blue-100 text-blue-800',
    'Hazırlanıyor': 'bg-yellow-100 text-yellow-800',
    'Bekliyor': 'bg-orange-100 text-orange-800',
    'İptal Edildi': 'bg-red-100 text-red-800',
    'İade Edildi': 'bg-gray-100 text-gray-800',
    'Kısmi İade': 'bg-gray-100 text-gray-800'
  }
  return colors[status] || 'bg-gray-100 text-gray-800'
}

const getStatusIndicator = (status) => {
  const indicators = {
    'Teslim Edildi': 'Başarılı',
    'Kargolandi': 'Devam Ediyor',
    'Kargoda': 'Devam Ediyor',
    'Hazırlanıyor': 'İşleniyor',
    'Bekliyor': 'Beklemede',
    'İptal Edildi': 'Problem',
    'İade Edildi': 'Problem',
    'Kısmi İade': 'Problem'
  }
  return indicators[status] || 'Bilinmiyor'
}

// Initialize
onMounted(() => {
  loadOrderStatusData()
})
</script>
