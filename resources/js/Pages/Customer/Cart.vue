<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Sepetim</h1>
              <p class="mt-1 text-sm text-gray-600">
                {{ cartItems.length > 0 ? `${cartItems.length} ürün sepetinizde` : 'Sepetiniz boş' }}
              </p>
            </div>
            <div v-if="cartItems.length > 0" class="flex items-center space-x-4">
              <button
                @click="clearCart"
                class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Sepeti Temizle
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <LoadingSpinner />
      </div>

      <!-- Empty Cart -->
      <div v-else-if="cartItems.length === 0" class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0L4 5H2m5 8v6a2 2 0 002 2h6a2 2 0 002-2v-6"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Sepetiniz boş</h3>
        <p class="mt-2 text-sm text-gray-500">
          Alışverişe başlamak için ürünler sayfasını ziyaret edin.
        </p>
        <div class="mt-6">
          <button
            @click="goToProducts"
            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Alışverişe Başla
          </button>
        </div>
      </div>

      <!-- Cart Items -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items List -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Sepet Ürünleri</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
              <div
                v-for="item in cartItems"
                :key="item.id"
                class="p-6 hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-start space-x-4">
                  <!-- Product Image -->
                  <div class="flex-shrink-0 w-20 h-20 bg-gray-100 rounded-lg overflow-hidden">
                    <img
                      v-if="item.product?.main_image"
                      :src="item.product.main_image"
                      :alt="item.product.name"
                      class="w-full h-full object-cover"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                  </div>

                  <!-- Product Details -->
                  <div class="flex-1 min-w-0">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                      <!-- Product Info (Ürün Resmi, Ürün Kodu, Ürün Adı) -->
                      <div class="md:col-span-4">
                        <div class="flex items-start space-x-2">
                          <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900 mb-1">
                              {{ item.product?.name }}
                            </h3>
                            <p class="text-xs text-gray-500 mb-1">
                              Kod: {{ item.product?.product_code }}
                            </p>
                            <p v-if="item.product?.brand" class="text-xs text-gray-500">
                              Marka: {{ item.product.brand.name }}
                            </p>
                          </div>
                          <!-- Spot Product Badge -->
                          <div v-if="item.product?.is_spot_product" class="flex-shrink-0">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-orange-500 to-red-500 text-white">
                              SPOT FIRSAT
                            </span>
                          </div>
                        </div>
                      </div>

                      <!-- Quantity (Miktar) -->
                      <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Miktar</label>
                        <div class="flex items-center space-x-2">
                          <button
                            @click="updateQuantity(item, item.quantity - 1)"
                            :disabled="item.quantity <= 1 || updating"
                            class="w-8 h-8 rounded-md border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                          >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                          </button>
                          <input
                            v-model.number="item.quantity"
                            @blur="updateQuantity(item, item.quantity)"
                            type="number"
                            min="1"
                            :max="item.product?.stock || 999"
                            class="w-16 text-center text-sm border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500"
                          />
                          <button
                            @click="updateQuantity(item, item.quantity + 1)"
                            :disabled="item.quantity >= (item.product?.stock || 0) || updating"
                            class="w-8 h-8 rounded-md border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                          >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                          </button>
                        </div>
                      </div>

                      <!-- Unit Price (Birim Fiyat) -->
                      <div class="md:col-span-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Birim Fiyat</label>
                        <p class="text-sm font-medium text-gray-900">
                          {{ formatPrice(item.unit_price) }}
                        </p>
                      </div>

                      <!-- Discounts (İsk.1 %, İsk.2 %, Müşt.İsk. %) -->
                      <div class="md:col-span-3">
                        <div class="grid grid-cols-3 gap-2 text-xs">
                          <div>
                            <label class="block font-medium text-gray-700 mb-1">İsk.1 %</label>
                            <p class="text-gray-900">{{ getProductDiscount01Rate(item.product) }}%</p>
                          </div>
                          <div>
                            <label class="block font-medium text-gray-700 mb-1">İsk.2 %</label>
                            <p class="text-gray-900">{{ getProductDiscount02Rate(item.product) }}%</p>
                          </div>
                          <div>
                            <label class="block font-medium text-gray-700 mb-1">Müşt.İsk. %</label>
                            <p class="text-blue-700 font-medium">{{ item.product?.is_spot_product ? 0 : customerDiscountRate }}%</p>
                          </div>
                        </div>
                      </div>

                      <!-- VAT & Total (Kdv%, Brüt Tutar) -->
                      <div class="md:col-span-2">
                        <div class="grid grid-cols-2 gap-2 text-xs">
                          <div>
                            <label class="block font-medium text-gray-700 mb-1">KDV %</label>
                            <p class="text-gray-900">{{ item.product?.tax_rate || 0 }}%</p>
                          </div>
                          <div>
                            <label class="block font-medium text-gray-700 mb-1">Brüt Tutar</label>
                            <p class="text-lg font-bold text-green-600">
                              {{ formatPrice(calculateItemGrossTotal(item)) }}
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Remove Button -->
                    <div class="mt-4 flex justify-end">
                      <button
                        @click="removeItem(item)"
                        class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center"
                      >
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Kaldır
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Cart Summary -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 sticky top-6">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">Sepet Özeti</h2>
            </div>
            
            <div class="p-6 space-y-4">
              <!-- Ara Toplam -->
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Ara Toplam:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.subtotal) }}</span>
              </div>

              <!-- İskontolar Toplamı -->
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">İskontolar Toplamı:</span>
                <span class="font-medium text-red-600">-{{ formatPrice(cartSummary.totalDiscounts) }}</span>
              </div>

              <!-- Net Toplam -->
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Net Toplam:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.netTotal) }}</span>
              </div>

              <!-- KDV Toplam (sadece KDV hariç durumda göster) -->
              <div v-if="!companyInfo.vat_included" class="flex justify-between text-sm">
                <span class="text-gray-600">KDV Toplam:</span>
                <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.vatTotal) }}</span>
              </div>

              <!-- Kargo -->
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Kargo:</span>
                <span class="font-medium" :class="cartSummary.shippingCost > 0 ? 'text-gray-900' : 'text-green-600'">
                  {{ cartSummary.shippingCost > 0 ? formatPrice(cartSummary.shippingCost) : 'Ücretsiz' }}
                </span>
              </div>

              <!-- Free Shipping Message -->
              <div v-if="cartSummary.remainingForFreeShipping > 0" class="text-xs text-blue-600 bg-blue-50 p-2 rounded">
                {{ formatPrice(cartSummary.remainingForFreeShipping) }} daha alışveriş yapın, kargo ücretsiz olsun!
              </div>

              <div class="border-t border-gray-200 pt-4">
                <!-- Genel Toplam -->
                <div class="flex justify-between text-lg font-bold">
                  <span class="text-gray-900">Genel Toplam:</span>
                  <span class="text-green-600">{{ formatPrice(cartSummary.grandTotal) }}</span>
                </div>
              </div>

              <!-- Checkout Button -->
              <button
                @click="proceedToCheckout"
                class="w-full mt-6 bg-blue-600 text-white py-3 px-4 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
              >
                Siparişi Tamamla
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="showClearModal"
      :message="'Sepetinizdeki tüm ürünleri kaldırmak istediğinizden emin misiniz? Bu işlem geri alınamaz.'"
      :title="'Sepeti Temizle'"
      type="danger"
      :loading="clearLoading"
      @confirm="confirmClearCart"
      @cancel="showClearModal = false"
    />

    <ConfirmModal
      :show="showRemoveModal"
      :message="`'${selectedItem?.product?.name}' ürünü sepetinizden kaldırmak istediğinizden emin misiniz?`"
      :title="'Ürünü Kaldır'"
      type="danger"
      :loading="removeLoading"
      @confirm="confirmRemoveItem"
      @cancel="showRemoveModal = false"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import Toaster from '@/Components/Toaster.vue'

// Props
const props = defineProps({
  cartItems: Array,
  currentUser: Object,
  companyInfo: Object,
})

// Reactive state
const loading = ref(false)
const updating = ref(false)
const clearLoading = ref(false)
const removeLoading = ref(false)
const cartItems = ref([])
const showClearModal = ref(false)
const showRemoveModal = ref(false)
const selectedItem = ref(null)

// Toast reference
const toaster = ref(null)

// Customer discount rate from user model
const customerDiscountRate = computed(() => {
  return props.currentUser?.discount_rate || 0
})

// Cart summary calculations
const cartSummary = computed(() => {
  if (cartItems.value.length === 0) {
    return {
      subtotal: 0,
      totalDiscounts: 0,
      netTotal: 0,
      vatTotal: 0,
      shippingCost: 0,
      grandTotal: 0,
      remainingForFreeShipping: props.companyInfo?.free_shipping_limit || 0
    }
  }

  let subtotal = 0
  let totalDiscounts = 0
  let vatTotal = 0

  cartItems.value.forEach((item, index) => {
    const itemCalculation = calculateItemPricing(item)
    
    subtotal += itemCalculation.subtotal || 0
    totalDiscounts += itemCalculation.totalDiscounts || 0
    
    // KDV sadece KDV hariç durumda hesaplanır
    if (!props.companyInfo?.vat_included) {
      vatTotal += itemCalculation.vatAmount || 0
    }
  })

  const netTotal = subtotal - totalDiscounts
  const shippingCost = Number(calculateShippingCost(netTotal)) || 0
  
  let grandTotal
  if (props.companyInfo?.vat_included) {
    // KDV dahil durumda - KDV zaten fiyatlarda dahil
    grandTotal = netTotal + shippingCost
  } else {
    // KDV hariç durumda - KDV ayrı hesaplanır
    grandTotal = netTotal + vatTotal + shippingCost
  }

  const remainingForFreeShipping = Math.max(0, (props.companyInfo?.free_shipping_limit || 0) - netTotal)

  return {
    subtotal: Number(subtotal) || 0,
    totalDiscounts: Number(totalDiscounts) || 0,
    netTotal: Number(netTotal) || 0,
    vatTotal: Number(vatTotal) || 0,
    shippingCost: Number(shippingCost) || 0,
    grandTotal: Number(grandTotal) || 0,
    remainingForFreeShipping: Number(remainingForFreeShipping) || 0
  }
})

// Methods
const loadCartItems = async () => {
  loading.value = true
  try {
    const response = await fetch('/cart', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      throw new Error('Sepet yüklenirken hata oluştu')
    }

    const data = await response.json()
    cartItems.value = data.data || []
  } catch (error) {
    console.error('Error loading cart:', error)
    toaster.value?.error(error.message || 'Sepet yüklenirken hata oluştu')
  } finally {
    loading.value = false
  }
}

const updateQuantity = async (item, newQuantity) => {
  if (newQuantity < 1 || newQuantity > (item.product?.stock || 0)) {
    return
  }

  if (newQuantity === item.quantity) {
    return
  }

  updating.value = true
  try {
    const response = await fetch(`/cart/${item.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify({
        quantity: newQuantity
      })
    })

    const data = await response.json()

    if (data.success) {
      // Update local item
      const oldQuantity = item.quantity
      item.quantity = newQuantity
      toaster.value?.success('Miktar güncellendi')
      // Notify navbar badge
      window.dispatchEvent(new CustomEvent('cart:changed', { detail: { delta: newQuantity - oldQuantity } }))
    } else {
      throw new Error(data.message || 'Miktar güncellenirken hata oluştu')
    }
  } catch (error) {
    console.error('Error updating quantity:', error)
    toaster.value?.error(error.message || 'Miktar güncellenirken hata oluştu')
    // Revert quantity
    item.quantity = item.quantity
  } finally {
    updating.value = false
  }
}

const removeItem = (item) => {
  selectedItem.value = item
  showRemoveModal.value = true
}

const confirmRemoveItem = async () => {
  if (!selectedItem.value) return

  removeLoading.value = true
  try {
    const response = await fetch(`/cart/${selectedItem.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (data.success) {
      // Remove from local array
      const removedQuantity = selectedItem.value.quantity
      cartItems.value = cartItems.value.filter(item => item.id !== selectedItem.value.id)
      toaster.value?.success('Ürün sepetten kaldırıldı')
      showRemoveModal.value = false
      selectedItem.value = null
      // Notify navbar badge
      window.dispatchEvent(new CustomEvent('cart:changed', { detail: { delta: -removedQuantity } }))
    } else {
      throw new Error(data.message || 'Ürün kaldırılırken hata oluştu')
    }
  } catch (error) {
    console.error('Error removing item:', error)
    toaster.value?.error(error.message || 'Ürün kaldırılırken hata oluştu')
  } finally {
    removeLoading.value = false
  }
}

const clearCart = () => {
  showClearModal.value = true
}

const confirmClearCart = async () => {
  clearLoading.value = true
  try {
    const response = await fetch('/cart', {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (data.success) {
      cartItems.value = []
      toaster.value?.success('Sepet temizlendi')
      showClearModal.value = false
      // Notify navbar badge - reload count since we cleared everything
      window.dispatchEvent(new CustomEvent('cart:changed'))
    } else {
      throw new Error(data.message || 'Sepet temizlenirken hata oluştu')
    }
  } catch (error) {
    console.error('Error clearing cart:', error)
    toaster.value?.error(error.message || 'Sepet temizlenirken hata oluştu')
  } finally {
    clearLoading.value = false
  }
}

const goToProducts = () => {
  router.visit('/customer/urunler')
}

const proceedToCheckout = () => {
  router.visit('/customer/checkout')
}

// Helper methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0)
}

const getProductDiscount01Rate = (product) => {
  // Spot ürünlerde iskonto %0
  if (product?.is_spot_product) {
    return 0;
  }
  return product?.discount_01 || 0
}

const getProductDiscount02Rate = (product) => {
  // Spot ürünlerde iskonto %0
  if (product?.is_spot_product) {
    return 0;
  }
  return product?.discount_02 || 0
}

const getVatRate = () => {
  return props.companyInfo?.default_vat_rate || 18
}

const calculateItemPricing = (item) => {
  const basePrice = Number(item.unit_price) || 0
  const quantity = Number(item.quantity) || 0
  const subtotal = basePrice * quantity

  // Spot ürün kontrolü - spot ürünlerde hiç iskonto yok
  if (item.product?.is_spot_product) {
    // KDV hesaplama
    let vatAmount = 0
    if (!props.companyInfo?.vat_included) {
      // KDV hariç durumda, subtotal üzerinden ürün KDV oranı ile hesapla
      const productVatRate = Number(item.product?.tax_rate) || 0
      vatAmount = (subtotal * productVatRate) / 100
    }

    return {
      subtotal: Number(subtotal) || 0,
      discount01Amount: 0,
      discount02Amount: 0,
      customerDiscountAmount: 0,
      totalDiscounts: 0,
      netAmount: Number(subtotal) || 0, // Net tutar = subtotal (iskonto yok)
      vatAmount: Number(vatAmount) || 0,
      grossTotal: Number(subtotal + vatAmount) || 0
    }
  }

  // Normal ürünler için iskonto hesaplamaları
  const discount01Rate = getProductDiscount01Rate(item.product)
  const discount02Rate = getProductDiscount02Rate(item.product)
  const customerDiscountRateValue = customerDiscountRate.value

  // İsk.1 hesaplama
  const discount01Amount = (subtotal * discount01Rate) / 100

  // İsk.2 hesaplama (İsk.1 düşüldükten sonra)
  const afterDiscount01 = subtotal - discount01Amount
  const discount02Amount = (afterDiscount01 * discount02Rate) / 100

  // Müşteri iskontosu hesaplama (İsk.1 ve İsk.2 düşüldükten sonra)
  const afterDiscount02 = afterDiscount01 - discount02Amount
  const customerDiscountAmount = (afterDiscount02 * customerDiscountRateValue) / 100

  const totalDiscounts = discount01Amount + discount02Amount + customerDiscountAmount
  const netAmount = subtotal - totalDiscounts

  // KDV hesaplama
  let vatAmount = 0
  if (!props.companyInfo?.vat_included) {
    // KDV hariç durumda, net tutar üzerinden ürün KDV oranı ile hesapla
    const productVatRate = item.product?.tax_rate || 0
    vatAmount = (netAmount * productVatRate) / 100
  }

  return {
    subtotal,
    discount01Amount,
    discount02Amount,
    customerDiscountAmount,
    totalDiscounts,
    netAmount,
    vatAmount,
    grossTotal: netAmount + vatAmount
  }
}

const calculateItemGrossTotal = (item) => {
  // Brüt tutar = Miktar × Birim Fiyat (KDV yok)
  return item.unit_price * item.quantity
}

const calculateShippingCost = (netTotal) => {
  const freeShippingLimit = Number(props.companyInfo?.free_shipping_limit) || 0
  const shippingCost = Number(props.companyInfo?.shipping_cost) || 0
  
  return netTotal >= freeShippingLimit ? 0 : shippingCost
}

// Initialize
onMounted(() => {
  loadCartItems()
})
</script>
