<template>
  <CustomerLayout>
    <Head title="Müşteri Paneli" />

    <div class="w-full">
      <!-- Header Section -->
      <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-8 px-6">
        <div class="max-w-7xl mx-auto">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-3xl font-bold">Hoş Geldiniz {{ userInfo.name }} {{ userInfo.lastname }}</h1>
              <p class="text-blue-100 mt-2">
                {{ userInfo.type === 'corporate' ? userInfo.companyname : 'Bireysel Hesap' }}
              </p>
            </div>
            <div v-if="userInfo.discount_rate > 0" class="text-right">
              <p class="text-sm text-blue-100">İndirim Oranınız</p>
              <p class="text-2xl font-bold">%{{ userInfo.discount_rate }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Loading State -->
        <div v-if="isLoading" class="flex justify-center items-center py-12">
          <LoadingSpinner />
        </div>

        <!-- Dashboard Content -->
        <div v-else>
          <!-- Period Selection -->
          <div class="mb-8">
            <div class="flex flex-wrap gap-4 items-center bg-white p-4 rounded-lg shadow">
              <label class="text-sm font-medium text-gray-700">Dönem Seçin:</label>
              <select 
                v-model="selectedPeriod" 
                @change="loadStatisticsByPeriod"
                class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="day">Bugün</option>
                <option value="week">Bu Hafta</option>
                <option value="month">Bu Ay</option>
                <option value="year">Bu Yıl</option>
                <option value="all">Tüm Zamanlar</option>
              </select>
            </div>
          </div>

          <!-- Statistics Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Orders -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
              <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                  <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Toplam Siparişler</p>
                  <p class="text-2xl font-bold text-gray-900">{{ statistics.total_orders || 0 }}</p>
                </div>
              </div>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
              <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                  <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Toplam Harcama</p>
                  <p class="text-2xl font-bold text-gray-900">₺{{ formatMoney(statistics.total_spent || 0) }}</p>
                </div>
              </div>
            </div>

            <!-- Favorites -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
              <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                  <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Favoriler</p>
                  <p class="text-2xl font-bold text-gray-900">{{ statistics.favorites_count || 0 }}</p>
                </div>
              </div>
            </div>

            <!-- Average Order Value -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
              <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-full">
                  <svg class="h-8 w-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Ortalama Sipariş</p>
                  <p class="text-2xl font-bold text-gray-900">₺{{ formatMoney(statistics.average_order_value || 0) }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Additional Stats Row -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- This Month Orders -->
            <div class="bg-white rounded-lg shadow-md p-6">
              <div class="text-center">
                <p class="text-sm font-medium text-gray-600">Bu Ayki Siparişler</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ statistics.this_month_orders || 0 }}</p>
              </div>
            </div>

            <!-- This Month Spent -->
            <div class="bg-white rounded-lg shadow-md p-6">
              <div class="text-center">
                <p class="text-sm font-medium text-gray-600">Bu Ayki Harcama</p>
                <p class="text-3xl font-bold text-green-600 mt-2">₺{{ formatMoney(statistics.this_month_spent || 0) }}</p>
              </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-lg shadow-md p-6">
              <div class="text-center">
                <p class="text-sm font-medium text-gray-600">Bekleyen Siparişler</p>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ statistics.pending_orders || 0 }}</p>
              </div>
            </div>
          </div>

          <!-- Recent Orders Section -->
          <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Son Siparişlerim</h3>
                <Link 
                  href="/customer/siparislerim" 
                  class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors"
                >
                  Tümünü Gör →
                </Link>
              </div>
            </div>
            <div class="p-6">
              <div v-if="recentOrders.length === 0" class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <p>Henüz siparişiniz bulunmuyor</p>
                <Link href="/customer/urunler" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-2 inline-block">
                  Alışverişe Başlayın
                </Link>
              </div>
              <div v-else class="space-y-4">
                <div 
                  v-for="order in recentOrders" 
                  :key="order.id"
                  class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
                >
                  <div class="flex-1">
                    <div class="flex items-center justify-between mb-2">
                      <p class="font-semibold text-gray-900">#{{ order.order_number }}</p>
                      <span 
                        :class="getStatusClass(order.status)"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      >
                        {{ getStatusText(order.status) }}
                      </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">{{ order.created_at }} • {{ order.items_count }} ürün</p>
                    <div v-if="order.items.length > 0" class="text-xs text-gray-500">
                      {{ order.items.map(item => item.product_name).join(', ') }}
                      <span v-if="order.items_count > order.items.length">...</span>
                    </div>
                  </div>
                  <div class="text-right ml-4">
                    <p class="font-bold text-lg text-gray-900">₺{{ formatMoney(order.total) }}</p>
                    <Link 
                      :href="`/customer/siparislerim/${order.id}`"
                      class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                    >
                      Detaylar
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Favorites Section -->
          <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Son Favorilerim</h3>
                <Link 
                  href="/customer/favorilerim" 
                  class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors"
                >
                  Tümünü Gör →
                </Link>
              </div>
            </div>
            <div class="p-6">
              <div v-if="recentFavorites.length === 0" class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
                <p>Henüz favoriniz bulunmuyor</p>
                <Link href="/customer/urunler" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-2 inline-block">
                  Ürünlere Göz Atın
                </Link>
              </div>
              <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                <div 
                  v-for="favorite in recentFavorites" 
                  :key="favorite.id"
                  class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer"
                  @click="$inertia.visit(`/customer/urunler/${favorite.id}`)"
                >
                  <div class="aspect-square bg-white rounded-lg mb-3 overflow-hidden">
                    <img 
                      v-if="favorite.image_url"
                      :src="favorite.image_url" 
                      :alt="favorite.name"
                      class="w-full h-full object-cover"
                    >
                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                      <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                  </div>
                  <h4 class="font-medium text-sm text-gray-900 mb-1 line-clamp-2">{{ favorite.name }}</h4>
                  <p class="font-bold text-blue-600">₺{{ formatMoney(favorite.price) }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="bg-white rounded-lg shadow-md">
            <div class="p-6 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">Hızlı İşlemler</h3>
            </div>
            <div class="p-6">
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <Link 
                  href="/customer/urunler" 
                  class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg hover:from-blue-100 hover:to-blue-200 transition-all duration-200 group"
                >
                  <div class="p-2 bg-blue-500 rounded-lg group-hover:bg-blue-600 transition-colors">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                  </div>
                  <span class="font-medium text-blue-900 ml-3">Alışverişe Başla</span>
                </Link>
                
                <Link 
                  href="/customer/favorilerim" 
                  class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg hover:from-purple-100 hover:to-purple-200 transition-all duration-200 group"
                >
                  <div class="p-2 bg-purple-500 rounded-lg group-hover:bg-purple-600 transition-colors">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                  </div>
                  <span class="font-medium text-purple-900 ml-3">Favorilerim</span>
                </Link>
                
                <Link 
                  href="/customer/siparislerim" 
                  class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg hover:from-green-100 hover:to-green-200 transition-all duration-200 group"
                >
                  <div class="p-2 bg-green-500 rounded-lg group-hover:bg-green-600 transition-colors">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                  </div>
                  <span class="font-medium text-green-900 ml-3">Siparişlerim</span>
                </Link>
                
                <Link 
                  href="/customer/profilim" 
                  class="flex items-center p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg hover:from-orange-100 hover:to-orange-200 transition-all duration-200 group"
                >
                  <div class="p-2 bg-orange-500 rounded-lg group-hover:bg-orange-600 transition-colors">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <span class="font-medium text-orange-900 ml-3">Profilim</span>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import LoadingSpinner from '@/Components/LoadingSpinner.vue';
import Toaster from '@/Components/Toaster.vue';

// Reactive data
const isLoading = ref(true);
const selectedPeriod = ref('all');
const statistics = ref({});
const recentOrders = ref([]);
const recentFavorites = ref([]);
const userInfo = ref({});
const toaster = ref(null);

// Load dashboard data
const loadDashboardData = async () => {
  try {
    isLoading.value = true;
    
    const response = await fetch('/customer/dashboard-data', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    
    if (data.success) {
      statistics.value = data.data.statistics;
      recentOrders.value = data.data.recent_orders;
      recentFavorites.value = data.data.recent_favorites;
      userInfo.value = data.data.user_info;
    } else {
      throw new Error(data.error || 'Dashboard verileri yüklenemedi');
    }
  } catch (error) {
    console.error('Dashboard data error:', error);
    toaster.value?.error('Dashboard verileri yüklenirken bir hata oluştu');
  } finally {
    isLoading.value = false;
  }
};

// Load statistics by period
const loadStatisticsByPeriod = async () => {
  if (selectedPeriod.value === 'all') {
    await loadDashboardData();
    return;
  }

  try {
    const response = await fetch(`/customer/statistics-by-period?period=${selectedPeriod.value}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    
    if (data.success) {
      // Update only the period-related statistics
      statistics.value = {
        ...statistics.value,
        total_orders: data.data.total_orders,
        total_spent: data.data.total_spent,
        average_order_value: data.data.average_order_value
      };
    } else {
      throw new Error(data.error || 'Dönem verileri yüklenemedi');
    }
  } catch (error) {
    console.error('Period statistics error:', error);
    toaster.value?.error('Dönem verileri yüklenirken bir hata oluştu');
  }
};

// Format money
const formatMoney = (amount) => {
  if (!amount) return '0,00';
  return new Intl.NumberFormat('tr-TR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(amount);
};

// Get status class
const getStatusClass = (status) => {
  const classes = {
    'bekliyor': 'bg-yellow-100 text-yellow-800',
    'hazırlanıyor': 'bg-blue-100 text-blue-800',
    'kargolandı': 'bg-purple-100 text-purple-800',
    'teslim edildi': 'bg-green-100 text-green-800',
    'iptal edildi': 'bg-red-100 text-red-800',
    'iade edildi': 'bg-gray-100 text-gray-800',
    'kısmi iade': 'bg-orange-100 text-orange-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

// Get status text
const getStatusText = (status) => {
  const texts = {
    'bekliyor': 'Bekliyor',
    'hazırlanıyor': 'Hazırlanıyor',
    'kargolandı': 'Kargoda',
    'teslim edildi': 'Teslim Edildi',
    'iptal edildi': 'İptal Edildi',
    'iade edildi': 'İade Edildi',
    'kısmi iade': 'Kısmi İade'
  };
  return texts[status] || status;
};

// Load data on mount
onMounted(() => {
  loadDashboardData();
});
</script>

<style>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
