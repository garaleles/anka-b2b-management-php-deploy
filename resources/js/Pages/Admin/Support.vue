<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Destek Talepleri</h1>
              <p class="mt-1 text-sm text-gray-600">Müşteri destek taleplerini yönetin</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4">
          <div class="text-xs text-gray-500">Toplam</div>
          <div class="text-2xl font-semibold">{{ stats.total || 0 }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
          <div class="text-xs text-gray-500">Açık</div>
          <div class="text-2xl font-semibold">{{ stats.open || 0 }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
          <div class="text-xs text-gray-500">İşlemde</div>
          <div class="text-2xl font-semibold">{{ stats.in_progress || 0 }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
          <div class="text-xs text-gray-500">Çözüldü</div>
          <div class="text-2xl font-semibold">{{ stats.solved || 0 }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
          <div class="text-xs text-gray-500">Kapatıldı</div>
          <div class="text-2xl font-semibold">{{ stats.closed || 0 }}</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 2xl:grid-cols-8 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Başlık veya içerik..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="s in statusOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Öncelik</label>
              <select
                v-model="filters.priority"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="p in priorityOptions" :key="p.value" :value="p.value">{{ p.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="filters.category"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option v-for="c in categoryOptions" :key="c.value" :value="c.value">{{ c.label }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi</label>
              <input type="date" v-model="filters.dateFrom" @change="loadTickets" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi</label>
              <input type="date" v-model="filters.dateTo" @change="loadTickets" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Alanı</label>
              <select
                v-model="filters.sortBy"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Oluşturma</option>
                <option value="last_response_date">Son Yanıt</option>
                <option value="priority">Öncelik</option>
                <option value="status">Durum</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama Yönü</label>
              <select
                v-model="filters.sortOrder"
                @change="loadTickets"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="asc">Artan</option>
                <option value="desc">Azalan</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Tickets Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <LoadingSpinner v-if="loading" :show="loading" overlay message="Ticketlar yükleniyor..." />

        <div v-else class="overflow-hidden">
          <div class="overflow-x-auto min-w-full">
            <table class="min-w-full divide-y divide-gray-200 w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Öncelik</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Son Yanıt</th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-if="!tickets?.data || tickets.data.length === 0">
                  <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                    Hiç ticket bulunamadı
                  </td>
                </tr>
                <tr v-for="t in (tickets?.data || [])" :key="t?.id || Math.random()" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ t.title }}</div>
                    <div class="text-xs text-gray-500">{{ formatDate(t.created_at) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ t.user?.name || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="statusBadgeClass(t.status)">
                      {{ statusLabel(t.status) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="priorityBadgeClass(t.priority)">
                      {{ priorityLabel(t.priority) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ categoryLabel(t.category) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ t.last_response_date ? formatDate(t.last_response_date) : '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button @click="viewTicket(t)" class="text-blue-600 hover:text-blue-900 p-1 rounded" title="Görüntüle">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                      </button>
                      <button v-if="t.status !== 'KAPATILDI'" @click="confirmStatus('close', t)" class="text-orange-600 hover:text-orange-900 p-1 rounded" title="Kapat">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                      </button>
                      <button v-if="t.status !== 'COZULDU'" @click="confirmStatus('solve', t)" class="text-green-600 hover:text-green-900 p-1 rounded" title="Çözüldü">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                      </button>
                      <button v-if="t.status !== 'ACIK'" @click="confirmStatus('reopen', t)" class="text-yellow-600 hover:text-yellow-900 p-1 rounded" title="Yeniden Aç">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4m0 0l4 4m-4-4l4-4"/></svg>
                      </button>
                      <button @click="deleteTicket(t)" class="text-red-600 hover:text-red-900 p-1 rounded" title="Sil">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <Pagination
            v-if="tickets.data && tickets.data.length > 0"
            :current-page="filters.page"
            :total-pages="tickets.totalPages"
            :total="tickets.total"
            :per-page="filters.limit"
            @page-changed="changePage"
            class="border-t border-gray-200"
          />
        </div>
      </div>
    </div>

    <!-- Detail Modal -->
    <div v-if="showDetailModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black opacity-50" @click="showDetailModal = false"></div>
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl mx-auto">
          <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-medium text-gray-900">Ticket Detayı</h3>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <div class="text-xs text-gray-500">Başlık</div>
                <div class="font-medium">{{ selectedTicket?.title }}</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Kullanıcı</div>
                <div class="font-medium">{{ selectedTicket?.user?.name || '-' }}</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Durum</div>
                <div><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="statusBadgeClass(selectedTicket?.status)">{{ statusLabel(selectedTicket?.status) }}</span></div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Öncelik</div>
                <div><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="priorityBadgeClass(selectedTicket?.priority)">{{ priorityLabel(selectedTicket?.priority) }}</span></div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Kategori</div>
                <div class="font-medium">{{ categoryLabel(selectedTicket?.category) }}</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Oluşturma</div>
                <div class="font-medium">{{ formatDate(selectedTicket?.created_at) }}</div>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500 mb-1">İçerik</div>
              <div class="text-sm whitespace-pre-wrap">{{ selectedTicket?.content }}</div>
            </div>
            <!-- Attachments Preview -->
            <div v-if="(selectedTicket?.images?.length || 0) > 0" class="mt-2">
              <div class="text-xs text-gray-500 mb-2">Görseller</div>
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <a v-for="(img, idx) in selectedTicket.images" :key="idx" :href="img.url" target="_blank" class="block">
                  <img :src="img.url" :alt="img.name || 'image'" class="w-full h-28 object-cover rounded border" />
                </a>
              </div>
            </div>
            <div v-if="(selectedTicket?.documents?.length || 0) > 0" class="mt-2">
              <div class="text-xs text-gray-500 mb-2">Dokümanlar</div>
              <ul class="list-disc pl-5 space-y-1">
                <li v-for="(doc, idx) in selectedTicket.documents" :key="idx">
                  <a :href="doc.url || doc.path" target="_blank" class="text-blue-600 hover:underline">{{ doc.name || doc.public_id || 'doküman' }}</a>
                </li>
              </ul>
            </div>

            <!-- Responses -->
            <div v-if="selectedTicket?.responses?.length" class="pt-4 mt-4 border-t">
              <div class="text-sm font-medium text-gray-900 mb-3">Yanıtlar ({{ selectedTicket.responses.length }})</div>
              <div class="space-y-4 max-h-64 overflow-y-auto">
                <div 
                  v-for="response in selectedTicket.responses" 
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
                        Admin
                      </span>
                    </div>
                    <div class="text-xs text-gray-500">
                      {{ formatDate(response.created_at) }}
                    </div>
                  </div>
                  <div class="text-sm whitespace-pre-wrap">{{ response.content }}</div>
                  
                  <!-- Response Attachments -->
                  <div v-if="response.images?.length" class="mt-3">
                    <div class="text-xs text-gray-500 mb-2">Görseller</div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                      <a v-for="(img, idx) in response.images" :key="idx" :href="img.url" target="_blank">
                        <img :src="img.url" :alt="img.name" class="w-full h-20 object-cover rounded border" />
                      </a>
                    </div>
                  </div>
                  <div v-if="response.documents?.length" class="mt-3">
                    <div class="text-xs text-gray-500 mb-2">Dokümanlar</div>
                    <ul class="list-disc pl-5 space-y-1">
                      <li v-for="(doc, idx) in response.documents" :key="idx">
                        <a :href="doc.url" target="_blank" class="text-blue-600 hover:underline text-sm">
                          {{ doc.name }}
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>

            <!-- Reply Composer -->
            <div class="pt-4 mt-2 border-t">
              <div class="text-sm font-medium text-gray-900 mb-2">Yanıt Yaz</div>
              <textarea
                v-model="replyContent"
                rows="4"
                placeholder="Yanıtınızı yazın..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              ></textarea>
              <div class="mt-3">
                <input
                  type="file"
                  multiple
                  @change="onReplyFilesChange"
                  accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.heic,.heif"
                />
                <div v-if="replyFiles?.length" class="text-xs text-gray-600 mt-1">
                  {{ replyFiles.length }} dosya seçildi
                </div>
              </div>
            </div>
          </div>
          <div class="px-6 py-4 border-t">
            <!-- Status Change Buttons -->
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-700">Durum Değiştir:</span>
                <button
                  v-if="selectedTicket?.status !== 'işlemde'"
                  @click="changeTicketStatus('işlemde')"
                  class="px-3 py-1 text-xs rounded bg-yellow-100 text-yellow-800 hover:bg-yellow-200"
                >
                  İşlemde
                </button>
                <button
                  v-if="selectedTicket?.status !== 'çözüldü'"
                  @click="changeTicketStatus('çözüldü')"
                  class="px-3 py-1 text-xs rounded bg-green-100 text-green-800 hover:bg-green-200"
                >
                  Çözüldü
                </button>
                <button
                  v-if="selectedTicket?.status !== 'kapatıldı'"
                  @click="changeTicketStatus('kapatıldı')"
                  class="px-3 py-1 text-xs rounded bg-gray-100 text-gray-800 hover:bg-gray-200"
                >
                  Kapat
                </button>
                <button
                  v-if="selectedTicket?.status !== 'açık'"
                  @click="changeTicketStatus('açık')"
                  class="px-3 py-1 text-xs rounded bg-blue-100 text-blue-800 hover:bg-blue-200"
                >
                  Yeniden Aç
                </button>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-2">
              <button
                v-if="selectedTicket"
                @click="sendReply"
                :disabled="replyLoading || !replyContent.trim()"
                class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
              >
                {{ replyLoading ? 'Gönderiliyor...' : 'Yanıtı Gönder' }}
              </button>
              <button @click="showDetailModal = false" class="px-4 py-2 rounded border bg-white hover:bg-gray-50">Kapat</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Modals -->
    <ConfirmModal
      :show="showDeleteModal"
      :message="`'${selectedTicket?.title}' ticketini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`"
      :title="'Ticket Sil'"
      type="danger"
      :loading="deleteLoading"
      @confirm="confirmDelete"
      @cancel="showDeleteModal = false"
    />

    <ConfirmModal
      :show="showStatusModal"
      :message="statusActionMessage"
      :title="statusActionTitle"
      type="warning"
      :loading="statusLoading"
      @confirm="confirmStatusAction"
      @cancel="showStatusModal = false"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
  
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'

// State
const loading = ref(false)
const tickets = ref({ data: [], total: 0, totalPages: 1 })
// Stats
const stats = ref({ total: 0, open: 0, in_progress: 0, solved: 0, closed: 0 })
const statsLoading = ref(false)

// Filters
const filters = reactive({
  search: '',
  status: '',
  priority: '',
  category: '',
  dateFrom: '',
  dateTo: '',
  page: 1,
  limit: 10,
  sortBy: 'created_at',
  sortOrder: 'desc'
})

// Options
const statusOptions = [
  { value: 'açık', label: 'Açık' },
  { value: 'işlemde', label: 'İşlemde' },
  { value: 'çözüldü', label: 'Çözüldü' },
  { value: 'kapatıldı', label: 'Kapatıldı' }
]
const priorityOptions = [
  { value: 'düşük', label: 'Düşük' },
  { value: 'normal', label: 'Normal' },
  { value: 'yüksek', label: 'Yüksek' },
  { value: 'acil', label: 'Acil' }
]
const categoryOptions = [
  { value: 'teknik', label: 'Teknik' },
  { value: 'sipariş', label: 'Sipariş' },
  { value: 'ödeme', label: 'Ödeme' },
  { value: 'iade', label: 'İade' },
  { value: 'diğer', label: 'Diğer' },
]

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadTickets()
  }, 500)
}

// Helpers
const toaster = ref(null)
const formatDate = (dateString) => {
  if (!dateString) return '-'
  try { return new Date(dateString).toLocaleString('tr-TR') } catch { return '-' }
}
const statusBadgeClass = (s) => {
  switch (s) {
    case 'ACIK': return 'bg-blue-100 text-blue-800'
    case 'ISLEMDE': return 'bg-yellow-100 text-yellow-800'
    case 'COZULDU': return 'bg-green-100 text-green-800'
    case 'KAPATILDI': return 'bg-gray-200 text-gray-700'
    default: return 'bg-gray-100 text-gray-700'
  }
}
const statusLabel = (s) => statusOptions.find(o => o.value === s)?.label || s || '-'
const priorityBadgeClass = (p) => {
  switch (p) {
    case 'DUSUK': return 'bg-gray-100 text-gray-700'
    case 'NORMAL': return 'bg-blue-100 text-blue-800'
    case 'YUKSEK': return 'bg-orange-100 text-orange-800'
    case 'ACIL': return 'bg-red-100 text-red-800'
    default: return 'bg-gray-100 text-gray-700'
  }
}
const priorityLabel = (p) => priorityOptions.find(o => o.value === p)?.label || p || '-'
const categoryLabel = (c) => categoryOptions.find(o => o.value === c)?.label || c || '-'

// API
const loadTickets = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([k, v]) => { if (v !== '' && v !== null && v !== undefined) params.append(k, v) })

    const res = await fetch(`/admin/tickets?${params.toString()}`, {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })

    if (!res.ok) throw new Error('Ticketlar yüklenemedi')
    const json = await res.json()

    // Beklenen format: { success, data: { tickets, total, totalPages } }
    const d = json?.data || {}
    tickets.value = {
      data: Array.isArray(d.tickets) ? d.tickets : [],
      total: d.total || 0,
      totalPages: d.totalPages || 1
    }
  } catch (e) {
    console.error(e)
    toaster.value?.error('Ticketlar yüklenirken bir hata oluştu')
  } finally {
    loading.value = false
  }
}

// Stats API
const loadStats = async () => {
  statsLoading.value = true
  try {
    const res = await fetch('/admin/tickets/stats', {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })
    if (!res.ok) throw new Error('İstatistikler yüklenemedi')
    const json = await res.json().catch(() => ({}))
    const d = json?.data || {}
    const byStatus = d?.byStatus || {}
    stats.value = {
      total: d.total ?? 0,
      open: byStatus['açık'] ?? 0,
      in_progress: byStatus['işlemde'] ?? 0,
      solved: byStatus['çözüldü'] ?? 0,
      closed: byStatus['kapatıldı'] ?? 0,
    }
  } catch (e) {
    console.error(e)
  } finally { statsLoading.value = false }
}

const changePage = (page) => { filters.page = page; loadTickets() }

// Detail
const showDetailModal = ref(false)
const selectedTicket = ref(null)
const viewTicket = async (t) => {
  selectedTicket.value = null
  showDetailModal.value = true
  try {
    const res = await fetch(`/admin/tickets/${t.id}`, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
    if (!res.ok) throw new Error('Detay alınamadı')
    const json = await res.json()
    selectedTicket.value = json?.data || t
  } catch (e) {
    console.error(e)
    toaster.value?.error('Ticket detayı yüklenemedi')
  }
}

// Reply
const replyContent = ref('')
const replyFiles = ref([])
const replyLoading = ref(false)
const onReplyFilesChange = (e) => {
  replyFiles.value = Array.from(e.target.files || [])
}
const sendReply = async () => {
  if (!selectedTicket.value || !replyContent.value.trim()) return
  replyLoading.value = true
  try {
    let res
    const xsrfFromCookie = (() => {
      const match = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))
      return match ? decodeURIComponent(match.split('=')[1]) : ''
    })()
    if (replyFiles.value.length > 0) {
      const fd = new FormData()
      fd.append('ticketId', selectedTicket.value.id)
      fd.append('content', replyContent.value)
      replyFiles.value.forEach(f => fd.append('files[]', f))
      res = await fetch('/admin/tickets/responses/with-files', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-XSRF-TOKEN': xsrfFromCookie,
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        credentials: 'same-origin',
        body: fd
      })
    } else {
      res = await fetch('/admin/tickets/responses', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-XSRF-TOKEN': xsrfFromCookie,
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        credentials: 'same-origin',
        body: JSON.stringify({ ticketId: selectedTicket.value.id, content: replyContent.value })
      })
    }
    if (!res.ok) {
      const err = await res.json().catch(() => ({}))
      throw new Error(err?.message || 'Yanıt gönderilemedi')
    }
    const json = await res.json().catch(() => ({}))
    toaster.value?.success(json?.message || 'Yanıt gönderildi')
    
    // Formu temizle
    replyContent.value = ''
    replyFiles.value = []
    
    // Ticket detayını yeniden yükle
    if (selectedTicket.value) {
      try {
        const ticketRes = await fetch(`/admin/tickets/${selectedTicket.value.id}`, { 
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, 
          credentials: 'same-origin' 
        })
        if (ticketRes.ok) {
          const ticketJson = await ticketRes.json()
          selectedTicket.value = ticketJson?.data || selectedTicket.value
        }
      } catch (e) {
        console.error('Ticket detayı yenilenemedi:', e)
      }
    }
    
    // Liste ve istatistikleri tazele
    await loadTickets()
    await loadStats()
  } catch (e) {
    console.error(e)
    toaster.value?.error(e.message || 'Yanıt gönderilemedi')
  } finally {
    replyLoading.value = false
  }
}

// Delete
const showDeleteModal = ref(false)
const deleteLoading = ref(false)
const deleteTicket = (t) => { selectedTicket.value = t; showDetailModal.value = false; showDeleteModal.value = true }
const confirmDelete = async () => {
  if (!selectedTicket.value) return
  deleteLoading.value = true
  try {
    let res = await fetch(`/admin/tickets/${selectedTicket.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-XSRF-TOKEN': (() => { const m = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN=')); return m ? decodeURIComponent(m.split('=')[1]) : '' })(),
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      credentials: 'same-origin'
    })
    if (!res.ok) {
      const err = await res.json().catch(() => ({}))
      throw new Error(err?.message || 'Silme işlemi başarısız')
    }
    // Listeden çıkar
    tickets.value.data = tickets.value.data.filter(x => x.id !== selectedTicket.value.id)
    tickets.value.total = Math.max(0, (tickets.value.total || 1) - 1)
    toaster.value?.success('Ticket başarıyla silindi')
    showDeleteModal.value = false
    selectedTicket.value = null
    await loadStats()
    if (tickets.value.data.length === 0 && filters.page > 1) { filters.page -= 1; loadTickets() }
  } catch (e) {
    console.error(e)
    toaster.value?.error(e.message || 'Ticket silinirken bir hata oluştu')
  } finally { deleteLoading.value = false }
}

// Status actions
const showStatusModal = ref(false)
const statusAction = ref(null) // 'close' | 'solve' | 'reopen'
const statusLoading = ref(false)
const statusActionTitle = ref('Durum Güncelle')
const statusActionMessage = ref('Bu işlemi onaylıyor musunuz?')
const confirmStatus = (action, t) => {
  statusAction.value = action
  selectedTicket.value = t
  showDetailModal.value = false
  if (action === 'close') { statusActionTitle.value = 'Ticket Kapat'; statusActionMessage.value = 'Ticket kapatılsın mı?' }
  else if (action === 'solve') { statusActionTitle.value = 'Ticket Çöz'; statusActionMessage.value = 'Ticket çözüldü olarak işaretlensin mi?' }
  else { statusActionTitle.value = 'Ticket Yeniden Aç'; statusActionMessage.value = 'Ticket yeniden açılsın mı?' }
  showStatusModal.value = true
}
const confirmStatusAction = async () => {
  if (!selectedTicket.value || !statusAction.value) return
  statusLoading.value = true
  try {
    const endpoint = `/admin/tickets/${selectedTicket.value.id}/${statusAction.value === 'close' ? 'close' : statusAction.value === 'solve' ? 'solve' : 'reopen'}`
    const xsrfFromCookie = (() => {
      const match = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))
      return match ? decodeURIComponent(match.split('=')[1]) : ''
    })()
    let res = await fetch(endpoint, {
      method: 'PATCH',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-XSRF-TOKEN': xsrfFromCookie,
      },
      credentials: 'same-origin',
      body: JSON.stringify({})
    })
    if (!res.ok) {
      const err = await res.json().catch(() => ({}))
      throw new Error(err?.message || 'Durum güncellenemedi')
    }
    const json = await res.json().catch(() => ({}))
    const updated = json?.data
    // Local listeyi güncelle
    const idx = tickets.value.data.findIndex(x => x.id === selectedTicket.value.id)
    if (idx !== -1 && updated) {
      tickets.value.data[idx] = { ...tickets.value.data[idx], status: updated.status, solved_at: updated.solved_at, closed_at: updated.closed_at }
    }
    toaster.value?.success(json?.message || 'Durum güncellendi')
    showStatusModal.value = false
    // İstatistikleri güncelle
    await loadStats()
  } catch (e) {
    console.error(e)
    toaster.value?.error(e.message || 'Durum güncellenirken bir hata oluştu')
  } finally { statusLoading.value = false }
}

// Change ticket status from modal
const changeTicketStatus = async (newStatus) => {
  if (!selectedTicket.value) return
  
  try {
    const xsrfFromCookie = (() => {
      const match = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))
      return match ? decodeURIComponent(match.split('=')[1]) : ''
    })()
    
    // Map status to API endpoint
    let endpoint
    switch (newStatus) {
      case 'çözüldü':
        endpoint = `/admin/tickets/${selectedTicket.value.id}/solve`
        break
      case 'kapatıldı':
        endpoint = `/admin/tickets/${selectedTicket.value.id}/close`
        break
      case 'açık':
        endpoint = `/admin/tickets/${selectedTicket.value.id}/reopen`
        break
      default:
        // For 'işlemde' or other statuses, use the general update endpoint
        endpoint = `/admin/tickets/${selectedTicket.value.id}`
    }
    
    const requestBody = newStatus === 'işlemde' ? { status: newStatus } : {}
    
    const res = await fetch(endpoint, {
      method: 'PATCH',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-XSRF-TOKEN': xsrfFromCookie,
      },
      credentials: 'same-origin',
      body: JSON.stringify(requestBody)
    })
    
    if (!res.ok) {
      const err = await res.json().catch(() => ({}))
      throw new Error(err?.message || 'Durum güncellenemedi')
    }
    
    const json = await res.json().catch(() => ({}))
    toaster.value?.success(json?.message || 'Durum güncellendi')
    
    // Ticket detayını yeniden yükle
    if (selectedTicket.value) {
      try {
        const ticketRes = await fetch(`/admin/tickets/${selectedTicket.value.id}`, { 
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, 
          credentials: 'same-origin' 
        })
        if (ticketRes.ok) {
          const ticketJson = await ticketRes.json()
          selectedTicket.value = ticketJson?.data || selectedTicket.value
        }
      } catch (e) {
        console.error('Ticket detayı yenilenemedi:', e)
      }
    }
    
    // Liste ve istatistikleri tazele
    await loadTickets()
    await loadStats()
    
  } catch (e) {
    console.error(e)
    toaster.value?.error(e.message || 'Durum güncellenirken bir hata oluştu')
  }
}

onMounted(() => { loadTickets(); loadStats() })
</script>
