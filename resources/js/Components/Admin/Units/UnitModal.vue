<template>
  <transition name="modal" appear>
    <div
      v-if="show"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="handleBackdropClick"
    >
      <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <transition name="modal-backdrop" appear>
          <div
            v-if="show"
            class="fixed inset-0 bg-black opacity-50"
            @click="handleBackdropClick"
          ></div>
        </transition>

        <transition name="modal-content" appear>
          <div
            v-if="show"
            class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">
                {{ isEdit ? 'Birim Düzenle' : 'Yeni Birim Oluştur' }}
              </h3>
              <button
                @click="$emit('close')"
                class="text-gray-400 hover:text-gray-600 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <!-- Content -->
            <form @submit.prevent="saveUnit" class="p-6 space-y-6">
              <!-- Name and Abbreviation -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Birim Adı <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="form.name"
                    type="text"
                    required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.name }"
                    placeholder="Örn: Kilogram"
                  />
                  <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kısaltma <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="form.abbreviation"
                    type="text"
                    required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.abbreviation }"
                    placeholder="Örn: kg"
                  />
                  <p v-if="errors.abbreviation" class="mt-1 text-sm text-red-600">{{ errors.abbreviation }}</p>
                </div>
              </div>

              <!-- Description -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Açıklama
                </label>
                <textarea
                  v-model="form.description"
                  rows="3"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.description }"
                  placeholder="Birim hakkında açıklama..."
                ></textarea>
                <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
              </div>

              <!-- Type -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Birim Türü
                </label>
                <select
                  v-model="form.type"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.type }"
                >
                  <option value="">Bir tür seçin</option>
                  <option v-for="type in unitTypes" :key="type.value" :value="type.value">
                    {{ type.label }}
                  </option>
                </select>
                <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
              </div>

              <!-- Base Unit and Conversion -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Temel Birim
                  </label>
                  <select
                    v-model="form.base_unit_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.base_unit_id }"
                    @change="handleBaseUnitChange"
                  >
                    <option value="">Temel birim yok (Bu bir temel birimdir)</option>
                    <option
                      v-for="baseUnit in availableBaseUnits"
                      :key="baseUnit.id"
                      :value="baseUnit.id"
                    >
                      {{ baseUnit.name }} ({{ baseUnit.abbreviation }})
                    </option>
                  </select>
                  <p v-if="errors.base_unit_id" class="mt-1 text-sm text-red-600">{{ errors.base_unit_id }}</p>
                </div>

                <div v-if="form.base_unit_id">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Dönüşüm Faktörü <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="form.conversion_factor"
                    type="number"
                    step="0.000001"
                    min="0.000001"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.conversion_factor }"
                    placeholder="1.0"
                  />
                  <p v-if="selectedBaseUnit" class="mt-1 text-xs text-gray-500">
                    1 {{ form.abbreviation || '[kısaltma]' }} = {{ form.conversion_factor || '?' }} {{ selectedBaseUnit.abbreviation }}
                  </p>
                  <p v-if="errors.conversion_factor" class="mt-1 text-sm text-red-600">{{ errors.conversion_factor }}</p>
                </div>
              </div>

              <!-- Order and Status -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sıra Numarası
                  </label>
                  <input
                    v-model="form.order"
                    type="number"
                    min="0"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.order }"
                    placeholder="0"
                  />
                  <p v-if="errors.order" class="mt-1 text-sm text-red-600">{{ errors.order }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Durum
                  </label>
                  <div class="flex items-center space-x-4">
                    <label class="inline-flex items-center">
                      <input
                        v-model="form.is_active"
                        type="radio"
                        :value="true"
                        class="form-radio text-blue-600"
                      />
                      <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    </label>
                    <label class="inline-flex items-center">
                      <input
                        v-model="form.is_active"
                        type="radio"
                        :value="false"
                        class="form-radio text-blue-600"
                      />
                      <span class="ml-2 text-sm text-gray-700">Pasif</span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Icon -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  İkon (Opsiyonel)
                </label>
                <input
                  v-model="form.icon"
                  type="text"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': errors.icon }"
                  placeholder="Örn: fas fa-weight, heroicon:scale"
                />
                <p v-if="errors.icon" class="mt-1 text-sm text-red-600">{{ errors.icon }}</p>
              </div>
            </form>

            <!-- General Error -->
            <div v-if="errors.general" class="px-6 pb-4">
              <div class="bg-red-50 border border-red-200 rounded-md p-4">
                <div class="flex">
                  <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                  </div>
                  <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Hata</h3>
                    <p class="mt-1 text-sm text-red-700">{{ errors.general }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-100 bg-gray-50 rounded-b-lg">
              <button
                @click="$emit('close')"
                type="button"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
                :disabled="loading"
              >
                İptal
              </button>
              <button
                @click="saveUnit"
                type="button"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors inline-flex items-center"
                :disabled="loading"
              >
                <svg
                  v-if="loading"
                  class="animate-spin -ml-1 mr-2 h-4 w-4"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ loading ? 'Kaydediliyor...' : (isEdit ? 'Güncelle' : 'Oluştur') }}
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted } from 'vue'

const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  unit: {
    type: Object,
    default: null
  },
  isEdit: {
    type: Boolean,
    default: false
  },
  baseUnits: {
    type: Array,
    default: () => []
  }
})

const emit = defineEmits(['close', 'saved', 'error'])

// State
const loading = ref(false)
const errors = reactive({})

const form = reactive({
  name: '',
  abbreviation: '',
  description: '',
  type: '',
  base_unit_id: '',
  conversion_factor: '',
  is_active: true,
  order: 0,
  icon: ''
})

// Unit types
const unitTypes = [
  { value: 'adet', label: 'Adet' },
  { value: 'ağırlık', label: 'Ağırlık' },
  { value: 'hacim', label: 'Hacim' },
  { value: 'uzunluk', label: 'Uzunluk' },
  { value: 'alan', label: 'Alan' },
  { value: 'paket', label: 'Paket' },
  { value: 'koli', label: 'Koli' },
  { value: 'düzine', label: 'Düzine' },
  { value: 'kutu', label: 'Kutu' },
  { value: 'set', label: 'Set' },
  { value: 'diğer', label: 'Diğer' }
]

// Computed
const availableBaseUnits = computed(() => {
  if (!props.isEdit || !props.unit) {
    return props.baseUnits
  }
  // Düzenleme modunda, kendi birimi hariç tüm temel birimleri göster
  return props.baseUnits.filter(baseUnit => baseUnit.id !== props.unit.id)
})

const selectedBaseUnit = computed(() => {
  if (!form.base_unit_id) return null
  return props.baseUnits.find(unit => unit.id === form.base_unit_id)
})

// Methods
const resetForm = () => {
  Object.assign(form, {
    name: '',
    abbreviation: '',
    description: '',
    type: '',
    base_unit_id: '',
    conversion_factor: '',
    is_active: true,
    order: 0,
    icon: ''
  })
  Object.keys(errors).forEach(key => delete errors[key])
}

const loadFormData = () => {
  if (props.isEdit && props.unit) {
    Object.assign(form, {
      name: props.unit.name || '',
      abbreviation: props.unit.abbreviation || '',
      description: props.unit.description || '',
      type: props.unit.type || '',
      base_unit_id: props.unit.base_unit_id || '',
      conversion_factor: props.unit.conversion_factor || '',
      is_active: props.unit.is_active !== undefined ? props.unit.is_active : true,
      order: props.unit.order || 0,
      icon: props.unit.icon || ''
    })
  } else {
    resetForm()
  }
}

const handleBaseUnitChange = () => {
  if (!form.base_unit_id) {
    form.conversion_factor = ''
  } else if (!form.conversion_factor) {
    form.conversion_factor = '1.0'
  }
}

const validateForm = () => {
  Object.keys(errors).forEach(key => delete errors[key])
  
  if (!form.name?.trim()) {
    errors.name = 'Birim adı zorunludur'
  }
  
  if (!form.abbreviation?.trim()) {
    errors.abbreviation = 'Kısaltma zorunludur'
  }
  
  if (form.base_unit_id && (!form.conversion_factor || parseFloat(form.conversion_factor) <= 0)) {
    errors.conversion_factor = 'Temel birim seçildiğinde dönüşüm faktörü zorunludur ve 0\'dan büyük olmalıdır'
  }
  
  return Object.keys(errors).length === 0
}

const saveUnit = async () => {
  if (!validateForm()) {
    return
  }

  loading.value = true
  
  try {
    const url = props.isEdit ? `/admin/units/${props.unit.id}` : '/admin/units'
    const method = props.isEdit ? 'PUT' : 'POST'
    
    console.log('Sending request to:', url)
    console.log('Method:', method)
    console.log('Form data:', form)
    
    const response = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify({
        name: form.name?.trim() || '',
        abbreviation: form.abbreviation?.trim() || '',
        description: form.description?.trim() || '',
        type: form.type || 'adet',
        base_unit_id: form.base_unit_id || null,
        conversion_factor: form.base_unit_id && form.conversion_factor ? parseFloat(form.conversion_factor) : 1.0,
        is_active: form.is_active !== undefined ? form.is_active : true,
        order: form.order ? parseInt(form.order) : 0,
        icon: form.icon?.trim() || 'box'
      })
    })

    console.log('Response status:', response.status)
    console.log('Response headers:', response.headers)

    let data
    try {
      data = await response.json()
      console.log('Response data:', data)
    } catch (jsonError) {
      console.error('JSON parse error:', jsonError)
      const text = await response.text()
      console.error('Response text:', text)
      throw new Error('Sunucudan geçersiz JSON yanıtı alındı')
    }

    if (!response.ok) {
      console.error('Request failed with status:', response.status)
      
      let errorMessage = 'Birim kaydedilemedi'
      
      if (data.errors && Object.keys(data.errors).length > 0) {
        Object.assign(errors, data.errors)
        console.log('Validation errors:', data.errors)
        // İlk validation error'ını göster
        const firstError = Object.values(data.errors)[0]
        errorMessage = Array.isArray(firstError) ? firstError[0] : firstError
        emit('error', errorMessage)
      } else if (data.message) {
        errors.general = data.message
        console.log('Server error message:', data.message)
        emit('error', data.message)
      } else {
        const errorMsg = `HTTP ${response.status}: ${response.statusText}`
        errors.general = errorMsg
        emit('error', errorMsg)
      }
      return
    }

    console.log('Unit saved successfully:', data.data)
    emit('saved', data.data)
  } catch (error) {
    console.error('Error saving unit:', error)
    
    // Network veya diğer hatalar için
    let errorMessage
    if (error.name === 'TypeError' && error.message.includes('fetch')) {
      errorMessage = 'Ağ bağlantısı hatası. Lütfen internet bağlantınızı kontrol edin.'
    } else if (error.message.includes('JSON')) {
      errorMessage = 'Sunucu yanıt formatı hatası. Lütfen tekrar deneyin.'
    } else {
      errorMessage = error.message || 'Kaydetme işlemi sırasında beklenmeyen bir hata oluştu'
    }
    
    errors.general = errorMessage
    emit('error', errorMessage)
  } finally {
    loading.value = false
  }
}

const handleBackdropClick = () => {
  if (!loading.value) {
    emit('close')
  }
}

// Watchers
watch(() => props.show, (newValue) => {
  if (newValue) {
    loadFormData()
  }
})

watch(() => props.unit, () => {
  if (props.show) {
    loadFormData()
  }
})

// Lifecycle
onMounted(() => {
  if (props.show) {
    loadFormData()
  }
})
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active,
.modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from,
.modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active,
.modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from,
.modal-content-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(-20px);
}
</style>
