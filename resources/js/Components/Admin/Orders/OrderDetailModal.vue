<template>
  <transition 
    name="modal"
    appear
  >
    <div 
      v-if="show"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="handleBackdropClick"
    >
      <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <transition 
          name="modal-backdrop"
          appear
        >
          <div 
            v-if="show"
            class="fixed inset-0 bg-black opacity-50"
            @click="handleBackdropClick"
          ></div>
        </transition>
        
        <transition 
          name="modal-content"
          appear
        >
          <div 
            v-if="show"
            class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-hidden"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">
                  Sipariş Detayı
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                  {{ order?.order_number }}
                </p>
              </div>
              
              <button
                @click="handleClose"
                class="text-gray-400 hover:text-gray-600 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <!-- Content -->
            <div class="overflow-y-auto max-h-[calc(90vh-120px)]">
              <div v-if="order" class="p-6">
                <!-- Order Info -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                  <!-- Customer Info -->
                  <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-md font-semibold text-gray-900 mb-3">Müşteri Bilgileri</h4>
                    <div class="space-y-2">
                      <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Ad Soyad:</span>
                        <span class="text-sm font-medium text-gray-900">{{ order.user?.name }} {{ order.user?.lastname }}</span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-sm text-gray-600">E-posta:</span>
                        <span class="text-sm font-medium text-gray-900">{{ order.user?.email }}</span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Telefon:</span>
                        <span class="text-sm font-medium text-gray-900">{{ order.user?.phone || '-' }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Order Status -->
                  <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-md font-semibold text-gray-900 mb-3">Sipariş Durumu</h4>
                    <div class="space-y-2">
                      <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Durum:</span>
                        <span :class="getStatusBadgeClass(order.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                          {{ getStatusText(order.status) }}
                        </span>
                      </div>
                      <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Ödeme:</span>
                        <span :class="order.is_paid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                          {{ order.is_paid ? 'Ödendi' : 'Ödenmedi' }}
                        </span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Ödeme Yöntemi:</span>
                        <span class="text-sm font-medium text-gray-900">{{ getPaymentMethodText(order.payment_method) }}</span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Sipariş Tarihi:</span>
                        <span class="text-sm font-medium text-gray-900">{{ formatDate(order.created_at) }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Shipping Address -->
                <div v-if="order.shipping_address" class="mb-8">
                  <h4 class="text-md font-semibold text-gray-900 mb-3">Teslimat Adresi</h4>
                  <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm text-gray-900">
                      <div>{{ order.shipping_address.address }}</div>
                      <div>{{ order.shipping_address.district }}, {{ order.shipping_address.city }}</div>
                      <div v-if="order.shipping_address.postal_code">{{ order.shipping_address.postal_code }}</div>
                    </div>
                  </div>
                </div>

                <!-- Order Items -->
                <div class="mb-8">
                  <h4 class="text-md font-semibold text-gray-900 mb-3">Sipariş Ürünleri</h4>
                  <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                      <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                          <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Ürün
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Birim Fiyat
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Adet
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                              Toplam
                            </th>
                          </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                          <tr v-for="item in order.order_items" :key="item.id">
                            <td class="px-6 py-4 whitespace-nowrap">
                              <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                  <img 
                                    v-if="item.image" 
                                    :src="item.image" 
                                    :alt="item.name"
                                    class="h-12 w-12 rounded object-cover"
                                  >
                                  <div v-else class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                  </div>
                                </div>
                                <div class="ml-4">
                                  <div class="text-sm font-medium text-gray-900">
                                    {{ item.name }}
                                  </div>
                                  <div v-if="item.product?.product_code" class="text-sm text-gray-500">
                                    Kod: {{ item.product.product_code }}
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                              {{ formatPrice(item.price) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                              {{ item.quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                              {{ formatPrice(item.price * item.quantity) }}
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-lg p-4">
                  <h4 class="text-md font-semibold text-gray-900 mb-3">Sipariş Özeti</h4>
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
                    <hr class="my-2">
                    <div class="flex justify-between text-lg font-bold">
                      <span class="text-gray-900">Toplam:</span>
                      <span class="text-green-600">{{ formatPrice(order.total) }}</span>
                    </div>
                  </div>
                </div>

                <!-- Notes -->
                <div v-if="order.notes" class="mt-6">
                  <h4 class="text-md font-semibold text-gray-900 mb-3">Notlar</h4>
                  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-sm text-gray-700">{{ order.notes }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50">
              <button
                @click="downloadPDF"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                PDF İndir
              </button>
              <button
                @click="handleClose"
                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                Kapat
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  order: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['close', 'updated'])

const handleClose = () => {
  emit('close')
}

const handleBackdropClick = () => {
  handleClose()
}

const downloadPDF = async () => {
  if (!props.order) return
  
  try {
    const response = await fetch(`/api/orders/${props.order.id}/pdf`, {
      headers: {
        'Accept': 'application/pdf',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const blob = await response.blob()
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.style.display = 'none'
      a.href = url
      a.download = `siparis-${props.order.order_number}.pdf`
      document.body.appendChild(a)
      a.click()
      window.URL.revokeObjectURL(url)
    } else {
      throw new Error('PDF oluşturulamadı')
    }
  } catch (error) {
    console.error('PDF download error:', error)
  }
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
    'hazırlanıyor': 'Hazırlanıyor',
    'kargolandı': 'Kargolandı',
    'teslim edildi': 'Teslim Edildi',
    'iptal edildi': 'İptal Edildi',
    'iade edildi': 'İade Edildi',
    'kısmi iade': 'Kısmi İade'
  }
  return statusMap[status] || status
}

const getStatusBadgeClass = (status) => {
  const classMap = {
    'bekliyor': 'bg-yellow-100 text-yellow-800',
    'hazırlanıyor': 'bg-blue-100 text-blue-800',
    'kargolandı': 'bg-purple-100 text-purple-800',
    'teslim edildi': 'bg-green-100 text-green-800',
    'iptal edildi': 'bg-red-100 text-red-800',
    'iade edildi': 'bg-orange-100 text-orange-800',
    'kısmi iade': 'bg-orange-100 text-orange-800'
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

<style scoped>
.modal-enter-active, .modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from, .modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active, .modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from, .modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active, .modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from, .modal-content-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(-20px);
}
</style>
