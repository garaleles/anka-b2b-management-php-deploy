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
              <h1 class="text-2xl font-bold text-gray-900">Gelir Raporu</h1>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadRevenueData"
                class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="daily">Günlük</option>
                <option value="weekly">Haftalık</option>
                <option value="monthly">Aylık</option>
                <option value="yearly">Yıllık</option>
                <option value="custom">Özel Tarih</option>
              </select>

              <div v-if="selectedPeriod === 'custom'" class="flex gap-2">
                <input 
                  type="date" 
                  v-model="customDateRange.startDate" 
                  @change="loadRevenueData"
                  class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                >
                <input 
                  type="date" 
                  v-model="customDateRange.endDate" 
                  @change="loadRevenueData"
                  class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                >
              </div>

              <button
                @click="refreshData"
                :disabled="loading"
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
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

    <!-- Main Content -->
    <div class="p-6">

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <LoadingSpinner />
    </div>

    <!-- Revenue Data -->
    <div v-else-if="revenueData" class="space-y-6">
      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Toplam Gelir</p>
              <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(revenueData.totalRevenue || 0) }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
              <i class="fas fa-dollar-sign text-green-600"></i>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Net Kar</p>
              <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(revenueData.netProfit || 0) }}</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
              <i class="fas fa-chart-line text-blue-600"></i>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Kar Marjı</p>
              <p class="text-2xl font-bold text-gray-900">%{{ (revenueData.profitMargin || 0).toFixed(1) }}</p>
            </div>
            <div class="p-3 bg-purple-100 rounded-full">
              <i class="fas fa-percentage text-purple-600"></i>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500">Ortalama Gelir</p>
              <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(revenueData.averageRevenue || 0) }}</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
              <i class="fas fa-calculator text-yellow-600"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Revenue Chart -->
      <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Gelir Trendi</h3>
        <div class="relative h-64">
          <!-- Simple Bar Chart -->
          <div class="flex items-end h-full space-x-2 p-4">
            <div 
              v-for="(month, index) in revenueData.monthlyBreakdown" 
              :key="index"
              class="flex-1 bg-blue-500 rounded-t relative min-h-[4px] transition-all duration-300 hover:bg-blue-600"
              :style="{ height: getBarHeight(month.revenue, revenueData.monthlyBreakdown) }"
              :title="`${month.month}: ${formatCurrency(month.revenue)}`"
            >
              <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-xs text-gray-500 rotate-45 origin-center">
                {{ month.month.substring(0, 3) }}
              </div>
              <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 text-xs text-gray-700 font-semibold bg-white px-1 rounded shadow opacity-0 hover:opacity-100 transition-opacity">
                {{ formatCurrency(month.revenue) }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Revenue Breakdown -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Breakdown -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Aylık Gelir Dağılımı</h3>
          <div class="space-y-3">
            <div v-for="(month, index) in revenueData.monthlyBreakdown || []" :key="index"
                 class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
              <span class="font-medium">{{ month.month }}</span>
              <span class="text-green-600 font-semibold">{{ formatCurrency(month.revenue) }}</span>
            </div>
          </div>
        </div>

        <!-- Category Revenue -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Bazında Gelir</h3>
          <div class="space-y-3">
            <div v-for="(category, index) in revenueData.categoryRevenue || []" :key="index"
                 class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
              <span class="font-medium">{{ category.name }}</span>
              <span class="text-blue-600 font-semibold">{{ formatCurrency(category.revenue) }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Export Section -->
      <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Rapor İndirme</h3>
        <div class="flex gap-4">
          <button 
            @click="exportReport"
            :disabled="loading || !revenueData"
            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-25 transition ease-in-out duration-150"
          >
            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Excel İndir
          </button>
        </div>
      </div>
    </div>

    <!-- No Data State -->
    <div v-else class="bg-white p-12 rounded-lg shadow-sm text-center">
      <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Veri Bulunamadı</h3>
      <p class="text-gray-500">Seçilen tarih aralığında gelir verisi bulunmuyor.</p>
    </div>

    <!-- Toaster Component -->
    <Toaster ref="toaster" />
    </div>
  </AdminLayout>
</template><script setup>
import { ref, reactive, onMounted } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import Toaster from '@/Components/Toaster.vue'

// Reactive state
const loading = ref(false)
const revenueData = ref(null)
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Toast reference
const toaster = ref(null)

// Methods
const loadRevenueData = async () => {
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

    const response = await fetch(`/reports/revenue-data?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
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
      revenueData.value = result.data
    } else {
      throw new Error(result.message || 'Failed to load revenue data')
    }
  } catch (error) {
    console.error('Error loading revenue data:', error)
    toaster.value?.error('Gelir verileri yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadRevenueData()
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

// Export report
const exportReport = async () => {
  try {
    // Export URL'ini oluştur
    const params = new URLSearchParams({
      period: selectedPeriod.value,
      ...(selectedPeriod.value === 'custom' && {
        start_date: customDateRange.startDate,
        end_date: customDateRange.endDate
      })
    });

    const url = `/reports/export/revenue?${params.toString()}`;
    
    // Yeni sekmede dosyayı indir
    window.open(url, '_blank');
    
    toaster.value?.success('Gelir raporu Excel dosyası indiriliyor...');
  } catch (error) {
    console.error('Export error:', error);
    toaster.value?.error('Rapor dışa aktarılırken bir hata oluştu');
  }
}

// Initialize
onMounted(() => {
  loadRevenueData()
})
</script>
