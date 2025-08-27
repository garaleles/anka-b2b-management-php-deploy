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
              <h1 class="text-2xl font-bold text-gray-900">Ürün Raporu</h1>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadProductsData"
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
                :disabled="loading || !productsData?.length"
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
              @click="loadProductsData"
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
        message="Ürün raporu yükleniyor..."
      />

      <!-- Products Report Content -->
      <div v-else-if="productsData?.length > 0" class="space-y-8">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Ürün</p>
                <p class="text-2xl font-semibold text-gray-900">{{ productsData.length }}</p>
                <p class="text-xs text-gray-500">satış yapılan</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Satış</p>
                <p class="text-2xl font-semibold text-gray-900">{{ getTotalSales() }}</p>
                <p class="text-xs text-gray-500">adet</p>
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
                <p class="text-xs text-gray-500">ürün satışları</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Top 10 Products Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">En Çok Satan Ürünler</h3>
            <p class="text-sm text-gray-600 mt-1">{{ getPeriodText() }} en yüksek performans gösteren ürünler</p>
          </div>
          
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ürün</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marka</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satış Adedi</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gelir</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr 
                  v-for="(product, index) in productsData.slice(0, 20)" 
                  :key="product.id"
                  class="hover:bg-gray-50"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full" :class="getRankColor(index)">
                      <span class="text-sm font-semibold text-white">{{ index + 1 }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-12 w-12">
                        <img 
                          v-if="product.image" 
                          class="h-12 w-12 rounded-lg object-cover border border-gray-300" 
                          :src="product.image" 
                          :alt="product.name"
                        />
                        <div 
                          v-else 
                          class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center"
                        >
                          <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                          </svg>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900 max-w-xs truncate">{{ product.name }}</div>
                        <div class="text-sm text-gray-500">{{ product.sku || '-' }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ product.category || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ product.brand || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ product.totalSold }}</div>
                    <div class="text-xs text-gray-500">adet</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(product.revenue) }}</div>
                    <div class="text-xs text-gray-500">{{ formatCurrency(product.revenue / product.totalSold) }} / adet</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span 
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStockColor(product.stock)"
                    >
                      {{ product.stock || 0 }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Product Performance Insights -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Category Performance -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Kategori Performansı</h3>
            <div class="space-y-4">
              <div
                v-for="category in getCategoryPerformance().slice(0, 5)"
                :key="category.name"
                class="flex items-center justify-between"
              >
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">{{ category.name }}</span>
                    <span class="text-sm text-gray-500">{{ category.count }} ürün</span>
                  </div>
                  <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="bg-blue-600 h-2 rounded-full" 
                      :style="{ width: `${(category.revenue / getTotalRevenue()) * 100}%` }"
                    ></div>
                  </div>
                  <div class="mt-1 text-xs text-gray-500">{{ formatCurrency(category.revenue) }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Brand Performance -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Marka Performansı</h3>
            <div class="space-y-4">
              <div
                v-for="brand in getBrandPerformance().slice(0, 5)"
                :key="brand.name"
                class="flex items-center justify-between"
              >
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">{{ brand.name }}</span>
                    <span class="text-sm text-gray-500">{{ brand.count }} ürün</span>
                  </div>
                  <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="bg-purple-600 h-2 rounded-full" 
                      :style="{ width: `${(brand.revenue / getTotalRevenue()) * 100}%` }"
                    ></div>
                  </div>
                  <div class="mt-1 text-xs text-gray-500">{{ formatCurrency(brand.revenue) }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- No Data State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Veri Bulunamadı</h3>
        <p class="mt-2 text-sm text-gray-500">Seçilen tarih aralığında ürün satış verisi bulunmuyor.</p>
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
const productsData = ref([])
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Toast reference
const toaster = ref(null)

// Methods
const loadProductsData = async () => {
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

    const response = await fetch(`/reports/products-data?${params.toString()}`, {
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
      productsData.value = result.data || []
    } else {
      throw new Error(result.message || 'Failed to load data')
    }
  } catch (error) {
    console.error('Error loading products data:', error)
    toaster.value?.error('Ürün raporu yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadProductsData()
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

    const url = `/reports/export/products?${params.toString()}`;
    
    // Yeni sekmede dosyayı indir
    window.open(url, '_blank');
    
    toaster.value?.success('Ürün raporu Excel dosyası indiriliyor...');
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

const getTotalSales = () => {
  return productsData.value.reduce((total, product) => total + (product.totalSold || 0), 0)
}

const getTotalRevenue = () => {
  return productsData.value.reduce((total, product) => total + (product.revenue || 0), 0)
}

const getRankColor = (index) => {
  if (index === 0) return 'bg-yellow-500'
  if (index === 1) return 'bg-gray-400'
  if (index === 2) return 'bg-orange-600'
  return 'bg-blue-500'
}

const getStockColor = (stock) => {
  if (stock <= 0) return 'bg-red-100 text-red-800'
  if (stock <= 10) return 'bg-yellow-100 text-yellow-800'
  return 'bg-green-100 text-green-800'
}

const getCategoryPerformance = () => {
  const categories = {}
  productsData.value.forEach(product => {
    const categoryName = product.categoryName || 'Diğer'
    if (!categories[categoryName]) {
      categories[categoryName] = { name: categoryName, revenue: 0, count: 0 }
    }
    categories[categoryName].revenue += product.revenue || 0
    categories[categoryName].count += 1
  })
  return Object.values(categories).sort((a, b) => b.revenue - a.revenue)
}

const getBrandPerformance = () => {
  const brands = {}
  productsData.value.forEach(product => {
    const brandName = product.brandName || 'Diğer'
    if (!brands[brandName]) {
      brands[brandName] = { name: brandName, revenue: 0, count: 0 }
    }
    brands[brandName].revenue += product.revenue || 0
    brands[brandName].count += 1
  })
  return Object.values(brands).sort((a, b) => b.revenue - a.revenue)
}

// Initialize
onMounted(() => {
  loadProductsData()
})
</script>
