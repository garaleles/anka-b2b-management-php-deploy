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
              <h1 class="text-2xl font-bold text-gray-900">Müşteri Raporu</h1>
            </div>
            <div class="flex items-center space-x-3">
              <select
                v-model="selectedPeriod"
                @change="loadCustomersData"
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
                :disabled="loading || !customersData"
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
              @click="loadCustomersData"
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
        message="Müşteri raporu yükleniyor..."
      />

      <!-- Customers Report Content -->
      <div v-else-if="customersData" class="space-y-8">
        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Yeni Müşteriler</p>
                <p class="text-2xl font-semibold text-gray-900">{{ customersData.newCustomers || 0 }}</p>
                <p class="text-xs text-gray-500">{{ getPeriodText() }}</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Aktif Müşteriler</p>
                <p class="text-2xl font-semibold text-gray-900">{{ customersData.activeCustomers || 0 }}</p>
                <p class="text-xs text-gray-500">sipariş verenler</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Tutma Oranı</p>
                <p class="text-2xl font-semibold text-gray-900">{{ formatPercentage(customersData.customerRetentionRate) }}</p>
                <p class="text-xs text-gray-500">müşteri sadakati</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Ortalama Sipariş</p>
                <p class="text-2xl font-semibold text-gray-900">{{ customersData.averageOrdersPerCustomer || 0 }}</p>
                <p class="text-xs text-gray-500">müşteri başına</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Top Customers Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">En Değerli Müşteriler</h3>
            <p class="text-sm text-gray-600 mt-1">{{ getPeriodText() }} en yüksek harcama yapan müşteriler</p>
          </div>
          
          <div v-if="customersData.topCustomers?.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Müşteri</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sipariş Sayısı</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Toplam Harcama</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ortalama Sipariş</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Son Sipariş</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr 
                  v-for="(customer, index) in customersData.topCustomers" 
                  :key="customer.id"
                  class="hover:bg-gray-50"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full" :class="getRankColor(index)">
                      <span class="text-sm font-semibold text-white">{{ index + 1 }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                          <span class="text-sm font-medium text-gray-700">
                            {{ getInitials(customer.name) }}
                          </span>
                        </div>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ customer.name }}</div>
                        <div class="text-sm text-gray-500">{{ formatDate(customer.createdAt) }} tarihinde kayıt</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ customer.email }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ customer.totalOrders }}</div>
                    <div class="text-xs text-gray-500">sipariş</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(customer.totalSpent) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ formatCurrency(customer.totalSpent / customer.totalOrders) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(customer.lastOrderDate) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-8 text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <p class="mt-2">Bu dönemde sipariş veren müşteri bulunamadı</p>
          </div>
        </div>

        <!-- Customer Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Customer Segments -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Müşteri Segmentasyonu</h3>
            <div class="space-y-4">
              <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                <div>
                  <div class="text-sm font-medium text-green-900">VIP Müşteriler</div>
                  <div class="text-xs text-green-700">₺10,000+ harcama</div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-semibold text-green-900">{{ getVIPCustomers() }}</div>
                  <div class="text-xs text-green-700">müşteri</div>
                </div>
              </div>
              
              <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                <div>
                  <div class="text-sm font-medium text-blue-900">Sadık Müşteriler</div>
                  <div class="text-xs text-blue-700">₺5,000 - ₺10,000</div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-semibold text-blue-900">{{ getLoyalCustomers() }}</div>
                  <div class="text-xs text-blue-700">müşteri</div>
                </div>
              </div>
              
              <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                <div>
                  <div class="text-sm font-medium text-yellow-900">Düzenli Müşteriler</div>
                  <div class="text-xs text-yellow-700">₺1,000 - ₺5,000</div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-semibold text-yellow-900">{{ getRegularCustomers() }}</div>
                  <div class="text-xs text-yellow-700">müşteri</div>
                </div>
              </div>
              
              <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                  <div class="text-sm font-medium text-gray-900">Yeni Müşteriler</div>
                  <div class="text-xs text-gray-700">₺0 - ₺1,000</div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-semibold text-gray-900">{{ getNewbieCustomers() }}</div>
                  <div class="text-xs text-gray-700">müşteri</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Customer Insights -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Müşteri İçgörüleri</h3>
            <div class="space-y-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Toplam Müşteri Sayısı</span>
                <span class="text-sm font-semibold text-gray-900">{{ customersData.totalCustomers || 0 }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Bu Dönemde Aktif</span>
                <span class="text-sm font-semibold text-gray-900">{{ customersData.activeCustomers || 0 }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Tekrarlayan Müşteri Oranı</span>
                <span class="text-sm font-semibold text-gray-900">{{ getRepeatCustomerRate() }}%</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Ortalama Müşteri Yaşam Süresi</span>
                <span class="text-sm font-semibold text-gray-900">{{ getAverageCustomerLifetime() }} gün</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">En Yüksek Tek Sipariş</span>
                <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(getHighestSingleOrder()) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Ortalama Sipariş Aralığı</span>
                <span class="text-sm font-semibold text-gray-900">{{ getAverageOrderInterval() }} gün</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- No Data State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Veri Bulunamadı</h3>
        <p class="mt-2 text-sm text-gray-500">Seçilen tarih aralığında müşteri verisi bulunmuyor.</p>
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
const customersData = ref(null)
const selectedPeriod = ref('monthly')
const customDateRange = reactive({
  startDate: '',
  endDate: ''
})

// Toast reference
const toaster = ref(null)

// Methods
const loadCustomersData = async () => {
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

    const response = await fetch(`/reports/customers-data?${params.toString()}`, {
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
      customersData.value = result.data || null
    } else {
      throw new Error(result.message || 'Failed to load data')
    }
  } catch (error) {
    console.error('Error loading customers data:', error)
    toaster.value?.error('Müşteri raporu yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

const refreshData = () => {
  loadCustomersData()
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

    const url = `/reports/export/customers?${params.toString()}`;
    
    // Yeni sekmede dosyayı indir
    window.open(url, '_blank');
    
    toaster.value?.success('Müşteri raporu Excel dosyası indiriliyor...');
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

const formatPercentage = (value) => {
  if (!value && value !== 0) return '0%'
  return `${value.toFixed(1)}%`
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR')
}

const getInitials = (name) => {
  if (!name) return '?'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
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

const getRankColor = (index) => {
  if (index === 0) return 'bg-yellow-500'
  if (index === 1) return 'bg-gray-400'
  if (index === 2) return 'bg-orange-600'
  return 'bg-blue-500'
}

// Customer segmentation helpers
const getVIPCustomers = () => {
  if (!customersData.value?.topCustomers) return 0
  return customersData.value.topCustomers.filter(c => c.totalSpent >= 10000).length
}

const getLoyalCustomers = () => {
  if (!customersData.value?.topCustomers) return 0
  return customersData.value.topCustomers.filter(c => c.totalSpent >= 5000 && c.totalSpent < 10000).length
}

const getRegularCustomers = () => {
  if (!customersData.value?.topCustomers) return 0
  return customersData.value.topCustomers.filter(c => c.totalSpent >= 1000 && c.totalSpent < 5000).length
}

const getNewbieCustomers = () => {
  if (!customersData.value?.topCustomers) return 0
  return customersData.value.topCustomers.filter(c => c.totalSpent < 1000).length
}

const getRepeatCustomerRate = () => {
  if (!customersData.value?.topCustomers) return 0
  const repeatCustomers = customersData.value.topCustomers.filter(c => c.totalOrders > 1).length
  const total = customersData.value.topCustomers.length
  return total > 0 ? ((repeatCustomers / total) * 100).toFixed(1) : 0
}

const getAverageCustomerLifetime = () => {
  if (!customersData.value?.topCustomers) return 0
  // Mock calculation - should be calculated on backend
  return 180
}

const getHighestSingleOrder = () => {
  if (!customersData.value?.topCustomers) return 0
  return Math.max(...customersData.value.topCustomers.map(c => c.totalSpent / c.totalOrders))
}

const getAverageOrderInterval = () => {
  if (!customersData.value?.topCustomers) return 0
  // Mock calculation - should be calculated on backend
  return 15
}

// Initialize
onMounted(() => {
  loadCustomersData()
})
</script>
