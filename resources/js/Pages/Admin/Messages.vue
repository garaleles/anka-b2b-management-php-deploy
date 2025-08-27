<template>
  <AdminLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Mesajlar</h1>
              <p class="mt-1 text-sm text-gray-600">Bizimle iletişime geçen müşterilerin mesajlarını yönetin</p>
            </div>
            <div class="flex items-center space-x-3">
              <div class="text-sm text-gray-500">
                Toplam: {{ pagination.total }} mesaj
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Ad, e-posta, konu veya mesaj..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.status"
                @change="loadMessages"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tümü</option>
                <option value="unread">Okunmadı</option>
                <option value="read">Okundu</option>
                <option value="replied">Yanıtlandı</option>
                <option value="closed">Kapatıldı</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadMessages"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
              <select
                v-model="filters.sortBy"
                @change="loadMessages"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Tarih</option>
                <option value="name">İsim</option>
                <option value="subject">Konu</option>
                <option value="status">Durum</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Yön</label>
              <select
                v-model="filters.sortOrder"
                @change="loadMessages"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="desc">Yeni → Eski</option>
                <option value="asc">Eski → Yeni</option>
              </select>
            </div>
            <div class="flex items-end">
              <button
                @click="resetFilters"
                class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                Temizle
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v1M7 4V3a1 1 0 011-1h4a1 1 0 011 1v1" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Toplam Mesaj</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.total || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Okunmadı</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.unread || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Yanıtlandı</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.replied || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-gray-500 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Kapatıldı</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.closed || 0 }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Messages Table -->
      <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div v-if="loading" class="p-8 text-center">
          <div class="inline-flex items-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Mesajlar yükleniyor...
          </div>
        </div>

        <div v-else-if="messages.length === 0" class="p-8 text-center text-gray-500">
          <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2" />
          </svg>
          <p class="text-lg font-medium">Henüz mesaj bulunmuyor</p>
          <p class="text-sm text-gray-400">Müşterilerden gelen mesajlar burada görünecek</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Gönderen
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  İletişim
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Konu
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Durum
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Tarih
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  İşlemler
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr 
                v-for="message in messages" 
                :key="message.id"
                :class="{ 'bg-blue-50': message.status === 'unread' }"
              >
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-700">
                          {{ message.name.charAt(0).toUpperCase() }}
                        </span>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ message.name }}</div>
                      <div class="text-sm text-gray-500">{{ formatDate(message.created_at) }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ message.email }}</div>
                  <div v-if="message.phone" class="text-sm text-gray-500">{{ message.phone }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 font-medium">{{ message.subject }}</div>
                  <div class="text-sm text-gray-500 truncate max-w-xs">{{ message.message }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusClass(message.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusLabel(message.status) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDateTime(message.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center justify-end space-x-2">
                    <button
                      @click="viewMessage(message)"
                      class="text-blue-600 hover:text-blue-900 transition-colors"
                      title="Görüntüle"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </button>
                    <button
                      v-if="message.status !== 'replied'"
                      @click="openReplyModal(message)"
                      class="text-green-600 hover:text-green-900 transition-colors"
                      title="Yanıtla"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                      </svg>
                    </button>
                    <button
                      @click="confirmDelete(message)"
                      class="text-red-600 hover:text-red-900 transition-colors"
                      title="Sil"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.total_pages > 1" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <button
              @click="goToPage(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Önceki
            </button>
            <button
              @click="goToPage(pagination.current_page + 1)"
              :disabled="pagination.current_page === pagination.total_pages"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Sonraki
            </button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                <span class="font-medium">{{ ((pagination.current_page - 1) * filters.limit) + 1 }}</span>
                -
                <span class="font-medium">{{ Math.min(pagination.current_page * filters.limit, pagination.total) }}</span>
                arası, toplam
                <span class="font-medium">{{ pagination.total }}</span>
                sonuç
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                <button
                  @click="goToPage(pagination.current_page - 1)"
                  :disabled="pagination.current_page === 1"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                  </svg>
                </button>
                
                <button
                  v-for="page in getVisiblePages()"
                  :key="page"
                  @click="goToPage(page)"
                  :class="[
                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium transition-colors',
                    page === pagination.current_page
                      ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                      : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                  ]"
                >
                  {{ page }}
                </button>
                
                <button
                  @click="goToPage(pagination.current_page + 1)"
                  :disabled="pagination.current_page === pagination.total_pages"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- View Message Modal -->
    <div 
      v-if="showViewModal" 
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
      @click.self="closeViewModal"
    >
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <!-- Modal Header -->
          <div class="flex items-center justify-between pb-4 border-b">
            <h3 class="text-lg font-medium text-gray-900">Mesaj Detayı</h3>
            <button @click="closeViewModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          
          <!-- Modal Content -->
          <div v-if="selectedMessage" class="mt-4 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Gönderen</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedMessage.name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">E-posta</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedMessage.email }}</p>
              </div>
              <div v-if="selectedMessage.phone">
                <label class="block text-sm font-medium text-gray-700">Telefon</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedMessage.phone }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Durum</label>
                <span :class="getStatusClass(selectedMessage.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full mt-1">
                  {{ getStatusLabel(selectedMessage.status) }}
                </span>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700">Konu</label>
              <p class="mt-1 text-sm text-gray-900">{{ selectedMessage.subject }}</p>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700">Mesaj</label>
              <div class="mt-1 p-3 border border-gray-300 rounded-md bg-gray-50">
                <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ selectedMessage.message }}</p>
              </div>
            </div>
            
            <div v-if="selectedMessage.admin_reply">
              <label class="block text-sm font-medium text-gray-700">Admin Yanıtı</label>
              <div class="mt-1 p-3 border border-green-300 rounded-md bg-green-50">
                <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ selectedMessage.admin_reply }}</p>
                <p class="text-xs text-gray-500 mt-2">
                  Yanıtlandı: {{ formatDateTime(selectedMessage.replied_at) }}
                </p>
              </div>
            </div>
            
            <div class="text-sm text-gray-500">
              Mesaj tarihi: {{ formatDateTime(selectedMessage.created_at) }}
            </div>
          </div>
          
          <!-- Modal Actions -->
          <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
            <button
              @click="closeViewModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
            >
              Kapat
            </button>
            <button
              v-if="selectedMessage && selectedMessage.status !== 'replied'"
              @click="openReplyModal(selectedMessage)"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700"
            >
              Yanıtla
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Reply Modal -->
    <div 
      v-if="showReplyModal" 
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
      @click.self="closeReplyModal"
    >
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <!-- Modal Header -->
          <div class="flex items-center justify-between pb-4 border-b">
            <h3 class="text-lg font-medium text-gray-900">Mesajı Yanıtla</h3>
            <button @click="closeReplyModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          
          <!-- Modal Content -->
          <form @submit.prevent="sendReply" class="mt-4 space-y-4">
            <div v-if="selectedMessage">
              <div class="p-3 border border-gray-300 rounded-md bg-gray-50">
                <p class="text-sm font-medium text-gray-900">{{ selectedMessage.name }}: {{ selectedMessage.subject }}</p>
                <p class="text-sm text-gray-600 mt-1 truncate">{{ selectedMessage.message }}</p>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Yanıtınız</label>
              <textarea
                v-model="replyForm.reply"
                rows="6"
                required
                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Yanıtınızı buraya yazın..."
              ></textarea>
            </div>
            
            <!-- Modal Actions -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
              <button
                type="button"
                @click="closeReplyModal"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
              >
                İptal
              </button>
              <button
                type="submit"
                :disabled="replyForm.processing || !replyForm.reply.trim()"
                class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="replyForm.processing">E-posta gönderiliyor...</span>
                <span v-else>Yanıtı Gönder</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="showConfirmModal"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :type="confirmModal.type"
      :confirmText="confirmModal.confirmText"
      :cancelText="confirmModal.cancelText"
      @confirm="handleConfirm"
      @cancel="closeConfirmModal"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted, computed, inject } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Toaster from '@/Components/Toaster.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'

// Props
const props = defineProps({
  initialMessages: {
    type: Array,
    default: () => []
  },
  initialPagination: {
    type: Object,
    default: () => ({})
  },
  initialStats: {
    type: Object,
    default: () => ({})
  }
})

// Refs
const toaster = ref(null)
const loading = ref(false)
const messages = ref(props.initialMessages || [])
const pagination = ref(props.initialPagination || { current_page: 1, total_pages: 1, total: 0 })
const stats = ref(props.initialStats || { total: 0, unread: 0, replied: 0, closed: 0 })

// Modals
const showViewModal = ref(false)
const showReplyModal = ref(false)
const showConfirmModal = ref(false)
const selectedMessage = ref(null)

// Forms
const replyForm = reactive({
  reply: '',
  processing: false
})

const confirmModal = reactive({
  title: '',
  message: '',
  type: 'danger',
  confirmText: 'Sil',
  cancelText: 'İptal',
  action: null
})

// Filters
const filters = reactive({
  search: '',
  status: '',
  limit: 25,
  sortBy: 'created_at',
  sortOrder: 'desc',
  page: 1
})

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadMessages()
  }, 500)
}

// Methods
const loadMessages = async () => {
  loading.value = true
  try {
    const params = new URLSearchParams({
      page: filters.page,
      limit: filters.limit,
      status: filters.status,
      sortBy: filters.sortBy,
      sortOrder: filters.sortOrder
    })
    
    if (filters.search) {
      params.append('search', filters.search)
    }

    const response = await fetch(`/admin/messages/anonymous?${params}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    
    const data = await response.json()
    
    if (data.success) {
      messages.value = data.data.messages || []
      pagination.value = {
        current_page: data.data.current_page || 1,
        total_pages: data.data.total_pages || 1,
        total: data.data.total || 0
      }
      await loadStats()
    } else {
      toaster.value?.error(data.message || 'Mesajlar yüklenirken hata oluştu')
    }
  } catch (error) {
    console.error('Mesajları yükleme hatası:', error)
    toaster.value?.error('Mesajlar yüklenirken hata oluştu')
  } finally {
    loading.value = false
  }
}

const loadStats = async () => {
  try {
    const response = await fetch('/admin/messages/anonymous/stats', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    
    const data = await response.json()
    
    if (data.success) {
      stats.value = data.data
    }
  } catch (error) {
    console.error('İstatistikler yüklenirken hata:', error)
  }
}

const resetFilters = () => {
  filters.search = ''
  filters.status = ''
  filters.limit = 25
  filters.sortBy = 'created_at'
  filters.sortOrder = 'desc'
  filters.page = 1
  loadMessages()
}

const goToPage = (page) => {
  if (page >= 1 && page <= pagination.value.total_pages) {
    filters.page = page
    loadMessages()
  }
}

const getVisiblePages = () => {
  const current = pagination.value.current_page
  const total = pagination.value.total_pages
  const pages = []
  
  if (total <= 7) {
    for (let i = 1; i <= total; i++) {
      pages.push(i)
    }
  } else {
    if (current <= 4) {
      for (let i = 1; i <= 5; i++) {
        pages.push(i)
      }
      pages.push('...')
      pages.push(total)
    } else if (current >= total - 3) {
      pages.push(1)
      pages.push('...')
      for (let i = total - 4; i <= total; i++) {
        pages.push(i)
      }
    } else {
      pages.push(1)
      pages.push('...')
      for (let i = current - 1; i <= current + 1; i++) {
        pages.push(i)
      }
      pages.push('...')
      pages.push(total)
    }
  }
  
  return pages
}

// Status helpers
const getStatusClass = (status) => {
  const classes = {
    'unread': 'bg-red-100 text-red-800',
    'read': 'bg-yellow-100 text-yellow-800',
    'replied': 'bg-green-100 text-green-800',
    'closed': 'bg-gray-100 text-gray-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

const getStatusLabel = (status) => {
  const labels = {
    'unread': 'Okunmadı',
    'read': 'Okundu', 
    'replied': 'Yanıtlandı',
    'closed': 'Kapatıldı'
  }
  return labels[status] || status
}

// Date formatting
const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('tr-TR')
}

const formatDateTime = (dateString) => {
  return new Date(dateString).toLocaleString('tr-TR')
}

// Modal methods
const viewMessage = async (message) => {
  selectedMessage.value = message
  showViewModal.value = true
  
  // Mark as read if unread
  if (message.status === 'unread') {
    await updateMessageStatus(message.id, 'read')
    message.status = 'read'
    await loadStats()
  }
}

const closeViewModal = () => {
  showViewModal.value = false
  selectedMessage.value = null
}

const openReplyModal = (message) => {
  closeViewModal()
  selectedMessage.value = message
  replyForm.reply = ''
  showReplyModal.value = true
}

const closeReplyModal = () => {
  showReplyModal.value = false
  selectedMessage.value = null
  replyForm.reply = ''
}

const sendReply = async () => {
  if (!replyForm.reply.trim()) return
  if (!selectedMessage.value || !selectedMessage.value.id) {
    toaster.value?.error('Mesaj seçilmedi')
    return
  }
  
  replyForm.processing = true
  
  try {
    // AbortController ile timeout kontrolü
    const controller = new AbortController()
    const timeoutId = setTimeout(() => controller.abort(), 30000) // 30 saniye timeout

    const response = await fetch(`/admin/messages/anonymous/${selectedMessage.value.id}/reply`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({
        reply: replyForm.reply
      }),
      signal: controller.signal
    })
    
    clearTimeout(timeoutId)
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`)
    }
    
    const data = await response.json()
    
    if (data.success) {
      toaster.value?.success('Yanıt başarıyla gönderildi')
      closeReplyModal()
      await loadMessages()
    } else {
      toaster.value?.error(data.message || 'Yanıt gönderilirken hata oluştu')
    }
  } catch (error) {
    console.error('Yanıt gönderme hatası:', error)
    if (error.name === 'AbortError') {
      toaster.value?.error('İstek zaman aşımına uğradı. E-posta gönderilmiş olabilir.')
    } else {
      toaster.value?.error('Yanıt gönderilirken hata oluştu: ' + error.message)
    }
  } finally {
    replyForm.processing = false
  }
}

const updateMessageStatus = async (messageId, status) => {
  try {
    const response = await fetch(`/admin/messages/anonymous/${messageId}/status`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({ status })
    })
    
    const data = await response.json()
    return data.success
  } catch (error) {
    console.error('Durum güncelleme hatası:', error)
    return false
  }
}

const confirmDelete = (message) => {
  selectedMessage.value = message
  confirmModal.title = 'Mesajı Sil'
  confirmModal.message = `"${message.name}" kullanıcısının mesajını silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`
  confirmModal.type = 'danger'
  confirmModal.confirmText = 'Sil'
  confirmModal.cancelText = 'İptal'
  confirmModal.action = 'delete'
  showConfirmModal.value = true
}

const closeConfirmModal = () => {
  showConfirmModal.value = false
  selectedMessage.value = null
  confirmModal.action = null
}

const handleConfirm = async () => {
  if (confirmModal.action === 'delete' && selectedMessage.value) {
    await deleteMessage(selectedMessage.value.id)
  }
  closeConfirmModal()
}

const deleteMessage = async (messageId) => {
  try {
    const response = await fetch(`/admin/messages/anonymous/${messageId}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    
    const data = await response.json()
    
    if (data.success) {
      toaster.value?.success('Mesaj başarıyla silindi')
      await loadMessages()
    } else {
      toaster.value?.error(data.message || 'Mesaj silinirken hata oluştu')
    }
  } catch (error) {
    console.error('Mesaj silme hatası:', error)
    toaster.value?.error('Mesaj silinirken hata oluştu')
  }
}

// Initialize
onMounted(() => {
  loadMessages()
})
</script>
