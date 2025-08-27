<template>
  <AdminLayout>
    <Head title="Admin Dashboard" />
    
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
              <p class="mt-1 text-sm text-gray-600">İşletmenizin genel durumunu buradan takip edebilirsiniz</p>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadDashboardData"
                class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="daily">Günlük</option>
                <option value="weekly">Haftalık</option>
                <option value="monthly">Aylık</option>
                <option value="yearly">Yıllık</option>
                <option value="custom">Özel Tarih</option>
              </select>
              <button
                @click="refreshData"
                :disabled="loading"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
              @click="loadDashboardData"
              class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition ease-in-out duration-150"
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
        message="Dashboard yükleniyor..."
      />

      <!-- Dashboard Content -->
      <div v-else class="space-y-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <!-- Total Sales -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4 flex-1">
                <p class="text-sm font-medium text-gray-600">Toplam Satış</p>
                <div class="flex items-baseline">
                  <p class="text-2xl font-semibold text-gray-900">{{ formatCurrency(dashboardData?.sales?.totalRevenue || 0) }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1">{{ getPeriodLabel() }}</p>
              </div>
            </div>
          </div>

          <!-- Total Orders -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4 flex-1">
                <p class="text-sm font-medium text-gray-600">Toplam Siparişler</p>
                <div class="flex items-baseline">
                  <p class="text-2xl font-semibold text-gray-900">{{ dashboardData?.sales?.totalOrders || 0 }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1">{{ getPeriodLabel() }}</p>
              </div>
            </div>
          </div>

          <!-- Average Order Value -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4 flex-1">
                <p class="text-sm font-medium text-gray-600">Ortalama Sipariş</p>
                <div class="flex items-baseline">
                  <p class="text-2xl font-semibold text-gray-900">{{ formatCurrency(dashboardData?.sales?.averageOrderValue || 0) }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1">sipariş başına</p>
              </div>
            </div>
          </div>

          <!-- Top Customers -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4 flex-1">
                <p class="text-sm font-medium text-gray-600">Aktif Müşteriler</p>
                <div class="flex items-baseline">
                  <p class="text-2xl font-semibold text-gray-900">{{ dashboardData?.topCustomers?.length || 0 }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1">alışveriş yapan</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Hızlı İşlemler</h3>
          </div>
          <div class="p-6">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <Link href="/admin/siparisler" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">Siparişler</span>
              </Link>
              
              <Link href="/admin/urunler" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <svg class="w-6 h-6 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">Ürünler</span>
              </Link>
              
              <Link href="/admin/musteriler" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <svg class="w-6 h-6 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">Müşteriler</span>
              </Link>
              
              <Link href="/admin/raporlar" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                <svg class="w-6 h-6 text-orange-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900">Raporlar</span>
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, reactive, onMounted } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import Toaster from '@/Components/Toaster.vue'

// Reactive Data
const loading = ref(false)
const dashboardData = ref(null)
const toaster = ref(null)
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Methods
const loadDashboardData = async () => {
  loading.value = true
  
  try {
    const params = new URLSearchParams({
      period: selectedPeriod.value
    })

    if (selectedPeriod.value === 'custom') {
      if (customDateRange.startDate) params.append('startDate', customDateRange.startDate)
      if (customDateRange.endDate) params.append('endDate', customDateRange.endDate)
    }

    const response = await fetch(`/reports/dashboard-data?${params}`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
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
      dashboardData.value = result.data || {}
    } else {
      throw new Error(result.message || 'Failed to load data')
    }
  } catch (error) {
    console.error('Dashboard data loading error:', error)
    toaster.value?.error('Dashboard verileri yüklenirken hata oluştu: ' + error.message)
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadDashboardData()
}

const formatCurrency = (amount) => {
  if (amount == null || isNaN(amount)) return '₺0,00'
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(amount)
}

const getPeriodLabel = () => {
  const periods = {
    daily: 'Bugün',
    weekly: 'Bu hafta',
    monthly: 'Bu ay',
    yearly: 'Bu yıl',
    custom: 'Seçilen dönem'
  }
  return periods[selectedPeriod.value] || 'Bu dönem'
}

// Initialize
onMounted(() => {
  loadDashboardData()
})
</script>
