<!-- ...existing code... -->
<template>
  <Modal :show="show" @close="closeModal" max-width="2xl">
    <div class="p-6">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-medium text-gray-900">
          {{ isEdit ? 'Müşteri Düzenle' : 'Yeni Müşteri' }}
        </h3>
        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <form @submit.prevent="saveCustomer" class="space-y-6">
        <!-- Basic Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Ad <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              :class="{ 'border-red-300': errors.name }"
            />
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Soyad <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.lastname"
              type="text"
              required
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              :class="{ 'border-red-300': errors.lastname }"
            />
            <p v-if="errors.lastname" class="mt-1 text-sm text-red-600">{{ errors.lastname }}</p>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            E-posta Adresi <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.email"
            type="email"
            required
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            :class="{ 'border-red-300': errors.email }"
          />
          <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Şifre <span v-if="!isEdit" class="text-red-500">*</span>
            <span v-if="isEdit" class="text-sm text-gray-500">(Değiştirmek istemiyorsanız boş bırakın)</span>
          </label>
          <div class="relative">
            <input
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              :required="!isEdit"
              :placeholder="isEdit ? 'Yeni şifre girin (opsiyonel)' : 'Şifre girin'"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-10"
              :class="{ 'border-red-300': errors.password }"
            />
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
              <button
                type="button"
                @click="togglePasswordVisibility"
                class="text-gray-400 hover:text-gray-600 focus:outline-none focus:text-gray-600"
              >
                <svg v-if="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                </svg>
                <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
              </button>
            </div>
          </div>
          <div class="mt-1 flex items-center justify-between">
            <p class="text-sm text-gray-500">
              {{ isEdit ? 'Boş bırakırsanız şifre değişmez' : 'Minimum 8 karakter' }}
            </p>
            <button
              type="button"
              @click="generateRandomPassword"
              class="text-sm text-blue-600 hover:text-blue-800 font-medium"
            >
              {{ isEdit ? 'Yeni Rastgele Şifre' : 'Rastgele Şifre Oluştur' }}
            </button>
          </div>
          <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</p>
        </div>

        <!-- Contact Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Telefon
            </label>
            <input
              v-model="form.phone"
              type="tel"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              :class="{ 'border-red-300': errors.phone }"
            />
            <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Müşteri Tipi <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.type"
              required
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              :class="{ 'border-red-300': errors.type }"
            >
              <option value="corporate">Kurumsal</option>
              <option value="individual">Bireysel</option>
            </select>
            <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
          </div>
        </div>

        <!-- Corporate Information -->
        <div v-if="form.type === 'corporate'" class="space-y-6">
          <div class="border-t border-gray-200 pt-6">
            <h4 class="text-lg font-medium text-gray-900 mb-4">Kurumsal Bilgiler</h4>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Şirket Adı
              </label>
              <input
                v-model="form.companyname"
                type="text"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                :class="{ 'border-red-300': errors.companyname }"
              />
              <p v-if="errors.companyname" class="mt-1 text-sm text-red-600">{{ errors.companyname }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Vergi Dairesi
                </label>
                <input
                  v-model="form.taxoffice"
                  type="text"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-300': errors.taxoffice }"
                />
                <p v-if="errors.taxoffice" class="mt-1 text-sm text-red-600">{{ errors.taxoffice }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Vergi Numarası
                </label>
                <input
                  v-model="form.taxnumber"
                  type="text"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-300': errors.taxnumber }"
                />
                <p v-if="errors.taxnumber" class="mt-1 text-sm text-red-600">{{ errors.taxnumber }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Verification Status -->
        <div class="border-t border-gray-200 pt-6">
          <div class="flex items-center">
            <input
              id="is_verified"
              v-model="form.is_verified"
              type="checkbox"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="is_verified" class="ml-2 block text-sm text-gray-900">
              Müşteri doğrulanmış olarak işaretlensin
            </label>
          </div>
          <p class="mt-1 text-sm text-gray-500">
            Doğrulanmış müşteriler hemen sipariş verebilir
          </p>
        </div>

        <!-- Error Display -->
        <div v-if="Object.keys(errors).length > 0" class="bg-red-50 border border-red-200 rounded-md p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">Lütfen aşağıdaki hataları düzeltin:</h3>
              <div class="mt-2 text-sm text-red-700">
                <ul class="list-disc list-inside">
                  <li v-for="(error, field) in errors" :key="field">{{ error }}</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
          <button
            type="button"
            @click="closeModal"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            İptal
          </button>
          <button
            type="submit"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg v-if="loading" class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            {{ loading ? 'Kaydediliyor...' : (isEdit ? 'Güncelle' : 'Oluştur') }}
          </button>
        </div>

        <!-- Discount Rate (formun sonunda, diğer alanlarla aynı seviyede) -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            İskonto Oranı (%)
          </label>
          <input
            v-model="form.discount_rate"
            type="number"
            min="0"
            max="100"
            step="0.01"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            :class="{ 'border-red-300': errors.discount_rate }"
          />
          <p v-if="errors.discount_rate" class="mt-1 text-sm text-red-600">{{ errors.discount_rate }}</p>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive, watch, nextTick } from 'vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  customer: {
    type: Object,
    default: null
  },
  isEdit: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'saved', 'error'])

// Reactive state
const loading = ref(false)
const errors = ref({})
const showPassword = ref(false)

// Form data
const form = reactive({
  name: '',
  lastname: '',
  email: '',
  password: '',
  phone: '',
  companyname: '',
  taxoffice: '',
  taxnumber: '',
  type: 'corporate',
  is_verified: false
})

// Methods
const generateRandomPassword = () => {
  const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*'
  let password = ''
  for (let i = 0; i < 12; i++) {
    password += chars.charAt(Math.floor(Math.random() * chars.length))
  }
  form.password = password
}

const togglePasswordVisibility = () => {
  showPassword.value = !showPassword.value
}

const populateForm = (customer) => {
  form.name = customer.name || ''
  form.lastname = customer.lastname || ''
  form.email = customer.email || ''
  form.password = '' // Always empty for security
  form.phone = customer.phone || ''
  form.companyname = customer.companyname || ''
  form.taxoffice = customer.taxoffice || ''
  form.taxnumber = customer.taxnumber || ''
  form.type = customer.type || 'corporate'
  form.is_verified = customer.is_verified || false
  form.discount_rate = customer.discount_rate ?? ''
}

const resetForm = () => {
  form.name = ''
  form.lastname = ''
  form.email = ''
  form.password = ''
  form.phone = ''
  form.companyname = ''
  form.taxoffice = ''
  form.taxnumber = ''
  form.type = 'corporate'
  form.is_verified = false
  form.discount_rate = ''
}

// Watch for customer changes to populate form
watch(() => props.customer, (newCustomer) => {
  if (newCustomer && props.isEdit) {
    populateForm(newCustomer)
  } else {
    resetForm()
  }
}, { immediate: true })

// Watch for show prop to reset form when modal opens
watch(() => props.show, (show) => {
  if (show) {
    errors.value = {}
    if (props.customer && props.isEdit) {
      populateForm(props.customer)
    } else {
      resetForm()
      // Generate random password for new customers
      if (!props.isEdit) {
        generateRandomPassword()
      }
    }
  }
})

const saveCustomer = async () => {
  loading.value = true
  errors.value = {}

  try {
    // Prepare form data
    const formData = { ...form }
    
    // Remove empty password on edit
    if (props.isEdit && !formData.password) {
      delete formData.password
    }

    // Clear corporate fields if individual
    if (formData.type === 'individual') {
      formData.companyname = ''
      formData.taxoffice = ''
      formData.taxnumber = ''
    }

    const url = props.isEdit 
      ? `/admin/musteriler/${props.customer.id}`
      : '/admin/musteriler'
    
    const method = props.isEdit ? 'PUT' : 'POST'

    const response = await fetch(url, {
      method: method,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify(formData)
    })

    const data = await response.json()

    if (!response.ok) {
      if (response.status === 422 && data.errors) {
        // Validation errors
        errors.value = data.errors
        return
      }
      throw new Error(data.message || 'İşlem başarısız')
    }

    if (!data.success || !data.data) {
      throw new Error(data.message || 'Geçersiz sunucu yanıtı')
    }

    // Success
    emit('saved', data.data)
  } catch (error) {
    console.error('Error saving customer:', error)
    emit('error', error)
  } finally {
    loading.value = false
  }
}

const closeModal = () => {
  resetForm()
  errors.value = {}
  emit('close')
}
</script>
