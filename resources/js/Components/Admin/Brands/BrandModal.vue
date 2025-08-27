<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>

      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
        <form @submit.prevent="saveBrand">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                {{ isEdit ? 'Marka Düzenle' : 'Yeni Marka' }}
              </h3>
              <button type="button" @click="closeModal" class="text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Sol Kolon -->
              <div class="space-y-4">
                <!-- Marka Adı -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Marka Adı *</label>
                  <input
                    v-model="form.name"
                    type="text"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500': errors.name }"
                    placeholder="Marka adını giriniz"
                  />
                  <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name[0] }}</p>
                </div>

                <!-- Website -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                  <input
                    v-model="form.website"
                    type="url"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500': errors.website }"
                    placeholder="https://example.com"
                  />
                  <p v-if="errors.website" class="mt-1 text-sm text-red-600">{{ errors.website[0] }}</p>
                </div>

                <!-- Ülke -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Ülke</label>
                  <input
                    v-model="form.country"
                    type="text"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500': errors.country }"
                    placeholder="Ülke adı"
                  />
                  <p v-if="errors.country" class="mt-1 text-sm text-red-600">{{ errors.country[0] }}</p>
                </div>

                <!-- Sıra -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Sıra</label>
                  <input
                    v-model.number="form.order"
                    type="number"
                    min="0"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500': errors.order }"
                  />
                  <p v-if="errors.order" class="mt-1 text-sm text-red-600">{{ errors.order[0] }}</p>
                </div>

                <!-- Durum -->
                <div>
                  <label class="flex items-center">
                    <input
                      v-model="form.is_active"
                      type="checkbox"
                      class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    />
                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                  </label>
                </div>
              </div>

              <!-- Sağ Kolon -->
              <div class="space-y-4">
                <!-- Açıklama -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                  <textarea
                    v-model="form.description"
                    rows="4"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-500': errors.description }"
                    placeholder="Marka hakkında açıklama..."
                  ></textarea>
                  <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description[0] }}</p>
                </div>

                <!-- Logo -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                  
                  <!-- Mevcut Logo -->
                  <div v-if="currentLogo" class="mb-3">
                    <img 
                      :src="currentLogo" 
                      alt="Mevcut logo" 
                      class="w-20 h-20 object-contain border border-gray-300 rounded-md bg-gray-50"
                    />
                    <p class="text-sm text-gray-500 mt-1">Mevcut logo</p>
                  </div>

                  <!-- Yeni Logo Preview -->
                  <div v-if="logoPreview" class="mb-3">
                    <img 
                      :src="logoPreview" 
                      alt="Yeni logo önizleme" 
                      class="w-20 h-20 object-contain border border-gray-300 rounded-md bg-gray-50"
                    />
                    <p class="text-sm text-gray-500 mt-1">Yeni logo önizleme</p>
                    <button
                      type="button"
                      @click="clearLogo"
                      class="mt-1 text-xs text-red-600 hover:text-red-800"
                    >
                      Temizle
                    </button>
                  </div>

                  <!-- Dosya Yükleme -->
                  <div class="relative">
                    <input
                      ref="logoInput"
                      type="file"
                      accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                      @change="handleLogoChange"
                      class="sr-only"
                      id="logo-upload"
                    />
                    <label 
                      for="logo-upload"
                      class="cursor-pointer w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500"
                    >
                      <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                      </svg>
                      Logo Seç
                    </label>
                  </div>
                  <p class="mt-1 text-xs text-gray-500">JPEG, PNG, GIF, WebP. Maksimum 5MB.</p>
                  <p v-if="errors.logo" class="mt-1 text-sm text-red-600">{{ errors.logo[0] }}</p>
                </div>
              </div>
            </div>

            <!-- Genel Hata Mesajı -->
            <div v-if="generalError" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
              <p class="text-sm text-red-600">{{ generalError }}</p>
            </div>
          </div>

          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
              type="submit"
              :disabled="loading"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ loading ? 'Kaydediliyor...' : (isEdit ? 'Güncelle' : 'Kaydet') }}
            </button>
            <button
              type="button"
              @click="closeModal"
              :disabled="loading"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              İptal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick } from 'vue'
import { usePage } from '@inertiajs/vue3'

const { props: pageProps } = usePage()

const props = defineProps({
  show: Boolean,
  brand: Object,
  isEdit: Boolean
})

const emit = defineEmits(['close', 'saved', 'error'])

// Reactive state
const loading = ref(false)
const logoInput = ref(null)
const logoPreview = ref('')
const errors = ref({})
const generalError = ref('')

// Form data
const form = reactive({
  name: '',
  description: '',
  website: '',
  country: '',
  order: 0,
  is_active: true,
  logo: null
})

// Computed
const currentLogo = computed(() => {
  if (props.isEdit && props.brand?.logo?.url) {
    return props.brand.logo.url
  }
  return null
})

// Watchers
watch(() => props.show, (newValue) => {
  if (newValue) {
    resetForm()
    if (props.isEdit && props.brand) {
      loadBrandData()
    }
    nextTick(() => {
      // Focus first input
      const firstInput = document.querySelector('#modal-title').closest('.relative').querySelector('input')
      if (firstInput) {
        firstInput.focus()
      }
    })
  }
})

// Methods
const resetForm = () => {
  Object.assign(form, {
    name: '',
    description: '',
    website: '',
    country: '',
    order: 0,
    is_active: true,
    logo: null
  })
  errors.value = {}
  generalError.value = ''
  logoPreview.value = ''
  
  // Reset file input
  if (logoInput.value) {
    logoInput.value.value = ''
  }
}

const loadBrandData = () => {
  if (props.brand) {
    Object.assign(form, {
      name: props.brand.name || '',
      description: props.brand.description || '',
      website: props.brand.website || '',
      country: props.brand.country || '',
      order: props.brand.order || 0,
      is_active: props.brand.is_active ?? true,
      logo: null // Yeni logo seçilmedikçe null
    })
  }
}

const handleLogoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Dosya boyutu kontrolü (5MB)
    if (file.size > 5 * 1024 * 1024) {
      errors.value.logo = ['Logo dosyası en fazla 5MB olmalıdır']
      return
    }
    
    // Dosya tipi kontrolü
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']
    if (!allowedTypes.includes(file.type)) {
      errors.value.logo = ['Logo jpeg, jpg, png, gif veya webp formatında olmalıdır']
      return
    }
    
    form.logo = file
    delete errors.value.logo
    
    // Preview oluştur
    const reader = new FileReader()
    reader.onload = (e) => {
      logoPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const clearLogo = () => {
  form.logo = null
  logoPreview.value = ''
  if (logoInput.value) {
    logoInput.value.value = ''
  }
}

const saveBrand = async () => {
  loading.value = true
  errors.value = {}
  generalError.value = ''

  try {
    // Form verilerini temizle
    const cleanData = {
      name: form.name?.trim(),
      description: form.description?.trim() || null,
      website: form.website?.trim() || null,
      country: form.country?.trim() || null,
      order: form.order || 0,
      is_active: form.is_active
    }

    // Null/empty değerleri temizle
    Object.keys(cleanData).forEach(key => {
      if (cleanData[key] === '' || cleanData[key] === null) {
        if (key !== 'description' && key !== 'website' && key !== 'country') {
          delete cleanData[key]
        }
      }
    })

    // FormData oluştur (logo varsa)
    const formData = new FormData()
    Object.keys(cleanData).forEach(key => {
      if (cleanData[key] !== null && cleanData[key] !== undefined) {
        formData.append(key, cleanData[key])
      }
    })

    if (form.logo) {
      formData.append('logo', form.logo)
    }

    // Auth user'ı ekle
    if (!props.isEdit) {
      const userId = pageProps.auth?.user?.id
      if (userId) {
        formData.append('created_by_id', userId)
      }
    } else {
      const userId = pageProps.auth?.user?.id
      if (userId) {
        formData.append('updated_by_id', userId)
      }
    }

    const url = props.isEdit ? `/admin/brands/${props.brand.id}` : '/admin/brands'
    const method = props.isEdit ? 'POST' : 'POST'
    
    // PATCH için method override ekle
    if (props.isEdit) {
      formData.append('_method', 'PATCH')
    }

    const response = await fetch(url, {
      method: method,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: formData
    })

    const data = await response.json()

    if (!response.ok) {
      if (data.errors) {
        errors.value = data.errors
      } else {
        generalError.value = data.message || 'Bir hata oluştu'
      }
      return
    }

    // Backend response'unu kontrol et ve güvenli şekilde emit et
    const savedBrand = data.data || data
    if (savedBrand && savedBrand.id) {
      emit('saved', savedBrand)
      // closeModal() çağrılmayacak, ana sayfada handle edilecek
    } else {
      console.error('Invalid response format:', data)
      generalError.value = 'Geçersiz sunucu yanıtı'
    }

  } catch (error) {
    console.error('Brand save error:', error)
    generalError.value = 'Beklenmeyen bir hata oluştu'
  } finally {
    loading.value = false
  }
}

const closeModal = () => {
  if (!loading.value) {
    emit('close')
  }
}
</script>
