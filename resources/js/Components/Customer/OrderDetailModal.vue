<template>
  <!-- Modal Backdrop -->
  <div
    v-if="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    @click="$emit('close')"
  >
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
      <!-- Background overlay -->
      <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

      <!-- Modal panel -->
      <div
        class="inline-block w-full max-w-4xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-lg"
        @click.stop
      >
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-gray-200">
          <div>
            <h3 class="text-lg font-medium text-gray-900">
              Sipariş Detayı
            </h3>
            <p v-if="order" class="mt-1 text-sm text-gray-600">
              Sipariş #{{ order.order_number }}
            </p>
          </div>
          <button
            @click="$emit('close')"
            class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
          >
            <span class="sr-only">Kapat</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div v-if="order" class="py-4 max-h-96 overflow-y-auto">
          <!-- Order Info -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Order Details -->
            <div>
              <h4 class="font-medium text-gray-900 mb-3">Sipariş Bilgileri</h4>
              <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <dt class="text-gray-600">Sipariş No:</dt>
                  <dd class="font-medium text-gray-900">{{ order.order_number }}</dd>
                </div>
                <div class="flex justify-between">
                  <dt class="text-gray-600">Tarih:</dt>
                  <dd class="text-gray-900">{{ formatDate(order.created_at) }}</dd>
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
                  <dd class="text-gray-900">{{ getPaymentMethodText(order.payment_method) }}</dd>
                </div>
                <div class="flex justify-between">
                  <dt class="text-gray-600">Ödeme Durumu:</dt>
                  <dd>
                    <span v-if="order.is_paid" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Ödendi
                    </span>
                    <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                      Ödenmedi
                    </span>
                  </dd>
                </div>
                <div v-if="order.tracking_number" class="flex justify-between">
                  <dt class="text-gray-600">Kargo Takip No:</dt>
                  <dd class="font-medium text-blue-600">{{ order.tracking_number }}</dd>
                </div>
              </dl>
            </div>

            <!-- Shipping Address -->
            <div>
              <h4 class="font-medium text-gray-900 mb-3">Teslimat Adresi</h4>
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

          <!-- Order Items -->
          <div class="mb-6">
            <h4 class="font-medium text-gray-900 mb-3">Sipariş Edilen Ürünler</h4>
            <div class="border border-gray-200 rounded-lg overflow-hidden">
              <div class="divide-y divide-gray-200">
                <div
                  v-for="item in order.order_items"
                  :key="item.id"
                  class="flex items-center space-x-4 p-4"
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 min-w-0">
                    <h5 class="text-sm font-medium text-gray-900">{{ item.name }}</h5>
                    <p class="text-sm text-gray-600">{{ item.quantity }} adet × {{ formatPrice(item.price) }}</p>
                  </div>
                  <div class="flex-shrink-0">
                    <p class="text-sm font-medium text-gray-900">{{ formatPrice(item.price * item.quantity) }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Totals -->
          <div class="border-t border-gray-200 pt-4">
            <div class="space-y-2">
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Ara Toplam:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(order.subtotal) }}</span>
              </div>
              
              <!-- İskontolar (eğer varsa) -->
              <div v-if="getDiscountAmount(order) > 0" class="flex justify-between text-sm">
                <span class="text-gray-600">İskontolar:</span>
                <span class="font-medium text-red-600">-{{ formatPrice(getDiscountAmount(order)) }}</span>
              </div>
              
              <!-- Net Toplam (iskonto sonrası) -->
              <div v-if="getDiscountAmount(order) > 0" class="flex justify-between text-sm">
                <span class="text-gray-600">Net Toplam:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(getNetTotal(order)) }}</span>
              </div>
              
              <div v-if="order.tax_price > 0" class="flex justify-between text-sm">
                <span class="text-gray-600">KDV:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(order.tax_price) }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Kargo:</span>
                <span class="font-medium" :class="order.shipping_price > 0 ? 'text-gray-900' : 'text-green-600'">
                  {{ order.shipping_price > 0 ? formatPrice(order.shipping_price) : 'Ücretsiz' }}
                </span>
              </div>
              <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                <span class="text-gray-900">Toplam:</span>
                <span class="text-green-600">{{ formatPrice(order.total) }}</span>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div v-if="order.notes" class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h4 class="font-medium text-gray-900 mb-2">Sipariş Notu</h4>
            <p class="text-sm text-gray-600">{{ order.notes }}</p>
          </div>
        </div>

        <!-- Footer -->
        <div class="pt-4 border-t border-gray-200 bg-gray-50 -mx-6 -mb-6 px-6 py-4 rounded-b-lg">
          <div class="flex justify-end">
            <button
              @click="$emit('close')"
              class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Kapat
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Props
const props = defineProps({
  show: Boolean,
  order: Object,
})

// Emits
const emit = defineEmits(['close'])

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

// İskonto tutarını hesapla
const getDiscountAmount = (order) => {
  if (!order || !order.cart_summary) return 0
  return order.cart_summary.total_discounts || 0
}

// Net toplamı hesapla (iskonto sonrası)
const getNetTotal = (order) => {
  if (!order || !order.cart_summary) {
    return order.subtotal - getDiscountAmount(order)
  }
  return order.cart_summary.net_total || (order.subtotal - getDiscountAmount(order))
}
</script>