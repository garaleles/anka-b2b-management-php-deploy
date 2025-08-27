<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="$emit('close')"></div>

      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
              Marka Detayları
            </h3>
            <button type="button" @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <div v-if="brand" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sol Kolon - Temel Bilgiler -->
            <div class="lg:col-span-2 space-y-6">
              <!-- Genel Bilgiler -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-4">Genel Bilgiler</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Marka Adı</label>
                    <p class="mt-1 text-sm text-gray-900 font-semibold">{{ brand.name }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Slug</label>
                    <p class="mt-1 text-sm text-gray-500 font-mono">{{ brand.slug }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Ülke</label>
                    <p class="mt-1 text-sm text-gray-900">{{ brand.country || '-' }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Website</label>
                    <p class="mt-1 text-sm">
                      <a 
                        v-if="brand.website" 
                        :href="brand.website" 
                        target="_blank" 
                        class="text-blue-600 hover:text-blue-800"
                      >
                        {{ brand.website }}
                        <svg class="inline h-3 w-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                      </a>
                      <span v-else class="text-gray-500">-</span>
                    </p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Sıra</label>
                    <p class="mt-1 text-sm text-gray-900">{{ brand.order || 0 }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Durum</label>
                    <span 
                      class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="[
                        brand.is_active 
                          ? 'bg-green-100 text-green-800' 
                          : 'bg-red-100 text-red-800'
                      ]"
                    >
                      {{ brand.is_active ? 'Aktif' : 'Pasif' }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Açıklama -->
              <div v-if="brand.description" class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-3">Açıklama</h4>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ brand.description }}</p>
              </div>

              <!-- İstatistikler -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-4">İstatistikler</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ brand.products_count || 0 }}</div>
                    <div class="text-sm text-gray-500">Aktif Ürün</div>
                  </div>
                  <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">{{ formatDate(brand.created_at) }}</div>
                    <div class="text-sm text-gray-500">Oluşturulma</div>
                  </div>
                  <div class="text-center">
                    <div class="text-2xl font-bold text-orange-600">{{ formatDate(brand.updated_at) }}</div>
                    <div class="text-sm text-gray-500">Son Güncelleme</div>
                  </div>
                </div>
              </div>

              <!-- Audit Trail -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-4">Audit Trail</h4>
                <div class="space-y-3">
                  <div v-if="brand.created_by" class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Oluşturan:</span>
                    <div class="text-right">
                      <div class="text-sm font-medium text-gray-900">{{ brand.created_by.name }}</div>
                      <div class="text-xs text-gray-500">{{ formatDate(brand.created_at) }}</div>
                    </div>
                  </div>
                  <div v-if="brand.updated_by" class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Son Güncelleyen:</span>
                    <div class="text-right">
                      <div class="text-sm font-medium text-gray-900">{{ brand.updated_by.name }}</div>
                      <div class="text-xs text-gray-500">{{ formatDate(brand.updated_at) }}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Sağ Kolon - Logo ve Hızlı İşlemler -->
            <div class="space-y-6">
              <!-- Logo -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-4">Logo</h4>
                <div class="flex justify-center">
                  <div v-if="brand.logo?.url" class="relative">
                    <img 
                      :src="brand.logo.url" 
                      :alt="brand.name + ' logosu'" 
                      class="w-32 h-32 object-contain border border-gray-300 rounded-lg bg-white"
                    />
                    <a 
                      :href="brand.logo.url" 
                      target="_blank"
                      class="absolute top-2 right-2 bg-black bg-opacity-50 text-white p-1 rounded-full hover:bg-opacity-70"
                      title="Büyük göster"
                    >
                      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                      </svg>
                    </a>
                  </div>
                  <div v-else class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                      <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                      <p class="mt-2 text-sm text-gray-500">Logo yok</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Hızlı İşlemler -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-4">İşlemler</h4>
                <div class="space-y-3">
                  <button
                    @click="$emit('edit', brand)"
                    class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Düzenle
                  </button>
                  
                  <button
                    @click="$emit('toggle-status', brand)"
                    class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md"
                    :class="[
                      brand.is_active 
                        ? 'text-orange-700 bg-orange-50 hover:bg-orange-100' 
                        : 'text-green-700 bg-green-50 hover:bg-green-100'
                    ]"
                  >
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                    </svg>
                    {{ brand.is_active ? 'Pasif Yap' : 'Aktif Yap' }}
                  </button>
                  
                  <button
                    @click="$emit('delete', brand)"
                    class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  >
                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Sil
                  </button>
                </div>
              </div>

              <!-- ID Bilgisi -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-md font-semibold text-gray-900 mb-2">Teknik Bilgiler</h4>
                <div class="text-xs font-mono text-gray-600 break-all">
                  <div><strong>ID:</strong> {{ brand.id }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <button
            type="button"
            @click="$emit('close')"
            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:w-auto sm:text-sm"
          >
            Kapat
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  show: Boolean,
  brand: Object
})

defineEmits(['close', 'edit', 'delete', 'toggle-status'])

// Helper methods
const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>
