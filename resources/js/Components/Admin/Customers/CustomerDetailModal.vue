<template>
  <Modal :show="show" @close="closeModal" max-width="2xl">
    <div class="p-6">
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
          <div class="p-2 bg-blue-100 rounded-lg">
            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900">Müşteri Detayları</h3>
        </div>
        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <div v-if="customer" class="space-y-6">
        <!-- Status Badge -->
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  :class="customer.is_verified 
                    ? 'bg-green-100 text-green-800' 
                    : 'bg-yellow-100 text-yellow-800'">
              <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path v-if="customer.is_verified" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                <path v-else fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
              {{ customer.is_verified ? 'Doğrulanmış' : 'Doğrulanmamış' }}
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
              {{ customer.type === 'corporate' ? 'Kurumsal' : 'Bireysel' }}
            </span>
          </div>
          <div class="text-sm text-gray-500">
            Kayıt: {{ formatDate(customer.created_at) }}
          </div>
        </div>

        <!-- Basic Information -->
        <div class="bg-gray-50 rounded-lg p-4">
          <h4 class="text-sm font-medium text-gray-900 mb-3">Kişisel Bilgiler</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Ad</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.name || '-' }}</p>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Soyad</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.lastname || '-' }}</p>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">E-posta</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.email }}</p>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Telefon</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.phone || '-' }}</p>
            </div>
          </div>
        </div>

        <!-- Company Information -->
        <div v-if="customer.type === 'corporate'" class="bg-gray-50 rounded-lg p-4">
          <h4 class="text-sm font-medium text-gray-900 mb-3">Kurumsal Bilgiler</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Şirket Adı</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.companyname || '-' }}</p>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Vergi Dairesi</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.taxoffice || '-' }}</p>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Vergi Numarası</label>
              <p class="mt-1 text-sm text-gray-900">{{ customer.taxnumber || '-' }}</p>
            </div>
          </div>
        </div>

        <!-- Email Verification Status -->
        <div class="bg-gray-50 rounded-lg p-4">
          <h4 class="text-sm font-medium text-gray-900 mb-3">Hesap Durumu</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">E-posta Doğrulama</label>
              <div class="mt-1 flex items-center">
                <span class="inline-flex items-center text-sm"
                      :class="customer.email_verified_at 
                        ? 'text-green-600' 
                        : 'text-yellow-600'">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path v-if="customer.email_verified_at" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    <path v-else fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM10 7a1 1 0 011 1v4a1 1 0 11-2 0V8a1 1 0 011-1z" clip-rule="evenodd"></path>
                  </svg>
                  {{ customer.email_verified_at ? 'Doğrulanmış' : 'Doğrulanmamış' }}
                </span>
                <span v-if="customer.email_verified_at" class="ml-2 text-xs text-gray-500">
                  ({{ formatDate(customer.email_verified_at) }})
                </span>
              </div>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Son Giriş</label>
              <p class="mt-1 text-sm text-gray-900">
                {{ customer.last_login_at ? formatDate(customer.last_login_at) : 'Henüz giriş yapmamış' }}
              </p>
            </div>
          </div>
        </div>

        <!-- Statistics -->
        <div v-if="statistics" class="bg-gray-50 rounded-lg p-4">
          <h4 class="text-sm font-medium text-gray-900 mb-3">İstatistikler</h4>
          <div class="grid grid-cols-2 gap-4">
            <div class="text-center">
              <p class="text-2xl font-semibold text-blue-600">{{ statistics.total_orders || 0 }}</p>
              <p class="text-xs text-gray-500">Toplam Sipariş</p>
            </div>
            <div class="text-center">
              <p class="text-2xl font-semibold text-green-600">₺{{ formatPrice(statistics.total_spent || 0) }}</p>
              <p class="text-xs text-gray-500">Toplam Harcama</p>
            </div>
          </div>
        </div>

        <!-- Account Timeline -->
        <div class="bg-gray-50 rounded-lg p-4">
          <h4 class="text-sm font-medium text-gray-900 mb-3">Hesap Geçmişi</h4>
          <div class="space-y-3">
            <div class="flex items-center text-sm">
              <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
              <span class="text-gray-600">Hesap oluşturuldu:</span>
              <span class="ml-auto font-medium">{{ formatDate(customer.created_at) }}</span>
            </div>
            <div v-if="customer.email_verified_at" class="flex items-center text-sm">
              <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
              <span class="text-gray-600">E-posta doğrulandı:</span>
              <span class="ml-auto font-medium">{{ formatDate(customer.email_verified_at) }}</span>
            </div>
            <div v-if="customer.last_login_at" class="flex items-center text-sm">
              <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
              <span class="text-gray-600">Son giriş:</span>
              <span class="ml-auto font-medium">{{ formatDate(customer.last_login_at) }}</span>
            </div>
            <div class="flex items-center text-sm">
              <div class="w-2 h-2 bg-gray-400 rounded-full mr-3"></div>
              <span class="text-gray-600">Son güncelleme:</span>
              <span class="ml-auto font-medium">{{ formatDate(customer.updated_at) }}</span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
          <div class="flex space-x-3">
            <button
              @click="toggleVerification"
              :disabled="loadingAction"
              class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2"
              :class="customer.is_verified 
                ? 'text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:ring-yellow-500' 
                : 'text-green-700 bg-green-100 hover:bg-green-200 focus:ring-green-500'"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="customer.is_verified" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              {{ customer.is_verified ? 'Doğrulamayı Kaldır' : 'Doğrula' }}
            </button>
          </div>

          <div class="flex items-center space-x-3">
            <button
              @click="editCustomer"
              class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-700 bg-blue-100 rounded-md hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
              Düzenle
            </button>

            <button
              @click="closeModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Kapat
            </button>
          </div>
        </div>

        <!-- Loading overlay for actions -->
        <div v-if="loadingAction" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center">
          <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 animate-spin text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            <span class="text-sm text-gray-600">İşlem yapılıyor...</span>
          </div>
        </div>
      </div>

      <!-- Loading state -->
      <div v-else class="flex items-center justify-center py-12">
        <div class="flex items-center space-x-2">
          <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          <span class="text-sm text-gray-600">Yükleniyor...</span>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  customer: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['close', 'edit', 'verification-toggled', 'password-reset-sent', 'error'])

// Reactive state
const loadingAction = ref(false)
const statistics = ref(null)

// Watch for customer changes to load statistics
watch(() => props.customer, async (newCustomer) => {
  if (newCustomer && props.show) {
    await loadCustomerStatistics(newCustomer.id)
  }
}, { immediate: true })

// Watch for show prop to load statistics when modal opens
watch(() => props.show, async (show) => {
  if (show && props.customer) {
    await loadCustomerStatistics(props.customer.id)
  }
})

// Methods
const loadCustomerStatistics = async (customerId) => {
  try {
    const response = await fetch(`/admin/musteriler/${customerId}/stats`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      if (data.success) {
        statistics.value = data.data
      }
    }
  } catch (error) {
    console.error('Error loading customer statistics:', error)
    statistics.value = null
  }
}

const toggleVerification = async () => {
  if (!props.customer) return

  loadingAction.value = true
  try {
    const response = await fetch(`/admin/musteriler/${props.customer.id}/toggle-verified`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (!response.ok) {
      throw new Error(data.message || 'İşlem başarısız')
    }

    emit('verification-toggled', data.data)
  } catch (error) {
    console.error('Error toggling verification:', error)
    emit('error', error)
  } finally {
    loadingAction.value = false
  }
}

const sendPasswordReset = async () => {
  if (!props.customer) return

  loadingAction.value = true
  try {
    const response = await fetch(`/admin/musteriler/${props.customer.id}/send-password-reset`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (!response.ok) {
      throw new Error(data.message || 'İşlem başarısız')
    }

    emit('password-reset-sent', data.data)
  } catch (error) {
    console.error('Error sending password reset:', error)
    emit('error', error)
  } finally {
    loadingAction.value = false
  }
}

const editCustomer = () => {
  emit('edit', props.customer)
}

const closeModal = () => {
  statistics.value = null
  emit('close')
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatPrice = (price) => {
  if (!price) return '0,00'
  return new Intl.NumberFormat('tr-TR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(price)
}
</script>
