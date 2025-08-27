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
              <h1 class="text-2xl font-bold text-gray-900">Satış Raporu</h1>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadSalesData"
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
                :disabled="loading || !salesData"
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
              @click="loadSalesData"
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
        message="Satış raporu yükleniyor..."
      />

      <!-- Sales Report Content -->
      <div v-else-if="salesData" class="space-y-8">
        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Gelir</p>
                <p class="text-2xl font-semibold text-gray-900">{{ formatCurrency(salesData.totalRevenue) }}</p>
                <p class="text-xs text-gray-500">{{ getPeriodText() }}</p>
              </div>
            </div>
          </div>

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
                <p class="text-2xl font-semibold text-gray-900">{{ salesData?.totalSales || 0 }}</p>
                <p class="text-xs text-gray-500">adet</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Ortalama Sipariş</p>
                <p class="text-2xl font-semibold text-gray-900">{{ formatCurrency(salesData?.averageOrderValue || 0) }}</p>
                <p class="text-xs text-gray-500">sipariş başına</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Dönüşüm Oranı</p>
                <p class="text-2xl font-semibold text-gray-900">{{ formatPercentage(salesData.conversionRate) }}</p>
                <p class="text-xs text-gray-500">başarı oranı</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sales Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Order Status Breakdown -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Sipariş Durumu Dağılımı</h3>
            <div class="space-y-4">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                  <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                  <span class="text-sm font-medium text-gray-900">Tamamlanan</span>
                </div>
                <div class="text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ salesData.completedOrders }}</div>
                  <div class="text-xs text-gray-500">{{ formatCurrency(salesData.completedRevenue) }}</div>
                </div>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                  <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                  <span class="text-sm font-medium text-gray-900">İptal Edilen</span>
                </div>
                <div class="text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ salesData.cancelledOrders }}</div>
                  <div class="text-xs text-gray-500">{{ formatCurrency(salesData.cancelledAmount) }}</div>
                </div>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                  <div class="w-4 h-4 bg-gray-500 rounded-full"></div>
                  <span class="text-sm font-medium text-gray-900">İade Edilen</span>
                </div>
                <div class="text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ salesData.returnedOrders }}</div>
                  <div class="text-xs text-gray-500">{{ formatCurrency(salesData.returnedAmount) }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Performance Metrics -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Performans Metrikleri</h3>
            <div class="space-y-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Günlük Ortalama Gelir</span>
                <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(salesData.dailyAverageRevenue) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Günlük Ortalama Sipariş</span>
                <span class="text-sm font-semibold text-gray-900">{{ salesData.dailyAverageOrders }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Yüksek Günlük Gelir</span>
                <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(salesData.highestDayRevenue) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Düşük Günlük Gelir</span>
                <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(salesData.lowestDayRevenue) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Sales Trend Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-6">Satış Trendi (Son 12 Ay)</h3>
          <div v-if="salesData?.trendData" class="relative h-64">
            <!-- Chart Container -->
            <div class="flex items-end h-full space-x-1 p-4">
              <div 
                v-for="(month, index) in salesData.trendData" 
                :key="index"
                class="flex-1 bg-green-500 rounded-t relative min-h-[4px] transition-all duration-300 hover:bg-green-600"
                :style="{ height: getBarHeight(month.revenue, salesData.trendData) }"
                :title="`${month.month}: ${formatCurrency(month.revenue)}`"
              >
                <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-xs text-gray-500 rotate-45 origin-center whitespace-nowrap">
                  {{ month.month }}
                </div>
                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 text-xs text-gray-700 font-semibold bg-white px-1 rounded shadow opacity-0 hover:opacity-100 transition-opacity whitespace-nowrap">
                  {{ formatCurrency(month.revenue) }}
                </div>
              </div>
            </div>
          </div>
          <div v-else class="h-64 flex items-center justify-center border-2 border-dashed border-gray-300 rounded-lg">
            <div class="text-center">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
              <p class="mt-2 text-sm text-gray-500">Trend verileri yüklenirken...</p>
            </div>
          </div>
        </div>
      </div>

      <!-- No Data State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Veri Bulunamadı</h3>
        <p class="mt-2 text-sm text-gray-500">Seçilen tarih aralığında satış verisi bulunmuyor.</p>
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
const salesData = ref(null)
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Toast reference
const toaster = ref(null)

// Methods
const loadSalesData = async () => {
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

    const response = await fetch(`/reports/sales-data?${params.toString()}`, {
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
      salesData.value = result.data[0] || null
    } else {
      throw new Error(result.message || 'Failed to load data')
    }
  } catch (error) {
    console.error('Error loading sales data:', error)
    toaster.value?.error('Satış raporu yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadSalesData()
}

const exportReport = async () => {
  try {
    // Export URL'ini oluştur
    const params = new URLSearchParams({
      period: selectedPeriod.value,
      ...(selectedPeriod.value === 'custom' && {
        start_date: customDateRange.value.startDate,
        end_date: customDateRange.value.endDate
      })
    });

    const url = `/reports/export/sales?${params.toString()}`;
    
    // Yeni sekmede dosyayı indir
    window.open(url, '_blank');
    
    toaster.value?.success('Satış raporu Excel dosyası indiriliyor...');
  } catch (error) {
    console.error('Export error:', error);
    toaster.value?.error('Rapor dışa aktarılırken bir hata oluştu');
  }
}

// Helper methods
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '₺0,00'
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(amount)
}

const getBarHeight = (value, data) => {
  if (!data || data.length === 0) return '4px'
  const maxValue = Math.max(...data.map(item => item.revenue || 0))
  if (maxValue === 0) return '4px'
  const percentage = Math.max((value / maxValue) * 100, 2) // Minimum %2 height
  return `${percentage}%`
}

const formatPercentage = (value) => {
  if (!value && value !== 0) return '0%'
  return `${value.toFixed(1)}%`
}

const getPeriodText = () => {
  const periods = {
    daily: 'bugün',
    weekly: 'bu hafta',
    monthly: 'bu ay',
    yearly: 'bu yıl',
    custom: 'seçilen dönem'
  }
  return periods[selectedPeriod.value] || 'bu dönem'
}

// Initialize
onMounted(() => {
  loadSalesData()
})
</script>
