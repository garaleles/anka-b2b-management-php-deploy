<template>
  <transition name="modal" appear>
    <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" @click.self="$emit('close')">
      <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <transition name="modal-backdrop" appear>
          <div v-if="show" class="fixed inset-0 bg-black opacity-50" @click="$emit('close')"></div>
        </transition>

        <transition name="modal-content" appear>
          <div v-if="show && ticket" class="relative bg-white rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-screen overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <h3 class="text-lg font-semibold text-gray-900">Destek Talebi Detayı</h3>
              <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 transition-colors" aria-label="Kapat">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <!-- Content -->
            <div class="p-6 space-y-6">
              <!-- Meta -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="flex items-center gap-2">
                  <span class="text-gray-500">Durum:</span>
                  <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium"
                        :class="statusBadgeClass(ticket.status)">
                    {{ statusLabel(ticket.status) }}
                  </span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-gray-500">Öncelik:</span>
                  <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium"
                        :class="priorityBadgeClass(ticket.priority)">
                    {{ priorityLabel(ticket.priority) }}
                  </span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-gray-500">Kategori:</span>
                  <span class="text-gray-900">{{ categoryLabel(ticket.category) }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-gray-500">Oluşturulma:</span>
                  <span class="text-gray-900">{{ formatDate(ticket.created_at) }}</span>
                </div>
              </div>

              <!-- Title -->
              <div>
                <h4 class="text-xl font-semibold text-blue-600">{{ ticket.title }}</h4>
              </div>

              <!-- Description -->
              <div>
                <h5 class="text-sm font-medium text-gray-700 mb-2">Açıklama</h5>
                <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-line">{{ ticket.content }}</div>
              </div>

              <!-- Attachments: Images -->
              <div v-if="ticket.images && ticket.images.length" class="pt-2">
                <h5 class="text-sm font-medium text-gray-700 mb-2">Görseller</h5>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                  <a
                    v-for="(img, i) in ticket.images"
                    :key="img.public_id || i"
                    :href="img.secure_url || img.url"
                    target="_blank"
                    class="block border rounded overflow-hidden hover:shadow focus:outline-none focus:ring-2 focus:ring-blue-500"
                  >
                    <img
                      :src="img.secure_url || img.url"
                      :alt="img.name || 'Görsel'"
                      class="w-full h-32 object-cover"
                      loading="lazy"
                    />
                    <div class="px-2 py-1 text-xs text-gray-600 truncate">{{ img.name || 'Görsel' }}</div>
                  </a>
                </div>
              </div>

              <!-- Attachments: Documents -->
              <div v-if="ticket.documents && ticket.documents.length" class="pt-2">
                <h5 class="text-sm font-medium text-gray-700 mb-2">Belgeler</h5>
                <ul class="space-y-2">
                  <li
                    v-for="(doc, i) in ticket.documents"
                    :key="doc.public_id || i"
                    class="flex items-center justify-between p-2 border rounded"
                  >
                    <div class="flex items-center gap-2">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828a4 4 0 00-5.656-5.656L5.757 10.758"></path>
                      </svg>
                      <a :href="doc.secure_url || doc.url" target="_blank" class="text-sm text-blue-600 hover:underline">
                        {{ doc.name || 'Belge' }}
                      </a>
                    </div>
                    <span class="text-xs text-gray-500">{{ formatFileSize(doc.bytes) }}</span>
                  </li>
                </ul>
              </div>

              <!-- Responses -->
              <div v-if="ticket.responses && ticket.responses.length" class="pt-4 border-t border-gray-200">
                <h5 class="text-sm font-medium text-gray-700 mb-3">Yanıtlar ({{ ticket.responses.length }})</h5>
                <div class="space-y-4 max-h-64 overflow-y-auto">
                  <div 
                    v-for="response in ticket.responses" 
                    :key="response.id"
                    class="border rounded-lg p-4"
                    :class="response.is_admin_response ? 'bg-blue-50 border-blue-200' : 'bg-gray-50 border-gray-200'"
                  >
                    <div class="flex items-start justify-between mb-2">
                      <div class="flex items-center space-x-2">
                        <div class="font-medium text-sm">
                          {{ response.user?.name || 'Bilinmeyen Kullanıcı' }}
                        </div>
                        <span 
                          v-if="response.is_admin_response" 
                          class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"
                        >
                          Destek Ekibi
                        </span>
                      </div>
                      <div class="text-xs text-gray-500">
                        {{ formatDate(response.created_at) }}
                      </div>
                    </div>
                    <div class="text-sm whitespace-pre-wrap">{{ response.content }}</div>
                    
                    <!-- Response Attachments -->
                    <div v-if="response.images && response.images.length" class="mt-3">
                      <div class="text-xs text-gray-500 mb-2">Görseller</div>
                      <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <a v-for="(img, idx) in response.images" :key="idx" :href="img.secure_url || img.url" target="_blank">
                          <img :src="img.secure_url || img.url" :alt="img.name" class="w-full h-20 object-cover rounded border" />
                        </a>
                      </div>
                    </div>
                    <div v-if="response.documents && response.documents.length" class="mt-3">
                      <div class="text-xs text-gray-500 mb-2">Dokümanlar</div>
                      <ul class="list-disc pl-5 space-y-1">
                        <li v-for="(doc, idx) in response.documents" :key="idx">
                          <a :href="doc.secure_url || doc.url" target="_blank" class="text-blue-600 hover:underline text-sm">
                            {{ doc.name }}
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
              <button @click="$emit('close')" type="button" class="inline-flex justify-center rounded-md border border-gray-300 px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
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
import { computed } from 'vue'

const props = defineProps({
  show: Boolean,
  ticket: Object,
  // Enum label ve badge renkleri parent tarafından da override edilebilir
  statusOptions: { type: Object, default: () => ({}) },
  priorityOptions: { type: Object, default: () => ({}) },
  categoryOptions: { type: Object, default: () => ({}) },
})

const emit = defineEmits(['close'])

const formatDate = (dateStr) => {
  if (!dateStr) return '-'
  try {
    return new Date(dateStr).toLocaleString('tr-TR')
  } catch (e) {
    return dateStr
  }
}

const formatFileSize = (bytes) => {
  if (!bytes && bytes !== 0) return ''
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(1024))
  return `${(bytes / Math.pow(1024, i)).toFixed(1)} ${sizes[i]}`
}

const statusLabel = (val) => props.statusOptions[val]?.label || (val || '').toString()
const priorityLabel = (val) => props.priorityOptions[val]?.label || (val || '').toString()
const categoryLabel = (val) => props.categoryOptions[val]?.label || (val || '').toString()

const statusBadgeClass = (val) => props.statusOptions[val]?.badge || 'bg-gray-100 text-gray-700'
const priorityBadgeClass = (val) => props.priorityOptions[val]?.badge || 'bg-gray-100 text-gray-700'
</script>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-backdrop-enter-active, .modal-backdrop-leave-active { transition: opacity 0.2s ease; }
.modal-backdrop-enter-from, .modal-backdrop-leave-to { opacity: 0; }
.modal-content-enter-active, .modal-content-leave-active { transition: all 0.2s ease; }
.modal-content-enter-from, .modal-content-leave-to { opacity: 0; transform: scale(0.96) translateY(-10px); }
</style>
