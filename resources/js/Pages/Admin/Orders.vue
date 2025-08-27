<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Siparişler</h1>
              <p class="mt-1 text-sm text-gray-600">Müşteri siparişlerini yönetin</p>
            </div>
            <div class="flex items-center space-x-3">
              <button
                @click="refreshOrders"
                :disabled="loading"
                class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:border-gray-300 focus:ring ring-gray-200 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg v-if="!loading" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <svg v-else class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Yenile
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-md">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Toplam Sipariş</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.total_orders || 0 }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center justify-center w-8 h-8 bg-yellow-100 rounded-md">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Bekleyen</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.pending_orders || 0 }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center justify-center w-8 h-8 bg-green-100 rounded-md">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Teslim Edildi</dt>
                <dd class="text-lg font-medium text-gray-900">{{ stats.delivered_orders || 0 }}</dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center justify-center w-8 h-8 bg-emerald-100 rounded-md">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Toplam Tutar</dt>
                <dd class="text-lg font-medium text-gray-900">{{ formatPrice(stats.total_revenue || 0) }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters & Search -->
    <div class="w-full px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4">
          <!-- Search -->
          <div class="lg:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
            <div class="relative">
              <input
                v-model="filters.search"
                @input="debouncedSearch"
                type="text"
                placeholder="Sipariş numarası, müşteri adı..."
                class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
              >
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
            </div>
          </div>

          <!-- Status Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
            <select 
              v-model="filters.status" 
              @change="loadOrders"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Tümü</option>
              <option value="bekliyor">Bekliyor</option>
              <option value="hazırlanıyor">Hazırlanıyor</option>
              <option value="kargolandı">Kargolandı</option>
              <option value="teslim edildi">Teslim Edildi</option>
              <option value="iptal edildi">İptal Edildi</option>
              <option value="iade edildi">İade Edildi</option>
            </select>
          </div>

          <!-- Payment Status -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Ödeme</label>
            <select 
              v-model="filters.is_paid" 
              @change="loadOrders"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Tümü</option>
              <option value="1">Ödendi</option>
              <option value="0">Ödenmedi</option>
            </select>
          </div>

          <!-- Payment Method -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Ödeme Yöntemi</label>
            <select 
              v-model="filters.payment_method" 
              @change="loadOrders"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Tümü</option>
              <option value="kredi_karti">Kredi Kartı</option>
              <option value="havale">Havale</option>
              <option value="cari_hesap">Cari Hesap</option>
            </select>
          </div>

          <!-- Date From -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi</label>
            <input
              v-model="filters.date_from"
              @change="loadOrders"
              type="date"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
          </div>

          <!-- Date To -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi</label>
            <input
              v-model="filters.date_to"
              @change="loadOrders"
              type="date"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
          </div>
        </div>

        <!-- Clear Filters -->
        <div class="mt-4 flex justify-end">
          <button
            @click="clearFilters"
            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Filtreleri Temizle
          </button>
        </div>
      </div>
    </div>

    <!-- Orders List -->
    <div class="w-full px-4 sm:px-6 lg:px-8 relative z-20">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Loading State -->
        <div v-if="loading" class="flex items-center justify-center py-12">
          <LoadingSpinner />
        </div>

        <!-- Empty State -->
        <div v-else-if="orders.data && orders.data.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Sipariş bulunamadı</h3>
          <p class="mt-1 text-sm text-gray-500">Filtrelere uygun sipariş bulunmuyor.</p>
        </div>

        <!-- Orders Table -->
        <div v-else class="overflow-visible isolate">
          <div class="overflow-x-auto overflow-y-visible">
            <table class="min-w-full divide-y divide-gray-200 isolate">
              <thead class="bg-gray-50 sticky top-0 z-10">
                <tr>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <button @click="toggleSort('order_number')" class="flex items-center space-x-1 hover:text-gray-700">
                      <span>Sipariş No</span>
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                      </svg>
                    </button>
                  </th>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Müşteri
                  </th>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <button @click="toggleSort('total')" class="flex items-center space-x-1 hover:text-gray-700">
                      <span>Tutar</span>
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                      </svg>
                    </button>
                  </th>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Durum
                  </th>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ödeme
                  </th>
                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <button @click="toggleSort('created_at')" class="flex items-center space-x-1 hover:text-gray-700">
                      <span>Tarih</span>
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                      </svg>
                    </button>
                  </th>
                  <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">İşlemler</span>
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div>
                        <div class="text-sm font-medium text-gray-900">
                          {{ order.order_number }}
                        </div>
                        <div class="text-sm text-gray-500">
                          {{ order.order_items?.length || 0 }} ürün
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div>
                      <div class="text-sm font-medium text-gray-900">
                        {{ order.user?.name }} {{ order.user?.lastname }}
                      </div>
                      <div class="text-sm text-gray-500">
                        {{ order.user?.email }}
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">
                      {{ formatPrice(order.total) }}
                    </div>
                    <div class="text-sm text-gray-500">
                      {{ order.payment_method ? getPaymentMethodText(order.payment_method) : '-' }}
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="getStatusBadgeClass(order.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                      {{ getStatusText(order.status) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="relative">
                      <button
                        @click="togglePaymentDropdown(order.id, $event)"
                        data-dropdown-button="payment"
                        :class="order.is_paid ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200'"
                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full cursor-pointer transition-colors duration-150"
                      >
                        {{ order.is_paid ? 'Ödendi' : 'Ödenmedi' }}
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                      </button>
                      
                      <!-- Payment Status Dropdown -->
                      <div 
                        v-if="paymentDropdownOpenId === order.id"
                        :data-dropdown-content="`payment-${order.id}`"
                        class="w-48 bg-white rounded-md shadow-2xl border border-gray-200"
                        style="position: fixed; z-index: 999999;"
                        @click.stop
                      >
                        <div class="py-1">
                          <div class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Ödeme Durumu</div>
                          <button
                            v-if="!order.is_paid"
                            @click="changePaymentStatus(order, true)"
                            class="block w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-gray-100"
                          >
                            Ödendi
                          </button>
                          <button
                            v-if="order.is_paid"
                            @click="changePaymentStatus(order, false)"
                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                          >
                            Ödenmedi
                          </button>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ formatDate(order.created_at) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <!-- Detay Görüntüle -->
                      <button
                        @click="viewOrder(order)"
                        class="text-blue-600 hover:text-blue-900 p-1.5 rounded-md hover:bg-blue-50 transition-colors"
                        title="Sipariş Detayı"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </button>

                      <!-- PDF İndir -->
                      <button
                        @click="generatePDF(order)"
                        class="text-green-600 hover:text-green-900 p-1.5 rounded-md hover:bg-green-50 transition-colors"
                        title="PDF İndir"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                      </button>

                      <!-- Durum Değiştir -->
                      <div class="relative">
                        <button
                          @click="toggleStatusDropdown(order.id, $event)"
                          data-dropdown-button="status"
                          :disabled="!order.is_paid"
                          :class="[
                            'p-1.5 rounded-md transition-colors',
                            order.is_paid 
                              ? 'text-purple-600 hover:text-purple-900 hover:bg-purple-50' 
                              : 'text-gray-400 cursor-not-allowed'
                          ]"
                          title="Durum Değiştir"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                          </svg>
                        </button>
                        <div 
                          v-if="statusDropdownOpenId === order.id"
                          :data-dropdown-content="`status-${order.id}`"
                          class="w-48 bg-white rounded-md shadow-2xl border border-gray-200"
                          style="position: fixed; z-index: 999999;"
                          @click.stop
                        >
                          <div class="py-1">
                            <div class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Durum Seçin</div>
                            <button
                              v-if="order.status !== ORDER_STATUS.BEKLIYOR"
                              @click="changeStatus(order, ORDER_STATUS.BEKLIYOR)"
                              class="block w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-gray-100"
                            >
                              Bekliyor
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.HAZIRLANIYOR"
                              @click="changeStatus(order, ORDER_STATUS.HAZIRLANIYOR)"
                              class="block w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-gray-100"
                            >
                              Hazırlanıyor
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.KARGOLANDI"
                              @click="changeStatus(order, ORDER_STATUS.KARGOLANDI)"
                              class="block w-full text-left px-4 py-2 text-sm text-purple-600 hover:bg-gray-100"
                            >
                              Kargolandı
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.TESLIM_EDILDI"
                              @click="changeStatus(order, ORDER_STATUS.TESLIM_EDILDI)"
                              class="block w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-gray-100"
                            >
                              Teslim Edildi
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.IPTAL_EDILDI"
                              @click="changeStatus(order, ORDER_STATUS.IPTAL_EDILDI)"
                              class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                            >
                              İptal Edildi
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.IADE_EDILDI"
                              @click="changeStatus(order, ORDER_STATUS.IADE_EDILDI)"
                              class="block w-full text-left px-4 py-2 text-sm text-orange-600 hover:bg-gray-100"
                            >
                              İade Edildi
                            </button>
                            <button
                              v-if="order.status !== ORDER_STATUS.KISMI_IADE"
                              @click="changeStatus(order, ORDER_STATUS.KISMI_IADE)"
                              class="block w-full text-left px-4 py-2 text-sm text-pink-600 hover:bg-gray-100"
                            >
                              Kısmi İade
                            </button>
                          </div>
                        </div>
                      </div>

                      <!-- İptal Et -->
                      <button
                        @click="cancelOrder(order)"
                        v-if="![ORDER_STATUS.KARGOLANDI, ORDER_STATUS.TESLIM_EDILDI, ORDER_STATUS.IPTAL_EDILDI].includes(order.status)"
                        class="text-orange-600 hover:text-orange-900 p-1.5 rounded-md hover:bg-orange-50 transition-colors"
                        title="Siparişi İptal Et"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                      </button>

                      <!-- Sil (Sadece iptal edilmiş veya iade edilmiş siparişler için) -->
                      <button
                        v-if="[ORDER_STATUS.IPTAL_EDILDI, ORDER_STATUS.IADE_EDILDI].includes(order.status)"
                        @click="deleteOrder(order)"
                        class="text-red-600 hover:text-red-900 p-1.5 rounded-md hover:bg-red-50 transition-colors"
                        title="İptal/İade Edilmiş Siparişi Sil"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </button>
                      <!-- Disabled Sil (İptal edilmemiş siparişler için) -->
                      <button
                        v-else
                        disabled
                        class="text-gray-300 cursor-not-allowed p-1.5 rounded-md"
                        title="Sadece iptal edilmiş veya iade edilmiş siparişler silinebilir"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="orders.data && orders.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
          <Pagination
            :currentPage="orders.current_page"
            :totalPages="orders.last_page"
            :total="orders.total"
            :perPage="orders.per_page"
            @page-changed="handlePageChange"
            @limit-changed="handleLimitChange"
          />
        </div>
      </div>
    </div>

    <!-- Order Detail Modal -->
    <OrderDetailModal
      :show="showDetailModal"
      :order="selectedOrder"
      @close="showDetailModal = false"
      @updated="onOrderUpdated"
    />

    <!-- Order Edit Modal -->
    <OrderEditModal
      :show="showEditModal"
      :order="selectedOrder"
      @close="showEditModal = false"
      @updated="onOrderUpdated"
    />

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="showConfirmModal"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :type="confirmModal.type"
      :loading="confirmModal.loading"
      @confirm="confirmModal.onConfirm"
      @cancel="showConfirmModal = false"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted, onBeforeUnmount, nextTick } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import OrderDetailModal from '@/Components/Admin/Orders/OrderDetailModal.vue'
import OrderEditModal from '@/Components/Admin/Orders/OrderEditModal.vue'

// Reactive state
const loading = ref(false)
const orders = ref({ 
  data: [], 
  total: 0, 
  current_page: 1, 
  per_page: 10, 
  last_page: 1 
})
const stats = ref({
  total: 0,
  pending: 0,
  completed: 0,
  total_amount: 0
})

// Modals
const showDetailModal = ref(false)
const showEditModal = ref(false)
const showConfirmModal = ref(false)
const selectedOrder = ref(null)

// Dropdown
const statusDropdownOpenId = ref(null)
const paymentDropdownOpenId = ref(null)

// Toast reference
const toaster = ref(null)

// Confirm modal state
const confirmModal = reactive({
  title: '',
  message: '',
  type: 'danger',
  loading: false,
  onConfirm: null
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

// Filters
const filters = reactive({
  search: '',
  status: '',
  is_paid: '',
  payment_method: '',
  date_from: '',
  date_to: '',
  sort_by: 'created_at',
  sort_order: 'desc',
  page: 1,
  limit: 10
})

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadOrders()
  }, 500)
}

// Methods
const loadOrders = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== '') {
        params.append(key, value)
      }
    })

    const response = await fetch(`/admin/orders-data?${params.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      throw new Error('Siparişler yüklenemedi')
    }

    const data = await response.json()
    orders.value = {
      data: data.data,
      total: data.pagination.total,
      current_page: data.pagination.current_page,
      per_page: data.pagination.per_page,
      last_page: data.pagination.last_page
    }

    // Close any open dropdown
    statusDropdownOpenId.value = null
  } catch (error) {
    console.error('Orders loading error:', error)
    toaster.value?.error('Siparişler yüklenirken hata oluştu: ' + error.message)
  } finally {
    loading.value = false
  }
}

const loadStats = async () => {
  try {
    const response = await fetch('/admin/orders-stats', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (response.ok) {
      const data = await response.json()
      stats.value = data.data || data
    } else {
      console.error('Stats API error:', response.status, response.statusText)
    }
  } catch (error) {
    console.error('Stats loading error:', error)
  }
}

const refreshOrders = () => {
  loadOrders()
  loadStats()
}

const clearFilters = () => {
  Object.keys(filters).forEach(key => {
    if (key !== 'sort_by' && key !== 'sort_order' && key !== 'limit') {
      filters[key] = ''
    }
  })
  filters.page = 1
  loadOrders()
}

const toggleSort = (field) => {
  if (filters.sort_by === field) {
    filters.sort_order = filters.sort_order === 'asc' ? 'desc' : 'asc'
  } else {
    filters.sort_by = field
    filters.sort_order = 'asc'
  }
  loadOrders()
}

const handlePageChange = (page) => {
  filters.page = page
  loadOrders()
}

const handleLimitChange = (limit) => {
  filters.limit = limit
  filters.page = 1
  loadOrders()
}

const toggleStatusDropdown = (orderId, event) => {
  paymentDropdownOpenId.value = null // Diğer dropdown'ı kapat
  statusDropdownOpenId.value = statusDropdownOpenId.value === orderId ? null : orderId
  
  if (statusDropdownOpenId.value) {
    nextTick(() => {
      const button = event.target.closest('[data-dropdown-button]')
      const dropdown = document.querySelector(`[data-dropdown-content="status-${orderId}"]`)
      if (dropdown && button) {
        const style = getDropdownStyle(button)
        Object.assign(dropdown.style, style)
      }
    })
  }
}

const togglePaymentDropdown = (orderId, event) => {
  statusDropdownOpenId.value = null // Diğer dropdown'ı kapat
  paymentDropdownOpenId.value = paymentDropdownOpenId.value === orderId ? null : orderId
  
  if (paymentDropdownOpenId.value) {
    nextTick(() => {
      const button = event.target.closest('[data-dropdown-button]')
      const dropdown = document.querySelector(`[data-dropdown-content="payment-${orderId}"]`)
      if (dropdown && button) {
        const style = getDropdownStyle(button)
        Object.assign(dropdown.style, style)
      }
    })
  }
}

// Order actions
const viewOrder = (order) => {
  selectedOrder.value = order
  showDetailModal.value = true
  statusDropdownOpenId.value = null
  paymentDropdownOpenId.value = null
  paymentDropdownOpenId.value = null
}

const editOrder = (order) => {
  selectedOrder.value = order
  showEditModal.value = true
  statusDropdownOpenId.value = null
}

// YENİ METODLAR - ORDER MODEL STATUS SABITLERINI KULLANARAK

// Sipariş ödeme durumu değiştirme (YENİ - DROPDOWN İÇİN)
const changePaymentStatus = (order, isPaid) => {
  paymentDropdownOpenId.value = null
  
  const action = isPaid ? 'ödendi' : 'ödenmedi'
  confirmModal.title = 'Ödeme Durumu Değişikliği'
  confirmModal.message = `${order.order_number} numaralı siparişi "${action}" olarak işaretlemek istediğinizden emin misiniz?`
  confirmModal.type = isPaid ? 'success' : 'warning'
  confirmModal.onConfirm = async () => {
    confirmModal.loading = true
    try {
      const response = await fetch(`/admin/siparisler/${order.id}/payment-status`, {
        method: 'PATCH',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({ is_paid: isPaid })
      })

      const data = await response.json()
      
      if (data.success) {
        toaster.value?.success(`Ödeme durumu "${action}" olarak güncellendi`)
        loadOrders()
        loadStats()
      } else {
        throw new Error(data.message || 'Ödeme durumu güncellenemedi')
      }
    } catch (error) {
      toaster.value?.error('Ödeme durumu güncelleme hatası: ' + error.message)
    } finally {
      confirmModal.loading = false
      showConfirmModal.value = false
    }
  }
  showConfirmModal.value = true
}

// Sipariş iptal etme (YENİ)
const cancelOrder = (order) => {
  confirmModal.title = 'Sipariş İptali'
  confirmModal.message = `${order.order_number} numaralı siparişi iptal etmek istediğinizden emin misiniz? Bu işlem geri alınamaz ve sipariş durumu "İptal Edildi" olarak değiştirilecektir.`
  confirmModal.type = 'danger'
  confirmModal.onConfirm = async () => {
    confirmModal.loading = true
    try {
      const response = await fetch(`/admin/siparisler/${order.id}/cancel`, {
        method: 'PATCH',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({ 
          reason: 'Admin tarafından iptal edildi',
          status: 'iptal edildi'
        })
      })

      const data = await response.json()
      
      if (data.success) {
        toaster.value?.success('Sipariş başarıyla iptal edildi')
        loadOrders()
        loadStats()
      } else {
        throw new Error(data.message || 'Sipariş iptal edilemedi')
      }
    } catch (error) {
      toaster.value?.error('Sipariş iptal hatası: ' + error.message)
    } finally {
      confirmModal.loading = false
      showConfirmModal.value = false
    }
  }
  showConfirmModal.value = true
}

// Sipariş kalıcı silme (YENİ - Sadece iptal edilmiş veya iade edilmiş siparişler)
const deleteOrder = (order) => {
  // Güvenlik kontrolü: Sadece iptal edilmiş veya iade edilmiş siparişler silinebilir
  const cancelledStatuses = ['iptal edildi', 'iptal_edildi', 'iade edildi', 'iade_edildi']
  if (!cancelledStatuses.includes(order.status)) {
    toaster.value?.error('Sadece iptal edilmiş veya iade edilmiş siparişler silinebilir!')
    return
  }

  confirmModal.title = 'Sipariş Kalıcı Silme'
  const statusText = order.status.includes('iptal') ? 'iptal edilmiş' : 'iade edilmiş'
  confirmModal.message = `${order.order_number} numaralı ${statusText} siparişi kalıcı olarak silmek istediğinizden emin misiniz? Bu işlem GERİ ALINAMAZ ve tüm sipariş verileri tamamen silinecektir!`
  confirmModal.type = 'danger'
  confirmModal.onConfirm = async () => {
    confirmModal.loading = true
    try {
      const response = await fetch(`/admin/siparisler/${order.id}`, {
        method: 'DELETE',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({ 
          delete_reason: 'Admin tarafından kalıcı olarak silindi'
        })
      })

      const data = await response.json()
      
      if (data.success) {
        toaster.value?.success('Sipariş kalıcı olarak silindi')
        loadOrders()
        loadStats()
      } else {
        throw new Error(data.message || 'Sipariş silinemedi')
      }
    } catch (error) {
      toaster.value?.error('Sipariş silme hatası: ' + error.message)
    } finally {
      confirmModal.loading = false
      showConfirmModal.value = false
    }
  }
  showConfirmModal.value = true
}

// Sipariş durum değiştirme - YENİ METOD
const changeStatus = async (order, newStatus) => {
  statusDropdownOpenId.value = null
  paymentDropdownOpenId.value = null
  
  confirmModal.title = 'Durum Değişikliği'
  confirmModal.message = `${order.order_number} numaralı siparişin durumunu "${getStatusText(newStatus)}" olarak değiştirmek istediğinizden emin misiniz?`
  confirmModal.type = 'info'
  confirmModal.onConfirm = async () => {
    confirmModal.loading = true
    try {
      const response = await fetch(`/admin/siparisler/${order.id}/status`, {
        method: 'PATCH',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({ status: newStatus })
      })

      const data = await response.json()
      
      if (data.success) {
        toaster.value?.success(`Sipariş durumu "${getStatusText(newStatus)}" olarak güncellendi`)
        loadOrders()
        loadStats()
      } else {
        throw new Error(data.message || 'Durum güncelleme başarısız')
      }
    } catch (error) {
      toaster.value?.error('Durum güncelleme hatası: ' + error.message)
    } finally {
      confirmModal.loading = false
      showConfirmModal.value = false
    }
  }
  showConfirmModal.value = true
}

const generatePDF = async (order) => {
  try {
    // PDF export URL'ini oluştur
    const pdfUrl = `/admin/siparisler/${order.id}/pdf`
    
    // PDF'i yeni pencerede aç (download başlatır)
    window.open(pdfUrl, '_blank')
    
    toaster.value?.success('PDF indirme başlatıldı')
  } catch (error) {
    toaster.value?.error('PDF indirme hatası: ' + error.message)
  }
}

const onOrderUpdated = () => {
  loadOrders()
  loadStats()
}

// Utility functions
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0)
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getStatusText = (status) => {
  const statusMap = {
    'bekliyor': 'Bekliyor',
    'hazirlaniyor': 'Hazırlanıyor',
    'kargolandi': 'Kargolandı',
    'teslim_edildi': 'Teslim Edildi',
    'iptal_edildi': 'İptal Edildi',
    'iade_edildi': 'İade Edildi',
    'kismi_iade': 'Kısmi İade'
  }
  return statusMap[status] || status
}

const getStatusBadgeClass = (status) => {
  const classMap = {
    'bekliyor': 'bg-yellow-100 text-yellow-800',
    'hazirlaniyor': 'bg-blue-100 text-blue-800',
    'kargolandi': 'bg-purple-100 text-purple-800',
    'teslim_edildi': 'bg-green-100 text-green-800',
    'iptal_edildi': 'bg-red-100 text-red-800',
    'iade_edildi': 'bg-orange-100 text-orange-800',
    'kismi_iade': 'bg-pink-100 text-pink-800'
  }
  return classMap[status] || 'bg-gray-100 text-gray-800'
}

const getPaymentMethodText = (method) => {
  const methodMap = {
    'kredi_karti': 'Kredi Kartı',
    'havale': 'Havale',
    'cari_hesap': 'Cari Hesap'
  }
  return methodMap[method] || method
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
  // Dropdown butonları ve dropdown içeriği dışındaki tıklamalar için kapat
  const isDropdownButton = event.target.closest('[data-dropdown-button]')
  const isDropdownContent = event.target.closest('[data-dropdown-content]')
  
  if (!isDropdownButton && !isDropdownContent) {
    statusDropdownOpenId.value = null
    paymentDropdownOpenId.value = null
  }
}

// Dropdown positioning
const getDropdownStyle = (buttonElement) => {
  if (!buttonElement) return {}
  
  const rect = buttonElement.getBoundingClientRect()
  const viewportHeight = window.innerHeight
  const dropdownHeight = 200 // Approximate dropdown height
  
  // Check if there's enough space below
  const spaceBelow = viewportHeight - rect.bottom
  const spaceAbove = rect.top
  
  if (spaceBelow >= dropdownHeight) {
    // Show below
    return {
      position: 'fixed',
      top: rect.bottom + 5 + 'px',
      right: (window.innerWidth - rect.right) + 'px',
      zIndex: 999999
    }
  } else if (spaceAbove >= dropdownHeight) {
    // Show above
    return {
      position: 'fixed',
      bottom: (viewportHeight - rect.top + 5) + 'px',
      right: (window.innerWidth - rect.right) + 'px',
      zIndex: 999999
    }
  } else {
    // Show in viewport center
    return {
      position: 'fixed',
      top: '50%',
      left: '50%',
      transform: 'translate(-50%, -50%)',
      zIndex: 999999
    }
  }
}

// Lifecycle
onMounted(() => {
  loadOrders()
  loadStats()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
