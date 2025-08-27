<template>
  <CustomerLayout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-md w-full space-y-8">
        <div class="text-center">
          <!-- Loading State -->
          <div v-if="processing" class="space-y-4">
            <div class="mx-auto h-16 w-16 text-blue-600">
              <svg class="animate-spin h-16 w-16" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900">Ödemeniz İşleniyor</h2>
            <p class="text-gray-600">Lütfen bekleyin, ödemeniz kontrol ediliyor...</p>
          </div>

          <!-- Success State -->
          <div v-else-if="paymentStatus === 'success'" class="space-y-4">
            <div class="mx-auto h-16 w-16 text-green-600">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-16 w-16">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-green-900">Ödeme Başarılı!</h2>
            <p class="text-gray-600">Siparişiniz başarıyla oluşturuldu.</p>
            <div v-if="orderData" class="bg-green-50 border border-green-200 rounded-lg p-4 text-left">
              <h3 class="font-medium text-green-900 mb-2">Sipariş Detayları</h3>
              <p class="text-sm text-green-800">Sipariş No: {{ orderData.order_number }}</p>
              <p class="text-sm text-green-800">Toplam: {{ formatPrice(orderData.total) }}</p>
            </div>
            <button
              @click="goToOrders"
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              Siparişlerime Git
            </button>
          </div>

          <!-- Error State -->
          <div v-else-if="paymentStatus === 'error'" class="space-y-4">
            <div class="mx-auto h-16 w-16 text-red-600">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="h-16 w-16">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-red-900">Ödeme Başarısız</h2>
            <p class="text-gray-600">{{ errorMessage || 'Ödeme işlemi sırasında bir hata oluştu.' }}</p>
            <div class="space-y-2">
              <button
                @click="retryPayment"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                Tekrar Dene
              </button>
              <button
                @click="goToCart"
                class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                Sepete Dön
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'

// Reactive state
const processing = ref(true)
const paymentStatus = ref(null)
const errorMessage = ref('')
const orderData = ref(null)

// Format price helper
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price)
}

// Process payment callback
const processPaymentCallback = async () => {
  try {
    // URL'den callback parametrelerini al
    const urlParams = new URLSearchParams(window.location.search)
    const callbackData = {}
    
    // Tüm parametreleri topla
    for (const [key, value] of urlParams.entries()) {
      callbackData[key] = value
    }
    
    console.log('Callback data received:', callbackData)
    console.log('Current URL:', window.location.href)
    console.log('URL Search params:', window.location.search)
    
    // Eğer callback data yoksa hata
    if (Object.keys(callbackData).length === 0) {
      throw new Error('Callback verisi bulunamadı')
    }
    
    // Session'dan checkout data'sını al
    const checkoutData = sessionStorage.getItem('iyzipay_payment_data')
    if (!checkoutData) {
      throw new Error('Ödeme verisi bulunamadı')
    }
    
    const parsedCheckoutData = JSON.parse(checkoutData)
    
    // Backend'e ödeme tamamlama isteği gönder
    const response = await fetch('/customer/payment/finalize', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      },
      credentials: 'same-origin',
      body: JSON.stringify({
        paymentCallback: callbackData,
        checkoutData: parsedCheckoutData,
        userId: parseInt(parsedCheckoutData.user_id)
      })
    })
    
    if (!response.ok) {
      const errorText = await response.text()
      console.error('API Response Error:', errorText)
      throw new Error(`HTTP ${response.status}: ${response.statusText}`)
    }
    
    const result = await response.json()
    
    if (result.success) {
      paymentStatus.value = 'success'
      orderData.value = result.order
      
      // Session'ı temizle
      sessionStorage.removeItem('iyzipay_payment_data')
    } else {
      throw new Error(result.error || 'Ödeme tamamlanamadı')
    }
    
  } catch (error) {
    console.error('Payment callback error:', error)
    paymentStatus.value = 'error'
    errorMessage.value = error.message
  } finally {
    processing.value = false
  }
}

// Navigation methods
const goToOrders = () => {
  router.visit('/customer/siparislerim')
}

const retryPayment = () => {
  router.visit('/customer/checkout')
}

const goToCart = () => {
  router.visit('/customer/sepetim')
}

// Initialize on mount
onMounted(() => {
  processPaymentCallback()
})
</script>