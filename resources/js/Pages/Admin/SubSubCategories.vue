<template>
  <AdminLayout>
    <div class="w-full">
      <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
              <h1 class="text-3xl font-bold text-gray-900">Alt-Alt Kategoriler</h1>
              <p class="mt-2 text-gray-600">Alt kategorilere bağlı alt-alt kategorileri yönetin</p>
            </div>
            <button
              @click="openCreateModal"
              class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Yeni Alt-Alt Kategori
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Alt-alt kategori adı..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @input="debouncedSearch"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Ana Kategori</label>
              <select
                v-model="filters.category_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="onCategoryChange"
              >
                <option value="">Tümü</option>
                <option v-for="category in allCategories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alt Kategori</label>
              <select
                v-model="filters.subcategory_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
                :disabled="!filters.category_id"
              >
                <option value="">Tümü</option>
                <option v-for="subcategory in filteredSubcategories" :key="subcategory.id" :value="subcategory.id">
                  {{ subcategory.name }}
                </option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.isActive"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="">Tümü</option>
                <option value="1">Aktif</option>
                <option value="0">Pasif</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
              <select
                v-model="filters.sortBy"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="order">Sıra</option>
                <option value="name">Ad</option>
                <option value="created_at">Oluşturma Tarihi</option>
                <option value="products_count">Ürün Sayısı</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Yön</label>
              <select
                v-model="filters.sortOrder"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="asc">Artan</option>
                <option value="desc">Azalan</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- SubSubcategories List -->
        <div v-else class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Alt-Alt Kategori
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Alt Kategori
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ana Kategori
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Açıklama
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ürün Sayısı
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Sıra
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
                <tr v-if="subSubcategories.data && subSubcategories.data.length === 0">
                  <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                      </svg>
                      <p class="text-lg font-medium">Alt-alt kategori bulunamadı</p>
                      <p class="text-sm">Henüz alt-alt kategori eklenmemiş veya filtrelerinizle eşleşen alt-alt kategori yok.</p>
                    </div>
                  </td>
                </tr>
                <tr
                  v-for="subSubcategory in subSubcategories.data"
                  :key="subSubcategory.id"
                  class="hover:bg-gray-50 transition-colors"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div v-if="subSubcategory.image" class="flex-shrink-0 overflow-hidden rounded-lg border border-gray-200" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; max-width: 48px; max-height: 48px;">
                        <img
                          :src="subSubcategory.image.url"
                          :alt="subSubcategory.name"
                          class="w-full h-full object-cover object-center"
                        />
                      </div>
                      <div v-else class="flex-shrink-0 h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ subSubcategory.name }}</div>
                        <div class="text-sm text-gray-500">{{ subSubcategory.slug }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ subSubcategory.subcategory?.name || '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ subSubcategory.subcategory?.category?.name || '-' }}</div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="text-sm text-gray-900 max-w-xs truncate" :title="subSubcategory.description">
                      {{ subSubcategory.description || '-' }}
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ subSubcategory.products_count || 0 }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ subSubcategory.order }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <button
                      @click="toggleStatus(subSubcategory)"
                      :class="subSubcategory.is_active 
                        ? 'bg-green-100 text-green-800 hover:bg-green-200' 
                        : 'bg-red-100 text-red-800 hover:bg-red-200'"
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full transition-colors cursor-pointer"
                    >
                      {{ subSubcategory.is_active ? 'Aktif' : 'Pasif' }}
                    </button>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(subSubcategory.created_at) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button
                        @click="editSubSubcategory(subSubcategory)"
                        class="text-blue-600 hover:text-blue-900 transition-colors"
                        title="Düzenle"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                      </button>
                      <button
                        @click="deleteSubSubcategory(subSubcategory)"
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
          <div v-if="subSubcategories.data && subSubcategories.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex-1 flex justify-between sm:hidden">
                <button
                  @click="previousPage"
                  :disabled="!subSubcategories.prev_page_url"
                  class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Önceki
                </button>
                <button
                  @click="nextPage"
                  :disabled="!subSubcategories.next_page_url"
                  class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Sonraki
                </button>
              </div>
              <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                  <p class="text-sm text-gray-700">
                    Toplam <span class="font-medium">{{ subSubcategories.total }}</span> kayıttan
                    <span class="font-medium">{{ subSubcategories.from }}</span> -
                    <span class="font-medium">{{ subSubcategories.to }}</span> arası gösteriliyor
                  </p>
                </div>
                <div>
                  <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                    <button
                      @click="previousPage"
                      :disabled="!subSubcategories.prev_page_url"
                      class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                      </svg>
                    </button>
                    
                    <button
                      v-for="page in paginationPages"
                      :key="page"
                      @click="goToPage(page)"
                      :class="page === subSubcategories.current_page 
                        ? 'bg-blue-50 border-blue-500 text-blue-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium'
                        : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium'"
                    >
                      {{ page }}
                    </button>
                    
                    <button
                      @click="nextPage"
                      :disabled="!subSubcategories.next_page_url"
                      class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                      </svg>
                    </button>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <Modal v-model:show="showModal" :max-width="'2xl'">
      <div class="p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            {{ isEditing ? 'Alt-Alt Kategori Düzenle' : 'Yeni Alt-Alt Kategori' }}
          </h3>
          <button
            @click="closeModal"
            class="text-gray-400 hover:text-gray-600 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <form @submit.prevent="submitForm" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Ana Kategori *
              </label>
              <select
                v-model="form.category_id"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                :class="{ 'border-red-500': errors.category_id }"
                @change="onFormCategoryChange"
              >
                <option value="">Seçiniz</option>
                <option v-for="category in allCategories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
              <p v-if="errors.category_id" class="mt-1 text-sm text-red-600">{{ errors.category_id }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Alt Kategori *
              </label>
              <select
                v-model="form.subcategory_id"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                :class="{ 'border-red-500': errors.subcategory_id }"
                :disabled="!form.category_id"
              >
                <option value="">Seçiniz</option>
                <option v-for="subcategory in formSubcategories" :key="subcategory.id" :value="subcategory.id">
                  {{ subcategory.name }}
                </option>
              </select>
              <p v-if="errors.subcategory_id" class="mt-1 text-sm text-red-600">{{ errors.subcategory_id }}</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Alt-Alt Kategori Adı *
              </label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                :class="{ 'border-red-500': errors.name }"
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Sıra
              </label>
              <input
                v-model.number="form.order"
                type="number"
                min="0"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                :class="{ 'border-red-500': errors.order }"
              />
              <p v-if="errors.order" class="mt-1 text-sm text-red-600">{{ errors.order }}</p>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Açıklama
            </label>
            <textarea
              v-model="form.description"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              :class="{ 'border-red-500': errors.description }"
            ></textarea>
            <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Alt-Alt Kategori Resmi
            </label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
              <div class="space-y-1 text-center">
                <div v-if="imagePreview" class="mb-4">
                  <div class="mx-auto h-32 w-32 overflow-hidden rounded-lg border border-gray-200">
                    <img :src="imagePreview" alt="Preview" class="w-full h-full object-cover object-center" />
                  </div>
                  <button
                    type="button"
                    @click="removeImage"
                    class="mt-2 text-sm text-red-600 hover:text-red-800"
                  >
                    Resmi Kaldır
                  </button>
                </div>
                <div v-else>
                  <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="flex text-sm text-gray-600">
                    <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                      <span>Dosya seçin</span>
                      <input
                        ref="fileInput"
                        type="file"
                        class="sr-only"
                        accept="image/*"
                        @change="handleFileChange"
                      />
                    </label>
                    <p class="pl-1">veya sürükleyip bırakın</p>
                  </div>
                  <p class="text-xs text-gray-500">PNG, JPG, GIF en fazla 5MB</p>
                </div>
              </div>
            </div>
            <p v-if="errors.image" class="mt-1 text-sm text-red-600">{{ errors.image }}</p>
          </div>

          <div class="flex items-center">
            <input
              v-model="form.is_active"
              type="checkbox"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label class="ml-2 block text-sm text-gray-900">
              Aktif
            </label>
          </div>

          <div class="flex justify-end space-x-3 pt-4">
            <button
              type="button"
              @click="closeModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              İptal
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="submitting" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ isEditing ? 'Güncelleniyor...' : 'Oluşturuluyor...' }}
              </span>
              <span v-else>
                {{ isEditing ? 'Güncelle' : 'Oluştur' }}
              </span>
            </button>
          </div>
        </form>
      </div>
    </Modal>

    <!-- Confirm Modal -->
    <ConfirmModal
      v-model:show="showConfirmModal"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :type="confirmModal.type"
      @confirm="confirmModal.onConfirm"
      @cancel="confirmModal.onCancel"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Modal from '@/Components/Modal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import Toaster from '@/Components/Toaster.vue';
import { debounce } from 'lodash';

// Props
const props = defineProps({
  subSubcategories: {
    type: Object,
    default: () => ({})
  },
  filters: {
    type: Object,
    default: () => ({})
  },
  allCategories: {
    type: Array,
    default: () => []
  },
  allSubcategories: {
    type: Array,
    default: () => []
  }
});

// Composables
const toaster = ref(null);

// Reactive data
const loading = ref(false);
const showModal = ref(false);
const showConfirmModal = ref(false);
const submitting = ref(false);
const isEditing = ref(false);
const imagePreview = ref(null);
const fileInput = ref(null);

const filters = reactive({
  search: props.filters.search || '',
  category_id: props.filters.category_id || '',
  subcategory_id: props.filters.subcategory_id || '',
  isActive: props.filters.isActive || '',
  sortBy: props.filters.sortBy || 'order',
  sortOrder: props.filters.sortOrder || 'asc',
  page: 1
});

const form = reactive({
  id: null,
  name: '',
  description: '',
  category_id: '',
  subcategory_id: '',
  image: null,
  is_active: true,
  order: 0
});

const errors = ref({});

const confirmModal = reactive({
  title: '',
  message: '',
  type: 'danger',
  onConfirm: () => {},
  onCancel: () => {}
});

// Computed
const subSubcategories = computed(() => {
  return props.subSubcategories || { data: [], total: 0 };
});

const filteredSubcategories = computed(() => {
  if (!filters.category_id) return [];
  return props.allSubcategories.filter(sub => sub.category_id === filters.category_id);
});

const formSubcategories = computed(() => {
  if (!form.category_id) return [];
  return props.allSubcategories.filter(sub => sub.category_id === form.category_id);
});

const paginationPages = computed(() => {
  const current = subSubcategories.value.current_page || 1;
  const last = subSubcategories.value.last_page || 1;
  const pages = [];
  
  let start = Math.max(1, current - 2);
  let end = Math.min(last, current + 2);
  
  if (end - start < 4) {
    if (start === 1) {
      end = Math.min(last, start + 4);
    } else {
      start = Math.max(1, end - 4);
    }
  }
  
  for (let i = start; i <= end; i++) {
    pages.push(i);
  }
  
  return pages;
});

// Watchers
watch(() => form.category_id, (newVal) => {
  if (!newVal) {
    form.subcategory_id = '';
  }
});

// Methods
const formatDate = (dateString) => {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
};

const debouncedSearch = debounce(() => {
  applyFilters();
}, 500);

const onCategoryChange = () => {
  filters.subcategory_id = '';
  applyFilters();
};

const onFormCategoryChange = () => {
  form.subcategory_id = '';
};

const applyFilters = () => {
  loading.value = true;
  
  const queryParams = { ...filters };
  
  // Boş değerleri temizle
  Object.keys(queryParams).forEach(key => {
    if (queryParams[key] === '' || queryParams[key] === null) {
      delete queryParams[key];
    }
  });

  router.get(route('admin.alt-alt-kategoriler'), queryParams, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => {
      loading.value = false;
    }
  });
};

const openCreateModal = () => {
  resetForm();
  isEditing.value = false;
  showModal.value = true;
};

const editSubSubcategory = (subSubcategory) => {
  resetForm();
  isEditing.value = true;
  
  form.id = subSubcategory.id;
  form.name = subSubcategory.name;
  form.description = subSubcategory.description || '';
  form.subcategory_id = subSubcategory.subcategory_id;
  form.category_id = subSubcategory.subcategory?.category_id || '';
  form.is_active = subSubcategory.is_active;
  form.order = subSubcategory.order || 0;
  
  if (subSubcategory.image && subSubcategory.image.url) {
    imagePreview.value = subSubcategory.image.url;
  }
  
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  resetForm();
};

const resetForm = () => {
  form.id = null;
  form.name = '';
  form.description = '';
  form.category_id = '';
  form.subcategory_id = '';
  form.image = null;
  form.is_active = true;
  form.order = 0;
  imagePreview.value = null;
  errors.value = {};
  
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    form.image = file;
    
    // Preview
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

const removeImage = () => {
  form.image = null;
  imagePreview.value = null;
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

const submitForm = () => {
  if (submitting.value) return;
  
  submitting.value = true;
  errors.value = {};

  const formData = new FormData();
  formData.append('name', form.name);
  formData.append('description', form.description);
  formData.append('subcategory_id', form.subcategory_id);
  formData.append('is_active', form.is_active ? '1' : '0');
  formData.append('order', form.order);
  
  // Image handling based on operation type
  if (isEditing.value) {
    // For update: only send new image if file is selected
    if (form.image instanceof File) {
      formData.append('image', form.image);
    }
    // If image was removed, we'll handle it by not sending image data
  } else {
    // For create: send file if selected
    if (form.image instanceof File) {
      formData.append('image', form.image);
    }
  }

  const url = isEditing.value 
    ? route('sub-subcategories.update', form.id)
    : route('sub-subcategories.store');

  const options = {
    preserveScroll: true,
    onSuccess: () => {
      closeModal();
      toaster.value?.success(isEditing.value 
        ? 'Alt-alt kategori başarıyla güncellendi' 
        : 'Alt-alt kategori başarıyla oluşturuldu'
      );
    },
    onError: (errors) => {
      errors.value = errors;
      toaster.value?.error('Lütfen formu kontrol edin');
    },
    onFinish: () => {
      submitting.value = false;
    }
  };

  if (isEditing.value) {
    formData.append('_method', 'PUT');
    router.post(url, formData, options);
  } else {
    router.post(url, formData, options);
  }
};

const toggleStatus = (subSubcategory) => {
  const newStatus = !subSubcategory.is_active;
  
  router.patch(route('sub-subcategories.toggle-active', subSubcategory.id), {}, {
    preserveScroll: true,
    onSuccess: () => {
      subSubcategory.is_active = newStatus;
      toaster.value?.success(`Alt-alt kategori durumu ${newStatus ? 'aktif' : 'pasif'} olarak güncellendi`);
    },
    onError: () => {
      toaster.value?.error('Durum güncellenemedi');
    }
  });
};

const deleteSubSubcategory = (subSubcategory) => {
  confirmModal.title = 'Alt-Alt Kategori Sil';
  confirmModal.message = `"${subSubcategory.name}" alt-alt kategorisini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`;
  confirmModal.type = 'danger';
  confirmModal.onConfirm = () => {
    router.delete(route('sub-subcategories.destroy', subSubcategory.id), {
      preserveScroll: true,
      onSuccess: () => {
        showConfirmModal.value = false;
        toaster.value?.success('Alt-alt kategori başarıyla silindi');
      },
      onError: () => {
        toaster.value?.error('Alt-alt kategori silinemedi');
      }
    });
  };
  confirmModal.onCancel = () => {
    showConfirmModal.value = false;
  };
  
  showConfirmModal.value = true;
};

const previousPage = () => {
  if (subSubcategories.value.prev_page_url) {
    filters.page = subSubcategories.value.current_page - 1;
    applyFilters();
  }
};

const nextPage = () => {
  if (subSubcategories.value.next_page_url) {
    filters.page = subSubcategories.value.current_page + 1;
    applyFilters();
  }
};

const goToPage = (page) => {
  filters.page = page;
  applyFilters();
};

// Lifecycle
onMounted(() => {
  // URL'den sayfa numarasını al
  const urlParams = new URLSearchParams(window.location.search);
  const page = urlParams.get('page');
  if (page) {
    filters.page = parseInt(page);
  }
});
</script>
