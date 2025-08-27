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
            class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-hidden"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">
                  Sipariş Düzenle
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
            <div class="overflow-y-auto max-h-[calc(90vh-180px)]">
              <div class="p-6">
                <form @submit.prevent="handleSubmit">
                  <div class="space-y-6">
                    <!-- Status -->
                    <div>
                      <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Sipariş Durumu
                      </label>
                      <select
                        id="status"
                        v-model="form.status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        required
                      >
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
                      <label class="block text-sm font-medium text-gray-700 mb-2">
                        Ödeme Durumu
                      </label>
                      <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                          <input
                            v-model="form.is_paid"
                            type="checkbox"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                          >
                          <span class="ml-2 text-sm text-gray-900">Ödendi</span>
                        </label>
                      </div>
                    </div>

                    <!-- Tracking Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-2">
                          Kargo Takip Numarası
                        </label>
                        <input
                          id="tracking_number"
                          v-model="form.tracking_number"
                          type="text"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Kargo takip numarası"
                        >
                      </div>

                      <div>
                        <label for="cargo_company" class="block text-sm font-medium text-gray-700 mb-2">
                          Kargo Şirketi
                        </label>
                        <input
                          id="cargo_company"
                          v-model="form.cargo_company"
                          type="text"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Kargo şirketi adı"
                        >
                      </div>
                    </div>

                    <!-- Invoice Number -->
                    <div>
                      <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Fatura Numarası
                      </label>
                      <input
                        id="invoice_number"
                        v-model="form.invoice_number"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Fatura numarası"
                      >
                    </div>

                    <!-- Shipping Address -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">
                        Teslimat Adresi
                      </label>
                      <div class="space-y-3">
                        <input
                          v-model="form.shipping_address.address"
                          type="text"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Adres"
                        >
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                          <input
                            v-model="form.shipping_address.district"
                            type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            placeholder="İlçe"
                          >
                          <input
                            v-model="form.shipping_address.city"
                            type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            placeholder="İl"
                          >
                        </div>
                        <input
                          v-model="form.shipping_address.postal_code"
                          type="text"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Posta Kodu"
                        >
                      </div>
                    </div>

                    <!-- Notes -->
                    <div>
                      <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notlar
                      </label>
                      <textarea
                        id="notes"
                        v-model="form.notes"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Sipariş notları"
                      ></textarea>
                    </div>

                    <!-- Price Information (Read-only) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                      <h4 class="text-sm font-medium text-gray-900 mb-3">Fiyat Bilgileri</h4>
                      <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                          <span class="text-gray-600">Ara Toplam:</span>
                          <span class="font-medium text-gray-900 ml-2">{{ formatPrice(order?.subtotal) }}</span>
                        </div>
                        <div>
                          <span class="text-gray-600">KDV:</span>
                          <span class="font-medium text-gray-900 ml-2">{{ formatPrice(order?.tax_price) }}</span>
                        </div>
                        <div>
                          <span class="text-gray-600">Kargo:</span>
                          <span class="font-medium text-gray-900 ml-2">{{ formatPrice(order?.shipping_price) }}</span>
                        </div>
                        <div>
                          <span class="text-gray-600">Toplam:</span>
                          <span class="font-medium text-gray-900 ml-2">{{ formatPrice(order?.total) }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50">
              <button
                @click="handleClose"
                type="button"
                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                İptal
              </button>
              <button
                @click="handleSubmit"
                :disabled="loading"
                type="button"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Kaydet
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'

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

const loading = ref(false)
const form = reactive({
  status: '',
  is_paid: false,
  tracking_number: '',
  cargo_company: '',
  invoice_number: '',
  notes: '',
  shipping_address: {
    address: '',
    district: '',
    city: '',
    postal_code: ''
  }
})

// Watch for order changes to populate form
watch(() => props.order, (newOrder) => {
  if (newOrder) {
    form.status = newOrder.status || ''
    form.is_paid = newOrder.is_paid || false
    form.tracking_number = newOrder.tracking_number || ''
    form.cargo_company = newOrder.cargo_company || ''
    form.invoice_number = newOrder.invoice_number || ''
    form.notes = newOrder.notes || ''
    
    if (newOrder.shipping_address) {
      form.shipping_address.address = newOrder.shipping_address.address || ''
      form.shipping_address.district = newOrder.shipping_address.district || ''
      form.shipping_address.city = newOrder.shipping_address.city || ''
      form.shipping_address.postal_code = newOrder.shipping_address.postal_code || ''
    }
  }
}, { immediate: true })

const handleClose = () => {
  emit('close')
}

const handleBackdropClick = () => {
  handleClose()
}

const handleSubmit = async () => {
  if (!props.order) return

  loading.value = true
  try {
    const response = await fetch(`/api/orders/admin/${props.order.id}`, {
      method: 'PUT',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(form)
    })

    const data = await response.json()

    if (data.success) {
      emit('updated', data.data)
      handleClose()
    } else {
      throw new Error(data.message || 'Güncelleme başarısız')
    }
  } catch (error) {
    console.error('Order update error:', error)
    // You might want to emit an error event or show a toast here
  } finally {
    loading.value = false
  }
}

// Utility functions
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0)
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
