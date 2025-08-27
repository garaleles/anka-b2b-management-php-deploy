<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-50 transition-opacity" aria-hidden="true" @click="closeModal"></div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
        <form @submit.prevent="saveTicket">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900">{{ isEdit ? 'Talep Düzenle' : 'Yeni Destek Talebi' }}</h3>
              <button type="button" @click="closeModal" class="text-gray-400 hover:text-gray-600" aria-label="Kapat">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Sol Kolon -->
              <div class="space-y-4">
                <!-- Başlık -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Başlık *</label>
                  <input v-model="form.title" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" :class="{ 'border-red-500': errors.title }" placeholder="Kısa bir başlık" />
                  <p v-if="errors.title" class="mt-1 text-sm text-red-600">{{ errors.title[0] }}</p>
                </div>

                <!-- Kategori -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                  <select v-model="form.category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" :class="{ 'border-red-500': errors.category }">
                    <option :value="null" disabled>Seçiniz</option>
                    <option v-for="(opt, key) in categoryOptions" :key="key" :value="key">{{ opt.label || key }}</option>
                  </select>
                  <p v-if="errors.category" class="mt-1 text-sm text-red-600">{{ errors.category[0] }}</p>
                </div>

                <!-- Öncelik -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Öncelik *</label>
                  <select v-model="form.priority" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" :class="{ 'border-red-500': errors.priority }">
                    <option :value="null" disabled>Seçiniz</option>
                    <option v-for="(opt, key) in priorityOptions" :key="key" :value="key">{{ opt.label || key }}</option>
                  </select>
                  <p v-if="errors.priority" class="mt-1 text-sm text-red-600">{{ errors.priority[0] }}</p>
                </div>
              </div>

              <!-- Sağ Kolon -->
              <div class="space-y-4 md:col-span-1 col-span-1">
                <!-- İçerik / Açıklama -->
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama *</label>
                  <textarea v-model="form.content" rows="8" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" :class="{ 'border-red-500': errors.content }" placeholder="Detaylı açıklama"></textarea>
                  <p v-if="errors.content" class="mt-1 text-sm text-red-600">{{ errors.content[0] }}</p>
                </div>

                <!-- Ekler -->
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Ekler (opsiyonel)</label>
                  <div class="flex flex-col gap-2">
                    <input
                      ref="fileInput"
                      id="ticket-attachments"
                      type="file"
                      multiple
                      @change="handleFilesChange"
                      accept="image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/plain"
                      class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                    />
                    <p class="text-xs text-gray-500">Maksimum 10 dosya, her biri en fazla 10MB.</p>
                  </div>
                  <p v-if="errors.attachments" class="mt-1 text-sm text-red-600">{{ errors.attachments[0] }}</p>

                  <!-- Seçilen dosyalar listesi -->
                  <ul v-if="selectedFiles.length" class="mt-3 space-y-2">
                    <li v-for="(f, idx) in selectedFiles" :key="idx" class="flex items-center justify-between p-2 border rounded">
                      <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828a4 4 0 00-5.656-5.656L5.757 10.758"></path>
                        </svg>
                        <span class="text-sm text-gray-700">{{ f.name }}</span>
                        <span class="text-xs text-gray-500">({{ humanSize(f.size) }})</span>
                      </div>
                      <button type="button" @click="removeFile(idx)" class="text-xs text-red-600 hover:text-red-800">Kaldır</button>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Genel Hata -->
            <div v-if="generalError" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
              <p class="text-sm text-red-600">{{ generalError }}</p>
            </div>
          </div>

          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button type="submit" :disabled="loading" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
              <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
              </svg>
              {{ loading ? 'Kaydediliyor...' : (isEdit ? 'Güncelle' : 'Kaydet') }}
            </button>
            <button type="button" @click="closeModal" :disabled="loading" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
              İptal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch, nextTick } from 'vue'

const props = defineProps({
  show: Boolean,
  ticket: Object,
  isEdit: Boolean,
  statusOptions: { type: Object, default: () => ({}) },
  priorityOptions: { type: Object, default: () => ({}) },
  categoryOptions: { type: Object, default: () => ({}) },
})

const emit = defineEmits(['close', 'saved', 'error'])

const loading = ref(false)
const errors = ref({})
const generalError = ref('')
const fileInput = ref(null)
const selectedFiles = ref([])

const form = reactive({
  title: '',
  content: '',
  category: null,
  priority: null,
})

watch(() => props.show, (val) => {
  if (val) {
    resetForm()
    if (props.isEdit && props.ticket) {
      loadTicketData()
    }
    nextTick(() => {
      const first = document.querySelector('input, select, textarea')
      first && first.focus()
    })
  }
})

const resetForm = () => {
  Object.assign(form, { title: '', content: '', category: null, priority: null })
  errors.value = {}
  generalError.value = ''
  selectedFiles.value = []
  if (fileInput.value) fileInput.value.value = ''
}

const loadTicketData = () => {
  if (!props.ticket) return
  Object.assign(form, {
    title: props.ticket.title || '',
    content: props.ticket.content || props.ticket.description || '',
    category: props.ticket.category ?? null,
    priority: props.ticket.priority ?? null,
  })
}

const saveTicket = async () => {
  loading.value = true
  errors.value = {}
  generalError.value = ''

  try {
    const payload = {
      title: form.title?.trim(),
      content: form.content?.trim(),
      category: form.category,
      priority: form.priority,
    }

    // Basit doğrulama
    if (!payload.title || !payload.content || !payload.category || !payload.priority) {
      generalError.value = 'Lütfen zorunlu alanları doldurun.'
      return
    }

    // Varsayılan: oluşturma. Dosya varsa create-with-files, yoksa normal create
    let url = selectedFiles.value.length > 0 ? '/tickets/with-files' : '/tickets'
    let method = 'POST'
    const formData = new FormData()

    // Düzenleme durumunda her zaman `/tickets/{id}` kullanılır.
    // Dosya olsa da FormData ile PATCH yapılır (Laravel `_method` ile).
    if (props.isEdit) {
      url = `/tickets/${props.ticket.id}`
      method = 'POST'
      formData.append('_method', 'PATCH')
    }
    Object.keys(payload).forEach(k => formData.append(k, payload[k]))
    // Ekleri ekle (backend 'files' bekliyor)
    selectedFiles.value.forEach(f => formData.append('files[]', f))

    const xsrfFromCookie = (() => {
      const match = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))
      return match ? decodeURIComponent(match.split('=')[1]) : ''
    })()

    let response = await fetch(url, {
      method,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-XSRF-TOKEN': xsrfFromCookie,
        'Accept': 'application/json'
      },
      credentials: 'same-origin',
      body: formData
    })

    const data = await response.json().catch(() => ({}))
    if (!response.ok) {
      if (data.errors) {
        errors.value = data.errors
      } else {
        generalError.value = data.message || 'Bir hata oluştu'
      }
      emit('error', data)
      return
    }

    emit('saved', data.data || data)
  } catch (e) {
    console.error('Ticket save error:', e)
    generalError.value = 'Beklenmeyen bir hata oluştu'
    emit('error', e)
  } finally {
    loading.value = false
  }
}

const closeModal = () => { if (!loading.value) emit('close') }

// Attachments logic
const MAX_FILES = 5
const MAX_SIZE = 10 * 1024 * 1024 // 10MB
const allowedTypes = [
  'image/jpeg','image/jpg','image/png','image/gif','image/webp','image/heic','image/heif',
  'application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  'application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','text/plain'
]

const humanSize = (bytes) => {
  if (!bytes && bytes !== 0) return ''
  const sizes = ['B','KB','MB','GB']
  const i = Math.floor(Math.log(bytes) / Math.log(1024))
  return `${(bytes / Math.pow(1024, i)).toFixed(1)} ${sizes[i]}`
}

const handleFilesChange = (e) => {
  const files = Array.from(e.target.files || [])
  const acc = [...selectedFiles.value]
  for (const f of files) {
    if (acc.length >= MAX_FILES) break
    if (f.size > MAX_SIZE) {
      errors.value.attachments = ['Her dosya en fazla 10MB olmalıdır']
      continue
    }
    if (!allowedTypes.includes(f.type)) {
      errors.value.attachments = ['Desteklenen tipler: resim, PDF, Word, Excel, metin']
      continue
    }
    acc.push(f)
  }
  selectedFiles.value = acc.slice(0, MAX_FILES)
}

const removeFile = (index) => {
  selectedFiles.value.splice(index, 1)
}
</script>
