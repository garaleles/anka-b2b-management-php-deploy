<template>
  <AdminLayout>
    <div class="w-full">
      <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
              <h1 class="text-3xl font-bold text-gray-900">Ürünler</h1>
              <p class="mt-2 text-gray-600">Ürünleri yönetin ve düzenleyin</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
              <!-- Excel Operations Button -->
              <button
                @click="showExcelModal = true"
                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Excel İşlemleri
              </button>
              
              <!-- Add Product Button -->
              <button
                @click="openCreateModal"
                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Yeni Ürün
              </button>
            </div>
          </div>
        </div>

        <!-- Filters -->
        <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
          <!-- İlk Satır - Arama ve Kategoriler -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <!-- Search -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
              <input
                v-model="filters.search"
                type="text"
                placeholder="Ürün adı, kodu, açıklama..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @input="debouncedSearch"
              />
            </div>
            
            <!-- Category -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="filters.category_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="onCategoryFilterChange"
              >
                <option value="">Tüm Kategoriler</option>
                <option 
                  v-for="category in allCategories" 
                  :key="category.id" 
                  :value="category.id"
                >
                  {{ category.name }}
                </option>
              </select>
            </div>

            <!-- Subcategory -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alt Kategori</label>
              <select
                v-model="filters.subcategory_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="onSubcategoryFilterChange"
                :disabled="!filters.category_id"
              >
                <option value="">Tüm Alt Kategoriler</option>
                <option 
                  v-for="subcategory in filteredSubcategoriesForFilter" 
                  :key="subcategory.id" 
                  :value="subcategory.id"
                >
                  {{ subcategory.name }}
                </option>
              </select>
            </div>

            <!-- Sub-subcategory -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Alt-Alt Kategori</label>
              <select
                v-model="filters.sub_subcategory_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
                :disabled="!filters.subcategory_id"
              >
                <option value="">Tüm Alt-Alt Kategoriler</option>
                <option 
                  v-for="subSubcategory in filteredSubSubcategoriesForFilter" 
                  :key="subSubcategory.id" 
                  :value="subSubcategory.id"
                >
                  {{ subSubcategory.name }}
                </option>
              </select>
            </div>
          </div>

          <!-- İkinci Satır - Diğer Filtreler -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Brand -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Marka</label>
              <select
                v-model="filters.brand_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="">Tüm Markalar</option>
                <option 
                  v-for="brand in allBrands" 
                  :key="brand.id" 
                  :value="brand.id"
                >
                  {{ brand.name }}
                </option>
              </select>
            </div>

            <!-- Status -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
              <select
                v-model="filters.is_active"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="">Tümü</option>
                <option value="1">Aktif</option>
                <option value="0">Pasif</option>
              </select>
            </div>

            <!-- Sort -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
              <select
                v-model="filters.sortBy"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="created_at">Oluşturma Tarihi</option>
                <option value="name">Ürün Adı</option>
                <option value="price">Fiyat</option>
                <option value="stock">Stok</option>
                <option value="sold_quantity">Satış Miktarı</option>
              </select>
            </div>

            <!-- Sort Order -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Yön</label>
              <select
                v-model="filters.sortOrder"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                @change="applyFilters"
              >
                <option value="desc">Azalan</option>
                <option value="asc">Artan</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- Products List -->
        <div v-else class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ürün
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kategori
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Marka
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Renk
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Fiyat
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Stok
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
                <tr v-if="products.data && products.data.length === 0">
                  <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                      </svg>
                      <p class="text-lg font-medium">Ürün bulunamadı</p>
                      <p class="text-sm">Henüz ürün eklenmemiş veya filtrelerinizle eşleşen ürün yok.</p>
                    </div>
                  </td>
                </tr>
                <tr
                  v-for="product in products.data"
                  :key="product.id"
                  class="hover:bg-gray-50 transition-colors"
                >
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div v-if="product.main_image" class="flex-shrink-0 overflow-hidden rounded-lg border border-gray-200" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; max-width: 48px; max-height: 48px;">
                        <img
                          :src="product.main_image"
                          :alt="product.name"
                          class="w-full h-full object-cover object-center"
                        />
                      </div>
                      <div v-else class="flex-shrink-0 h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                        <div class="text-sm text-gray-500">{{ product.product_code || product.sku }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                      {{ product.category?.name || '-' }}
                      <span v-if="product.subcategory" class="text-gray-500">
                        / {{ product.subcategory.name }}
                      </span>
                      <span v-if="product.sub_subcategory" class="text-gray-500">
                        / {{ product.sub_subcategory.name }}
                      </span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ product.brand?.name || '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div v-if="product.color && (product.color.name || product.color.code)" class="flex items-center">
                      <div 
                        v-if="product.color.code" 
                        class="w-4 h-4 rounded-full border border-gray-300 mr-2 flex-shrink-0"
                        :style="{ backgroundColor: product.color.code }"
                        :title="product.color.name || product.color.code"
                      ></div>
                      <span class="text-sm text-gray-900">{{ product.color.name || product.color.code }}</span>
                    </div>
                    <div v-else class="text-sm text-gray-500">-</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ formatPrice(product.price) }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                      <span :class="getStockClass(product.stock, product.low_stock_threshold)">
                        {{ product.stock }}
                      </span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <button
                      @click="toggleStatus(product)"
                      :class="product.is_active 
                        ? 'bg-green-100 text-green-800 hover:bg-green-200' 
                        : 'bg-red-100 text-red-800 hover:bg-red-200'"
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full transition-colors cursor-pointer"
                    >
                      {{ product.is_active ? 'Aktif' : 'Pasif' }}
                    </button>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(product.created_at) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                      <button
                        @click="editProduct(product)"
                        class="text-blue-600 hover:text-blue-900 transition-colors"
                        title="Düzenle"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                      </button>
                      <button
                        @click="deleteProduct(product)"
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
          <div v-if="products.data && products.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex flex-1 justify-between sm:hidden">
                <button
                  :disabled="!products.prev_page_url"
                  @click="goToPage(products.current_page - 1)"
                  class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Önceki
                </button>
                <button
                  :disabled="!products.next_page_url"
                  @click="goToPage(products.current_page + 1)"
                  class="relative ml-3 inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Sonraki
                </button>
              </div>
              <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                  <p class="text-sm text-gray-700">
                    <span class="font-medium">{{ products.from }}</span>
                    -
                    <span class="font-medium">{{ products.to }}</span>
                    arası,
                    <span class="font-medium">{{ products.total }}</span>
                    ürün
                  </p>
                </div>
                <div>
                  <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                    <button
                      :disabled="!products.prev_page_url"
                      @click="goToPage(products.current_page - 1)"
                      class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                      </svg>
                    </button>
                    
                    <template v-for="page in paginationPages" :key="page">
                      <button
                        v-if="page !== '...'"
                        @click="goToPage(page)"
                        :class="page === products.current_page
                          ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                          : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                        class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                      >
                        {{ page }}
                      </button>
                      <span v-else class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                        ...
                      </span>
                    </template>
                    
                    <button
                      :disabled="!products.next_page_url"
                      @click="goToPage(products.current_page + 1)"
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
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold text-gray-900">
            {{ isEditing ? 'Ürün Düzenle' : 'Yeni Ürün Oluştur' }}
          </h2>
          <button
            type="button"
            @click="closeModal"
            class="text-gray-400 hover:text-gray-600 focus:outline-none"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <form @submit.prevent="submitForm">
          <!-- Tabs -->
          <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex space-x-8">
              <button
                v-for="tab in tabs"
                :key="tab.id"
                type="button"
                @click="activeTab = tab.id"
                :class="activeTab === tab.id
                  ? 'border-blue-500 text-blue-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap"
              >
                {{ tab.name }}
              </button>
            </nav>
          </div>

          <!-- Tab Content -->
          <div class="space-y-6">
            <!-- Basic Info Tab -->
            <div v-if="activeTab === 'basic'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Ürün Adı *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Ürün adını girin"
                />
                <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Ürün Kodu *
                </label>
                <input
                  v-model="form.product_code"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Ürün kodunu girin"
                />
                <p v-if="errors.product_code" class="mt-1 text-sm text-red-600">{{ errors.product_code }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Barkod
                </label>
                <input
                  v-model="form.barcode"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Barkod girin"
                />
                <p v-if="errors.barcode" class="mt-1 text-sm text-red-600">{{ errors.barcode }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Fiyat *
                </label>
                <input
                  v-model.number="form.price"
                  type="number"
                  step="0.01"
                  min="0"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0.00"
                />
                <p v-if="errors.price" class="mt-1 text-sm text-red-600">{{ errors.price }}</p>
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Açıklama
                </label>
                <textarea
                  v-model="form.description"
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Ürün açıklaması"
                ></textarea>
                <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
              </div>
            </div>

            <!-- Categories Tab -->
            <div v-if="activeTab === 'categories'" class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Ana Kategori *
                </label>
                <select
                  v-model="form.category_id"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  @change="onCategoryChange"
                >
                  <option value="">Kategori Seçin</option>
                  <option 
                    v-for="category in allCategories" 
                    :key="category.id" 
                    :value="category.id"
                  >
                    {{ category.name }}
                  </option>
                </select>
                <p v-if="errors.category_id" class="mt-1 text-sm text-red-600">{{ errors.category_id }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Alt Kategori
                </label>
                <select
                  v-model="form.subcategory_id"
                  :disabled="!form.category_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
                  @change="onSubcategoryChange"
                >
                  <option value="">Alt Kategori Seçin</option>
                  <option 
                    v-for="subcategory in filteredSubcategories" 
                    :key="subcategory.id" 
                    :value="subcategory.id"
                  >
                    {{ subcategory.name }}
                  </option>
                </select>
                <p v-if="errors.subcategory_id" class="mt-1 text-sm text-red-600">{{ errors.subcategory_id }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Alt-Alt Kategori
                </label>
                <select
                  v-model="form.sub_subcategory_id"
                  :disabled="!form.subcategory_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
                >
                  <option value="">Alt-Alt Kategori Seçin</option>
                  <option 
                    v-for="subSubcategory in filteredSubSubcategories" 
                    :key="subSubcategory.id" 
                    :value="subSubcategory.id"
                  >
                    {{ subSubcategory.name }}
                  </option>
                </select>
                <p v-if="errors.sub_subcategory_id" class="mt-1 text-sm text-red-600">{{ errors.sub_subcategory_id }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Marka
                </label>
                <select
                  v-model="form.brand_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                  <option value="">Marka Seçin</option>
                  <option 
                    v-for="brand in allBrands" 
                    :key="brand.id" 
                    :value="brand.id"
                  >
                    {{ brand.name }}
                  </option>
                </select>
                <p v-if="errors.brand_id" class="mt-1 text-sm text-red-600">{{ errors.brand_id }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Birim
                </label>
                <select
                  v-model="form.unit_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                  <option value="">Birim Seçin</option>
                  <option 
                    v-for="unit in allUnits" 
                    :key="unit.id" 
                    :value="unit.id"
                  >
                    {{ unit.name }}
                  </option>
                </select>
                <p v-if="errors.unit_id" class="mt-1 text-sm text-red-600">{{ errors.unit_id }}</p>
              </div>
            </div>

            <!-- Inventory Tab -->
            <div v-if="activeTab === 'inventory'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Stok Miktarı *</label>
                <input
                  v-model.number="form.stock"
                  type="number"
                  min="0"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0"
                />
                <p v-if="errors.stock" class="mt-1 text-sm text-red-600">{{ errors.stock }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Stok Seviyesi</label>
                <input
                  v-model.number="form.low_stock_threshold"
                  type="number"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0"
                />
                <p v-if="errors.low_stock_threshold" class="mt-1 text-sm text-red-600">{{ errors.low_stock_threshold }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Paket Başı Adet *</label>
                <input
                  v-model.number="form.items_per_package"
                  type="number"
                  min="1"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="1"
                />
                <p v-if="errors.items_per_package" class="mt-1 text-sm text-red-600">{{ errors.items_per_package }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ambalaj Türü</label>
                <input
                  v-model="form.packaging"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Kutu / Poşet / Palet vb."
                />
                <p v-if="errors.packaging" class="mt-1 text-sm text-red-600">{{ errors.packaging }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Hacim
                </label>
                <input
                  v-model.number="form.volume"
                  type="number"
                  step="0.01"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0.00"
                />
                <p v-if="errors.volume" class="mt-1 text-sm text-red-600">{{ errors.volume }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Ağırlık
                </label>
                <input
                  v-model.number="form.weight"
                  type="number"
                  step="0.01"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0.00"
                />
                <p v-if="errors.weight" class="mt-1 text-sm text-red-600">{{ errors.weight }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  KDV Oranı (%)
                </label>
                <input
                  v-model.number="form.tax_rate"
                  type="number"
                  step="0.01"
                  min="0"
                  max="100"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="18.00"
                />
                <p v-if="errors.tax_rate" class="mt-1 text-sm text-red-600">{{ errors.tax_rate }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  İlk İndirim Oranı (%)
                </label>
                <input
                  v-model.number="form.discount_01"
                  type="number"
                  step="0.01"
                  min="0"
                  max="100"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0.00"
                />
                <p v-if="errors.discount_01" class="mt-1 text-sm text-red-600">{{ errors.discount_01 }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  İkinci İndirim Oranı (%)
                </label>
                <input
                  v-model.number="form.discount_02"
                  type="number"
                  step="0.01"
                  min="0"
                  max="100"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0.00"
                />
                <p v-if="errors.discount_02" class="mt-1 text-sm text-red-600">{{ errors.discount_02 }}</p>
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Renk Bilgisi</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div class="md:col-span-2 space-y-2">
                    <input
                      v-model="form.color.name"
                      type="text"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                      placeholder="Renk adı (örn: Kırmızı)"
                    />
                    <div class="flex items-center space-x-4">
                      <div class="flex-1">
                        <input
                          v-model="form.color.code"
                          type="text"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="#FF0000"
                        />
                      </div>
                      <div>
                        <input
                          v-model="form.color.code"
                          type="color"
                          class="w-12 h-10 p-1 border border-gray-300 rounded cursor-pointer"
                        />
                      </div>
                    </div>
                    <p v-if="errors['color.name']" class="mt-1 text-sm text-red-600">{{ errors['color.name'] }}</p>
                    <p v-if="errors['color.code']" class="mt-1 text-sm text-red-600">{{ errors['color.code'] }}</p>
                  </div>
                  <div class="flex items-center justify-center">
                    <div v-if="form.color.code" :style="{ backgroundColor: form.color.code }" class="w-16 h-16 rounded-full border border-gray-300 shadow-inner" title="Seçilen Renk"></div>
                    <div v-else class="text-gray-400 text-sm">Renk seçilmedi</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Settings Tab -->
            <div v-if="activeTab === 'settings'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Etiketler
                </label>
                <input
                  v-model="tagsInput"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Etiketleri virgülle ayırın"
                  @blur="processTags"
                />
                <div v-if="form.tags && form.tags.length > 0" class="mt-2 flex flex-wrap gap-2">
                  <span
                    v-for="(tag, index) in form.tags"
                    :key="index"
                    class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full"
                  >
                    {{ tag }}
                    <button
                      type="button"
                      @click="removeTag(index)"
                      class="ml-1 text-blue-600 hover:text-blue-800"
                    >
                      ×
                    </button>
                  </span>
                </div>
                <p v-if="errors.tags" class="mt-1 text-sm text-red-600">{{ errors.tags }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Sıra
                </label>
                <input
                  v-model.number="form.sort_order"
                  type="number"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="0"
                />
                <p v-if="errors.sort_order" class="mt-1 text-sm text-red-600">{{ errors.sort_order }}</p>
              </div>

              <div class="flex items-center space-x-6">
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
                
                <div class="flex items-center">
                  <input
                    v-model="form.is_featured"
                    type="checkbox"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-900">
                    Öne Çıkan
                  </label>
                </div>
                
                <div class="flex items-center">
                  <input
                    v-model="form.is_spot_product"
                    type="checkbox"
                    class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-900">
                    <span class="text-orange-600 font-medium">Spot Ürün</span>
                    <span class="text-xs text-gray-500 block">İskontolar sıfırlanır</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Images Tab -->
            <div v-if="activeTab === 'images'" class="space-y-6">
              <!-- Image Upload Area -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Ürün Resimleri
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                  <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                      <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600">
                      <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                        <span>Resim seçin veya sürükleyip bırakın</span>
                        <input
                          ref="imageInput"
                          type="file"
                          multiple
                          class="sr-only"
                          accept="image/*"
                          @change="handleImageChange"
                        />
                      </label>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF en fazla 5MB (Çoklu seçim)</p>
                  </div>
                </div>
                <p v-if="errors.images" class="mt-1 text-sm text-red-600">{{ errors.images }}</p>
              </div>

              <!-- Images Preview -->
              <div v-if="allImagesPreviews.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div 
                  v-for="(preview, index) in allImagesPreviews" 
                  :key="index"
                  class="relative group"
                >
                  <div class="overflow-hidden rounded-lg border-2" :class="preview.isMain ? 'border-yellow-400' : 'border-gray-200'">
                    <div class="aspect-square">
                      <img :src="preview.url" alt="Preview" class="w-full h-full object-cover object-center" />
                    </div>
                  </div>
                  
                  <!-- Star Icon for Main Image -->
                  <button
                    type="button"
                    @click="setMainImage(index)"
                    class="absolute top-2 left-2 w-8 h-8 rounded-full flex items-center justify-center transition-all"
                    :class="preview.isMain 
                      ? 'bg-yellow-500 text-white shadow-lg' 
                      : 'bg-white bg-opacity-75 text-gray-400 hover:text-yellow-500 hover:bg-opacity-100'"
                  >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                  </button>
                  
                  <!-- Remove Button -->
                  <button
                    type="button"
                    @click="removeImage(index)"
                    class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                  </button>
                  
                  <!-- Main Image Label -->
                  <div v-if="preview.isMain" class="absolute bottom-0 left-0 right-0 bg-yellow-500 text-white text-xs text-center py-1 rounded-b-lg">
                    Ana Resim
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="flex justify-end space-x-3 pt-6 mt-6 border-t border-gray-200">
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
      :confirmText="confirmModal.confirmText"
      :cancelText="confirmModal.cancelText"
      :type="confirmModal.type"
      @confirm="confirmModal.onConfirm"
      @cancel="handleConfirmModalCancel"
    />

    <!-- Excel Operations Modal -->
    <Modal v-model:show="showExcelModal" :max-width="'4xl'">
      <div class="p-6">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold text-gray-900">Excel İşlemleri</h2>
          <button
            type="button"
            @click="closeExcelModal"
            class="text-gray-400 hover:text-gray-600 focus:outline-none"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Download Templates Section -->
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
              <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h.01M17 7h.01M7 17h.01M17 17h.01" />
              </svg>
              Şablon İndirme
            </h3>
            
            <div class="space-y-4">
              <!-- Product Template Download -->
              <div class="bg-white rounded-lg p-4 border border-gray-200">
                <h4 class="font-medium text-gray-900 mb-2">Ürün Şablonu</h4>
                <p class="text-sm text-gray-600 mb-3">Yeni ürünleri toplu olarak kaydetmek için Excel şablonunu indirin.</p>
                <button
                  @click="downloadProductTemplate"
                  :disabled="templateDownloading"
                  class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg v-if="templateDownloading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  {{ templateDownloading ? 'İndiriliyor...' : 'Ürün Şablonu İndir' }}
                </button>
              </div>

              <!-- Price Update Template Download -->
              <div class="bg-white rounded-lg p-4 border border-gray-200">
                <h4 class="font-medium text-gray-900 mb-2">Fiyat Güncelleme Şablonu</h4>
                <p class="text-sm text-gray-600 mb-3">Mevcut ürünlerin fiyatlarını toplu olarak güncellemek için şablon indirin.</p>
                <div class="space-y-3">
                  <div class="flex items-center">
                    <input
                      v-model="priceTemplateFilters"
                      type="checkbox"
                      id="applyFilters"
                      class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                    />
                    <label for="applyFilters" class="ml-2 text-sm text-gray-700">
                      Mevcut filtreleri uygula
                    </label>
                  </div>
                  <button
                    @click="downloadPriceTemplate"
                    :disabled="priceTemplateDownloading"
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg v-if="priceTemplateDownloading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ priceTemplateDownloading ? 'İndiriliyor...' : 'Fiyat Şablonu İndir' }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Upload Files Section -->
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
              <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
              </svg>
              Dosya Yükleme
            </h3>
            
            <div class="space-y-4">
              <!-- Product Upload -->
              <div class="bg-white rounded-lg p-4 border border-gray-200">
                <h4 class="font-medium text-gray-900 mb-2">Ürün Yükleme</h4>
                <p class="text-sm text-gray-600 mb-3">Doldurulmuş ürün şablonunu yükleyerek toplu ürün kaydı yapın.</p>
                <div class="space-y-3">
                  <input
                    ref="productFileInput"
                    type="file"
                    accept=".xlsx,.xls"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    @change="handleProductFileSelect"
                  />
                  <button
                    @click="uploadProductFile"
                    :disabled="!selectedProductFile || productUploading"
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg v-if="productUploading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                    </svg>
                    {{ productUploading ? 'Yükleniyor...' : 'Ürünleri Yükle' }}
                  </button>
                </div>
              </div>

              <!-- Price Update Upload -->
              <div class="bg-white rounded-lg p-4 border border-gray-200">
                <h4 class="font-medium text-gray-900 mb-2">Fiyat Güncelleme</h4>
                <p class="text-sm text-gray-600 mb-3">Doldurulmuş fiyat şablonunu yükleyerek toplu fiyat güncellemesi yapın.</p>
                <div class="space-y-3">
                  <input
                    ref="priceFileInput"
                    type="file"
                    accept=".xlsx,.xls"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    @change="handlePriceFileSelect"
                  />
                  <button
                    @click="uploadPriceFile"
                    :disabled="!selectedPriceFile || priceUploading"
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg v-if="priceUploading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                    </svg>
                    {{ priceUploading ? 'Güncelleniyor...' : 'Fiyatları Güncelle' }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Results Section -->
        <div v-if="excelResults" class="mt-6 bg-gray-50 rounded-lg p-4">
          <h3 class="text-lg font-medium text-gray-900 mb-4">İşlem Sonuçları</h3>
          
          <!-- Success Results -->
          <div v-if="excelResults.success && excelResults.success.length > 0" class="mb-4">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
              <h4 class="text-sm font-medium text-green-900 mb-2">
                Başarılı ({{ excelResults.success.length }})
              </h4>
              <div class="max-h-40 overflow-y-auto">
                <div v-for="item in excelResults.success" :key="item.row || item.id" class="text-xs text-green-700 mb-1">
                  {{ item.name || item.product_code }} - Satır {{ item.row }}
                </div>
              </div>
            </div>
          </div>

          <!-- Error Results -->
          <div v-if="excelResults.errors && excelResults.errors.length > 0" class="mb-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <h4 class="text-sm font-medium text-red-900 mb-2">
                Hatalar ({{ excelResults.errors.length }})
              </h4>
              <div class="max-h-40 overflow-y-auto">
                <div v-for="error in excelResults.errors" :key="error.row || error.id" class="text-xs text-red-700 mb-2">
                  <strong>Satır {{ error.row }}:</strong> 
                  <span v-if="Array.isArray(error.errors)">{{ error.errors.join(', ') }}</span>
                  <span v-else>{{ error.error || error.errors }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Summary Stats -->
          <div v-if="excelResults.total_rows || excelResults.total_updates" class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div v-if="excelResults.total_rows" class="text-center">
              <div class="text-2xl font-bold text-gray-900">{{ excelResults.total_rows }}</div>
              <div class="text-sm text-gray-600">Toplam Satır</div>
            </div>
            <div v-if="excelResults.processed_rows" class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ excelResults.processed_rows }}</div>
              <div class="text-sm text-gray-600">İşlenen</div>
            </div>
            <div v-if="excelResults.successful_updates" class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ excelResults.successful_updates }}</div>
              <div class="text-sm text-gray-600">Başarılı</div>
            </div>
            <div v-if="excelResults.failed_updates" class="text-center">
              <div class="text-2xl font-bold text-red-600">{{ excelResults.failed_updates }}</div>
              <div class="text-sm text-gray-600">Başarısız</div>
            </div>
          </div>
        </div>

        <div class="flex justify-end mt-6">
          <button
            @click="closeExcelModal"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Kapat
          </button>
        </div>
      </div>
    </Modal>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, nextTick } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Modal from '@/Components/Modal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { debounce } from 'lodash';

// Props
const props = defineProps({
  allCategories: Array,
  allSubcategories: Array,
  allSubSubcategories: Array,
  allBrands: Array,
  allUnits: Array,
  filters: Object,
  errors: Object,
});

// Reactive data
const loading = ref(false);
const showModal = ref(false);
const showConfirmModal = ref(false);
const showExcelModal = ref(false);
const products = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  per_page: 20,
  total: 0,
  from: 0,
  to: 0
});
const isEditing = ref(false);
const submitting = ref(false);
const activeTab = ref('basic');

// Excel operations state
const templateDownloading = ref(false);
const priceTemplateDownloading = ref(false);
const productUploading = ref(false);
const priceUploading = ref(false);
const priceTemplateFilters = ref(false);
const selectedProductFile = ref(null);
const selectedPriceFile = ref(null);
const excelResults = ref(null);

// Refs
const toaster = ref(null);
const mainImageInput = ref(null);
const additionalImagesInput = ref(null);
const productFileInput = ref(null);
const priceFileInput = ref(null);

// Form data
const form = reactive({
  id: null,
  name: '',
  product_code: '',
  barcode: '',
  price: 0,
  description: '',
  category_id: '',
  subcategory_id: '',
  sub_subcategory_id: '',
  brand_id: '',
  unit_id: '',
  stock: 0,
  low_stock_threshold: 0,
  items_per_package: 1,
  volume: 0,
  weight: 0,
  tax_rate: 20,
  discount_01: 0,
  discount_02: 0,
  packaging: '',
  color: { name: '', code: '#000000' },
  tags: [],
  sort_order: 0,
  is_active: true,
  is_featured: false,
  is_spot_product: false,
  images: []
});

// Filters
const filters = reactive({
  search: props.filters?.search || '',
  category_id: props.filters?.category_id || '',
  subcategory_id: props.filters?.subcategory_id || '',
  sub_subcategory_id: props.filters?.sub_subcategory_id || '',
  brand_id: props.filters?.brand_id || '',
  is_active: props.filters?.is_active || '',
  sortBy: props.filters?.sortBy || 'created_at',
  sortOrder: props.filters?.sortOrder || 'desc'
});

// Errors
const errors = ref(props.errors || {});

// Image previews
const allImagesPreviews = ref([]);

// File input refs
const imageInput = ref(null);

// Tags input
const tagsInput = ref('');

// Tabs
const tabs = ref([
  { id: 'basic', name: 'Temel Bilgiler' },
  { id: 'categories', name: 'Kategoriler' },
  { id: 'inventory', name: 'Stok & Fiyat' },
  { id: 'settings', name: 'Ayarlar' },
  { id: 'images', name: 'Resimler' }
]);

// Confirm modal
const confirmModal = reactive({
  title: '',
  message: '',
  confirmText: 'Evet',
  cancelText: 'Hayır',
  type: 'danger',
  onConfirm: () => {},
  onCancel: () => {}
});

// Computed
const filteredSubcategories = computed(() => {
  if (!form.category_id) return [];
  return props.allSubcategories?.filter(sub => sub.category_id === form.category_id) || [];
});

const filteredSubSubcategories = computed(() => {
  if (!form.subcategory_id) return [];
  return props.allSubSubcategories?.filter(subSub => subSub.subcategory_id === form.subcategory_id) || [];
});

// Computed properties for filters
const filteredSubcategoriesForFilter = computed(() => {
  if (!filters.category_id) return [];
  return props.allSubcategories?.filter(sub => sub.category_id === filters.category_id) || [];
});

const filteredSubSubcategoriesForFilter = computed(() => {
  if (!filters.subcategory_id) return [];
  return props.allSubSubcategories?.filter(subSub => subSub.subcategory_id === filters.subcategory_id) || [];
});

const paginationPages = computed(() => {
  if (!products.value?.last_page) return [];
  
  const current = products.value.current_page;
  const last = products.value.last_page;
  const pages = [];
  
  // Always show first page
  if (current > 3) {
    pages.push(1);
    if (current > 4) pages.push('...');
  }
  
  // Show pages around current
  for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) {
    pages.push(i);
  }
  
  // Always show last page
  if (current < last - 2) {
    if (current < last - 3) pages.push('...');
    pages.push(last);
  }
  
  return pages;
});

// Methods
const fetchProducts = async (page = 1) => {
  loading.value = true;
  
  try {
    const response = await fetch(`/admin/urunler?page=${page}&limit=20&${new URLSearchParams(filters).toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    
    if (response.status === 404) {
      console.error('Ürün listesi endpoint 404 döndü. URL veya route adı uyuşmazlığı olabilir.');
    }
    if (response.ok) {
      const result = await response.json();
      
      // API'den gelen meta bilgilerini products.value'ya uygun formata dönüştür
      products.value = {
        data: result.data,
        current_page: result.meta.page,
        last_page: result.meta.pages,
        per_page: result.meta.limit,
        total: result.meta.total,
        from: ((result.meta.page - 1) * result.meta.limit) + 1,
        to: Math.min(result.meta.page * result.meta.limit, result.meta.total),
        prev_page_url: result.meta.page > 1 ? true : false,
        next_page_url: result.meta.page < result.meta.pages ? true : false
      };
    }
  } catch (error) {
    console.error('Products fetch error:', error);
  } finally {
    loading.value = false;
  }
};

const debouncedSearch = debounce(() => {
  applyFilters();
}, 300);

const applyFilters = () => {
  fetchProducts(1);
};

const goToPage = (page) => {
  if (page < 1 || page > products.value?.last_page) return;
  fetchProducts(page);
};

const openCreateModal = () => {
  resetForm();
  isEditing.value = false;
  activeTab.value = 'basic';
  showModal.value = true;
};

const editProduct = (product) => {
  resetForm();
  isEditing.value = true;
  activeTab.value = 'basic';
  
  // Fill form with product data
  Object.keys(form).forEach(key => {
    if (product[key] !== undefined) {
      form[key] = product[key];
    }
  });
  // Compatibility: if backend returns stock & low_stock_threshold ensure they fill form
  if (product.stock !== undefined) form.stock = product.stock;
  if (product.low_stock_threshold !== undefined) form.low_stock_threshold = product.low_stock_threshold;
  if (!form.color) form.color = { name: '', code: '#000000' };
  if (!form.color.code) form.color.code = '#000000';
  
  // Handle existing images
  allImagesPreviews.value = [];
  if (product.images && Array.isArray(product.images)) {
    product.images.forEach(image => {
      allImagesPreviews.value.push({
        url: image.url,
        file: null, // Existing image, no file
        isMain: image.is_main || false,
        id: image.id // Existing image ID
      });
    });
  }
  
  // Handle tags
  form.tags = []; // Reset tags first
  if (product.tags && Array.isArray(product.tags)) {
    form.tags = [...product.tags];
    tagsInput.value = product.tags.join(', ');
  } else {
    tagsInput.value = '';
  }
  
  showModal.value = true;
};

const deleteProduct = (product) => {
  confirmModal.title = 'Ürünü Sil';
  confirmModal.message = `"${product.name}" isimli ürünü silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`;
  confirmModal.confirmText = 'Sil';
  confirmModal.cancelText = 'İptal';
  confirmModal.type = 'danger';
  confirmModal.onConfirm = () => {
    router.delete(`/admin/urunler/${product.id}`, {
      onSuccess: () => {
        showConfirmModal.value = false;
        fetchProducts(products.value.current_page || 1);
        showToast('Ürün başarıyla silindi.', 'success');
      },
      onError: (errors) => {
        showConfirmModal.value = false;
        showToast('Ürün silinirken hata oluştu.', 'error');
      }
    });
  };
  confirmModal.onCancel = () => {
    showConfirmModal.value = false;
  };
  showConfirmModal.value = true;
};

const toggleStatus = (product) => {
  router.patch(`/admin/urunler/${product.id}/toggle-active`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      product.is_active = !product.is_active;
      showToast('Ürün durumu başarıyla güncellendi.', 'success');
    },
    onError: () => {
      showToast('Ürün durumu güncellenirken hata oluştu.', 'error');
    }
  });
};

const handleConfirmModalCancel = () => {
  showConfirmModal.value = false;
  if (confirmModal.onCancel) {
    confirmModal.onCancel();
  }
};

const closeModal = () => {
  showModal.value = false;
  resetForm();
  errors.value = {};
};

const resetForm = () => {
  Object.keys(form).forEach(key => {
    if (key === 'is_active') {
      form[key] = true;
    } else if (['is_featured', 'is_spot_product'].includes(key)) {
      form[key] = false;
    } else if (['price', 'stock', 'low_stock_threshold', 'volume', 'weight', 'sort_order', 'discount_01', 'discount_02'].includes(key)) {
      form[key] = 0;
    } else if (key === 'items_per_package') {
      form[key] = 1;
    } else if (key === 'tax_rate') {
      form[key] = 20;
    } else if (key === 'color') {
      form[key] = { name: '', code: '#000000' };
    } else if (['tags', 'images'].includes(key)) {
      form[key] = [];
    } else {
      form[key] = key === 'id' ? null : '';
    }
  });
  
  allImagesPreviews.value = [];
  tagsInput.value = '';
  
  // Clear file inputs
  if (imageInput.value) imageInput.value.value = '';
};

const submitForm = () => {
  if (submitting.value) return;
  
  submitting.value = true;
  errors.value = {};

  const formData = new FormData();
  
  // Add form fields
  Object.keys(form).forEach(key => {
    if (key === 'tags' && Array.isArray(form[key])) {
      // Tags'ı JSON string olarak gönder
      formData.append('tags', JSON.stringify(form[key]));
    } else if (key === 'is_active' || key === 'is_featured' || key === 'is_spot_product') {
      // Boolean alanları açıkça dönüştür
      formData.append(key, form[key] ? '1' : '0');
    } else if (key === 'color') {
      if (form.color && (form.color.name || form.color.code)) {
        formData.append('color', JSON.stringify(form.color));
      }
    } else if (key !== 'images') {
      formData.append(key, form[key] ?? '');
    }
  });

  // Safety: ensure stock & low_stock_threshold present
  if (!formData.has('stock') && form.stock !== undefined) {
    formData.append('stock', form.stock);
  }
  if (!formData.has('low_stock_threshold') && form.low_stock_threshold !== undefined) {
    formData.append('low_stock_threshold', form.low_stock_threshold);
  }

  // Add images with main image information
  allImagesPreviews.value.forEach((preview, index) => {
    if (preview.file instanceof File) {
      formData.append(`images[${index}]`, preview.file);
      formData.append(`image_is_main[${index}]`, preview.isMain ? '1' : '0');
    }
  });

  const url = isEditing.value 
    ? `/admin/urunler/${form.id}`
    : '/admin/urunler';

  const options = {
    preserveScroll: true,
    onSuccess: (page) => {
      submitting.value = false;
      showModal.value = false; // Force close modal
      resetForm();
      fetchProducts(products.value.current_page || 1); // Refresh the products list
      // Show success message
      if (page.props.flash?.success) {
        showToast(page.props.flash.success, 'success');
      } else {
        showToast(isEditing.value ? 'Ürün başarıyla güncellendi.' : 'Ürün başarıyla oluşturuldu.', 'success');
      }
    },
    onError: (errorBag) => {
      errors.value = errorBag;
      
      // Show error messages
      if (errorBag.message) {
        showToast(errorBag.message, 'error');
      } else if (Object.keys(errorBag).length > 0) {
        // Tüm hataları topla ve göster
        const errorMessages = [];
        Object.keys(errorBag).forEach(field => {
          if (Array.isArray(errorBag[field])) {
            errorMessages.push(...errorBag[field]);
          } else {
            errorMessages.push(errorBag[field]);
          }
        });
        
        if (errorMessages.length > 0) {
          // İlk 3 hatayı göster
          const displayMessages = errorMessages.slice(0, 3);
          const message = displayMessages.join(', ');
          showToast(message, 'error');
        } else {
          showToast('Form verilerinde hata bulundu. Lütfen kontrol edin.', 'error');
        }
      } else {
        showToast('Beklenmeyen bir hata oluştu. Lütfen tekrar deneyin.', 'error');
      }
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

// Category change handlers
const onCategoryChange = () => {
  form.subcategory_id = '';
  form.sub_subcategory_id = '';
};

const onSubcategoryChange = () => {
  form.sub_subcategory_id = '';
};

// Filter category change handlers
const onCategoryFilterChange = () => {
  filters.subcategory_id = '';
  filters.sub_subcategory_id = '';
  applyFilters();
};

const onSubcategoryFilterChange = () => {
  filters.sub_subcategory_id = '';
  applyFilters();
};

// Image handlers
const handleImageChange = (event) => {
  const files = Array.from(event.target.files);
  files.forEach((file, index) => {
    const reader = new FileReader();
    reader.onload = (e) => {
      allImagesPreviews.value.push({
        url: e.target.result,
        file: file,
        isMain: allImagesPreviews.value.length === 0 && index === 0 // İlk resim ana resim olsun
      });
    };
    reader.readAsDataURL(file);
  });
};

const setMainImage = (index) => {
  // Tüm resimleri main olmayan yap
  allImagesPreviews.value.forEach(preview => {
    preview.isMain = false;
  });
  // Seçilen resmi main yap
  allImagesPreviews.value[index].isMain = true;
};

const removeImage = (index) => {
  const removedImage = allImagesPreviews.value[index];
  allImagesPreviews.value.splice(index, 1);
  
  // Eğer ana resim silindiyse ve başka resim varsa, ilk resmi ana resim yap
  if (removedImage.isMain && allImagesPreviews.value.length > 0) {
    allImagesPreviews.value[0].isMain = true;
  }
};

// Tags handlers
const processTags = () => {
  if (tagsInput.value.trim()) {
    const tags = tagsInput.value.split(',').map(tag => tag.trim()).filter(tag => tag);
    // Ensure form.tags is an array
    if (!Array.isArray(form.tags)) {
      form.tags = [];
    }
    form.tags = [...new Set([...form.tags, ...tags])]; // Remove duplicates
    tagsInput.value = '';
  }
};

const removeTag = (index) => {
  if (Array.isArray(form.tags)) {
    form.tags.splice(index, 1);
  }
};

// Excel Operations handlers
const closeExcelModal = () => {
  showExcelModal.value = false;
  excelResults.value = null;
  selectedProductFile.value = null;
  selectedPriceFile.value = null;
  if (productFileInput.value) productFileInput.value.value = '';
  if (priceFileInput.value) priceFileInput.value.value = '';
};

const downloadProductTemplate = async () => {
  templateDownloading.value = true;
  try {
    // Create a form and submit it to download the file
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = '/admin/excel/product-template';
    form.style.display = 'none';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    showToast('Ürün şablonu indiriliyor...', 'success');
  } catch (error) {
    showToast('Şablon indirilemedi: ' + error.message, 'error');
  } finally {
    templateDownloading.value = false;
  }
};

const downloadPriceTemplate = async () => {
  priceTemplateDownloading.value = true;
  try {
    const params = new URLSearchParams();
    
    if (priceTemplateFilters.value) {
      // Apply current filters
      Object.entries(filters).forEach(([key, value]) => {
        if (value) params.append(key, value);
      });
    }
    
    // Create a form and submit it to download the file
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = '/admin/excel/price-template' + (params.toString() ? `?${params.toString()}` : '');
    form.style.display = 'none';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    showToast('Fiyat güncelleme şablonu indiriliyor...', 'success');
  } catch (error) {
    showToast('Şablon indirilemedi: ' + error.message, 'error');
  } finally {
    priceTemplateDownloading.value = false;
  }
};

const handleProductFileSelect = (event) => {
  selectedProductFile.value = event.target.files[0];
  excelResults.value = null;
};

const handlePriceFileSelect = (event) => {
  selectedPriceFile.value = event.target.files[0];
  excelResults.value = null;
};

const uploadProductFile = async () => {
  if (!selectedProductFile.value) return;
  
  productUploading.value = true;
  excelResults.value = null;
  
  const formData = new FormData();
  formData.append('file', selectedProductFile.value);
  
  try {
    const response = await fetch('/admin/excel/import-products', {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    });
    
    const result = await response.json();
    
    if (result.success) {
      excelResults.value = result.data;
      showToast(`${result.data.processed_rows} ürün başarıyla yüklendi.`, 'success');
      fetchProducts(1); // Refresh products list
    } else {
      showToast('Dosya yüklenirken hata oluştu: ' + result.message, 'error');
    }
  } catch (error) {
    showToast('Dosya yüklenirken hata oluştu: ' + error.message, 'error');
  } finally {
    productUploading.value = false;
  }
};

const uploadPriceFile = async () => {
  if (!selectedPriceFile.value) return;
  
  priceUploading.value = true;
  excelResults.value = null;
  
  const formData = new FormData();
  formData.append('file', selectedPriceFile.value);
  
  try {
    const response = await fetch('/admin/excel/update-prices', {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    });
    
    const result = await response.json();
    
    if (result.success) {
      excelResults.value = result.data;
      showToast(`${result.data.successful_updates} fiyat başarıyla güncellendi.`, 'success');
      fetchProducts(products.value.current_page || 1); // Refresh products list
    } else {
      showToast('Fiyat güncelleme dosyası yüklenirken hata oluştu: ' + result.message, 'error');
    }
  } catch (error) {
    showToast('Fiyat güncelleme dosyası yüklenirken hata oluştu: ' + error.message, 'error');
  } finally {
    priceUploading.value = false;
  }
};

// Utility functions
const showToast = (message, type = 'info') => {
  // Create a toast notification
  const toast = document.createElement('div');
  const maxWidth = message.length > 100 ? 'max-w-md' : 'max-w-sm';
  toast.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-md shadow-lg text-white ${maxWidth} transition-all duration-300 transform translate-x-full`;
  
  if (type === 'success') {
    toast.className += ' bg-green-500';
  } else if (type === 'error') {
    toast.className += ' bg-red-500';
  } else {
    toast.className += ' bg-blue-500';
  }
  
  // Escape HTML to prevent XSS
  const escapedMessage = message
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
  
  toast.innerHTML = `
    <div class="flex items-start justify-between">
      <span class="text-sm leading-relaxed pr-2">${escapedMessage}</span>
      <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200 flex-shrink-0">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </button>
    </div>
  `;
  
  document.body.appendChild(toast);
  
  // Animate in
  setTimeout(() => {
    toast.classList.remove('translate-x-full');
  }, 100);
  
  // Auto remove after longer time for error messages
  const autoRemoveTime = type === 'error' ? 8000 : 5000;
  setTimeout(() => {
    toast.classList.add('translate-x-full');
    setTimeout(() => {
      if (toast.parentElement) {
        toast.remove();
      }
    }, 300);
  }, autoRemoveTime);
};

const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price);
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('tr-TR');
};

const getStockClass = (stock, threshold) => {
  if (stock === 0) return 'text-red-600 font-medium';
  if (threshold && stock <= threshold) return 'text-yellow-600 font-medium';
  return 'text-gray-900';
};

// Lifecycle
onMounted(() => {
  // Fetch initial products
  fetchProducts(1);
  
  // Set up toaster if available
  nextTick(() => {
    const toasterElement = document.querySelector('[data-toaster]');
    if (toasterElement) {
      toaster.value = toasterElement;
    }
  });
});
</script>
