<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Sipariş Tamamlandı</h1>
              <p class="mt-1 text-sm text-gray-600">Siparişiniz başarıyla alındı</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <div class="max-w-3xl mx-auto">
        <!-- Success Message -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-lg font-medium text-green-800">Siparişiniz Başarıyla Alındı!</h3>
              <div class="mt-2 text-sm text-green-700">
                <p>Sipariş numaranız: <span class="font-semibold">{{ order.order_number }}</span></p>
                <p>Sipariş tarihi: {{ formatDate(order.created_at) }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Sipariş Detayları</h2>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Order Info -->
              <div>
                <h3 class="font-medium text-gray-900 mb-3">Sipariş Bilgileri</h3>
                <dl class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <dt class="text-gray-600">Sipariş No:</dt>
                    <dd class="font-medium text-gray-900">{{ order.order_number }}</dd>
                  </div>
                  <div class="flex justify-between">
                    <dt class="text-gray-600">Durum:</dt>
                    <dd>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                            :class="getStatusClass(order.status)">
                        {{ getStatusText(order.status) }}
                      </span>
                    </dd>
                  </div>
                  <div class="flex justify-between">
                    <dt class="text-gray-600">Ödeme Yöntemi:</dt>
                    <dd class="font-medium text-gray-900">{{ getPaymentMethodText(order.payment_method) }}</dd>
                  </div>
                  <div class="flex justify-between">
                    <dt class="text-gray-600">Toplam Tutar:</dt>
                    <dd class="font-medium text-green-600">{{ formatPrice(order.total) }}</dd>
                  </div>
                </dl>
              </div>

              <!-- Shipping Address -->
              <div>
                <h3 class="font-medium text-gray-900 mb-3">Teslimat Adresi</h3>
                <div class="text-sm text-gray-600 space-y-1">
                  <p class="font-medium text-gray-900">{{ order.shipping_address.address_name }}</p>
                  <p>{{ order.shipping_address.name }} {{ order.shipping_address.lastname }}</p>
                  <p>{{ order.shipping_address.address }}</p>
                  <p>{{ order.shipping_address.district }}, {{ order.shipping_address.city }}</p>
                  <p v-if="order.shipping_address.postal_code">{{ order.shipping_address.postal_code }}</p>
                  <p>{{ order.shipping_address.phone }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Instructions -->
        <div v-if="order.payment_method !== 'kredi_karti'" class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-lg font-medium text-blue-800 mb-3">Ödeme Talimatları</h3>
              
              <div v-if="order.payment_method === 'cari_hesap'" class="text-sm text-blue-700">
                <p class="mb-2">Siparişiniz cari hesabınıza kaydedilmiştir. Ödeme işlemlerini daha sonra gerçekleştirebilirsiniz.</p>
                <p>Sipariş durumunuzu "Siparişlerim" sayfasından takip edebilirsiniz.</p>
              </div>

              <div v-else-if="order.payment_method === 'havale'" class="text-sm text-blue-700">
                <p class="mb-4">Siparişinizi tamamlamak için aşağıdaki banka hesaplarından birine ödeme yapabilirsiniz:</p>
                
                <div v-if="bankInfo && Object.keys(bankInfo).length > 0" class="space-y-4">
                  <div v-for="(bank, key) in bankInfo" :key="key" class="bg-white rounded-lg p-4 border border-blue-200">
                    <h4 class="font-medium text-blue-900 mb-2">{{ bank.name }}</h4>
                    <dl class="space-y-1 text-xs">
                      <div class="flex justify-between">
                        <dt>Hesap Sahibi:</dt>
                        <dd class="font-medium">{{ bank.account_holder }}</dd>
                      </div>
                      <div class="flex justify-between">
                        <dt>Hesap No:</dt>
                        <dd class="font-medium">{{ bank.account_number }}</dd>
                      </div>
                      <div class="flex justify-between">
                        <dt>IBAN:</dt>
                        <dd class="font-medium">{{ bank.iban }}</dd>
                      </div>
                    </dl>
                  </div>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                  <p class="text-xs text-yellow-800">
                    <strong>Önemli:</strong> Havale/EFT yaparken açıklama kısmına mutlaka sipariş numaranızı 
                    (<strong>{{ order.order_number }}</strong>) yazınız.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Sipariş Edilen Ürünler</h2>
          </div>
          
          <div class="p-6">
            <div class="space-y-4">
              <div
                v-for="item in order.order_items"
                :key="item.id"
                class="flex items-center space-x-4 py-4 border-b border-gray-100 last:border-b-0"
              >
                <div class="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden">
                  <img
                    v-if="item.product?.main_image"
                    :src="item.product.main_image"
                    :alt="item.name"
                    class="w-full h-full object-cover"
                  />
                  <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="text-sm font-medium text-gray-900">{{ item.name }}</h3>
                  <p class="text-sm text-gray-600">{{ item.quantity }} adet × {{ formatPrice(item.price) }}</p>
                </div>
                <div class="flex-shrink-0">
                  <p class="text-sm font-medium text-gray-900">{{ formatPrice(item.price * item.quantity) }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <Link
            :href="route('customer.siparislerim')"
            class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Siparişlerim
          </Link>
          <Link
            :href="route('customer.urunler')"
            class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Alışverişe Devam Et
          </Link>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'

// Props
const props = defineProps({
  order: Object,
  companyInfo: Object,
  bankInfo: Object,
})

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
  switch (status) {
    case 'bekliyor':
      return 'Beklemede'
    case 'hazirlaniyor':
      return 'Hazırlanıyor'
    case 'kargolandi':
      return 'Kargolandı'
    case 'teslim_edildi':
      return 'Teslim Edildi'
    case 'iptal_edildi':
      return 'İptal Edildi'
    default:
      return status
  }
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
</script>