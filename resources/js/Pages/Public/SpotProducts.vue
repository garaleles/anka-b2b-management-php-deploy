<template>
  <PublicLayout>
    <Head title="Spot Ürünler - Günün Fırsatları" />
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6 sm:py-8 lg:py-12">
          <!-- Mobile Layout -->
          <div class="block md:hidden">
            <!-- Title Section -->
            <div class="text-center mb-6">
              <div class="flex justify-center mb-3">
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                  <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                </div>
              </div>
              <h1 class="text-2xl font-bold mb-2">Spot Ürünler</h1>
              <p class="text-sm text-orange-100">
                Günün en avantajlı fiyatlı ürünlerini keşfedin!
              </p>
            </div>
            
            <!-- Logo and Button Row -->
            <div class="flex items-center justify-between">
              <div class="flex-shrink-0">
                <div v-if="$page.props.companyInfo?.logo_url" class="w-16 h-16">
                  <img 
                    :src="$page.props.companyInfo.logo_url" 
                    :alt="$page.props.companyInfo.company_name || 'Logo'"
                    class="w-full h-full object-contain"
                  >
                </div>
                <div v-else class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                  <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
              </div>
              
              <a
                href="/bizimle-calisin"
                class="group inline-flex items-center px-3 py-2 bg-white text-orange-600 font-semibold rounded-lg shadow-lg transition-all duration-300 ease-in-out transform hover:scale-105 hover:bg-gradient-to-r hover:from-orange-600 hover:to-red-600 hover:text-white hover:shadow-xl active:scale-95"
              >
                <svg class="w-4 h-4 mr-1 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 6V9a2 2 0 00-2-2H10a2 2 0 00-2 2v3.1M15 13l-3-3-3 3" />
                </svg>
                <span class="text-sm">Bizimle Çalışın</span>
              </a>
            </div>
          </div>

          <!-- Desktop Layout -->
          <div class="hidden md:flex items-center justify-between">
            <!-- Logo -->
            <div class="flex-shrink-0">
              <div v-if="$page.props.companyInfo?.logo_url" class="w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48">
                <img 
                  :src="$page.props.companyInfo.logo_url" 
                  :alt="$page.props.companyInfo.company_name || 'Logo'"
                  class="w-full h-full object-contain"
                >
              </div>
              <div v-else class="w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                <svg class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
            </div>
            
            <!-- Title and Description -->
            <div class="text-center flex-1 mx-8">
              <div class="flex justify-center mb-4">
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                  <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                </div>
              </div>
              <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4">Spot Ürünler</h1>
              <p class="text-lg sm:text-xl text-orange-100 max-w-2xl mx-auto">
                Günün en avantajlı fiyatlı ürünlerini keşfedin. Fırsat bu fırsat!
              </p>
            </div>
            
            <!-- Work With Us Button -->
            <div class="flex-shrink-0 w-32 sm:w-40 lg:w-48 flex justify-end">
              <a
                href="/bizimle-calisin"
                class="group inline-flex items-center px-4 py-2 sm:px-6 sm:py-3 bg-white text-orange-600 font-semibold rounded-lg shadow-lg transition-all duration-300 ease-in-out transform hover:scale-110 hover:bg-gradient-to-r hover:from-orange-600 hover:to-red-600 hover:text-white hover:shadow-2xl active:scale-95"
              >
                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 transition-transform duration-300 group-hover:rotate-12 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 6V9a2 2 0 00-2 2v3.1M15 13l-3-3-3 3" />
                </svg>
                <span class="hidden sm:inline transition-all duration-300 group-hover:tracking-wide">Bizimle Çalışın</span>
                <span class="sm:hidden transition-all duration-300 group-hover:tracking-wide">Başvur</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats & Filters Toggle -->
      <div class="mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 sm:p-4">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
            <div class="flex items-center space-x-4">
              <div class="text-sm text-gray-600">
                <span v-if="pagination.total > 0">
                  <strong class="text-orange-600">{{ pagination.total }}</strong> 
                  <span class="hidden sm:inline">spot ürün bulundu</span>
                  <span class="sm:hidden">ürün</span>
                </span>
                <span v-else class="text-gray-500">
                  <span class="hidden sm:inline">Spot ürün bulunamadı</span>
                  <span class="sm:hidden">Ürün yok</span>
                </span>
              </div>
            </div>
            <button
              type="button"
              class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 shadow-sm transition-colors duration-200 min-h-[40px] touch-manipulation"
              @click="showFilters = !showFilters"
              :aria-expanded="showFilters ? 'true' : 'false'"
              aria-controls="filters-panel"
              title="Filtreleri göster/gizle"
            >
              <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12M10 20h4" />
              </svg>
              <span class="hidden sm:inline">Filtrele</span>
              <span class="sm:hidden">Filtre</span>
              <svg class="w-4 h-4 ml-2 text-gray-500 transition-transform duration-200" :class="showFilters ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Filters Panel -->
      <transition name="slide-filters">
        <div
          id="filters-panel"
          v-show="showFilters"
          class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 origin-top"
        >
          <div class="p-4 sm:p-6">
            <!-- Mobile Filter Grid -->
            <div class="block sm:hidden space-y-4">
              <!-- Search -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
                <input
                  v-model="filters.search"
                  type="text"
                  placeholder="Ürün adı ara..."
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                  @input="debouncedSearch"
                />
              </div>

              <!-- Category -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select
                  v-model="filters.category_id"
                  @change="onCategoryChange"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                >
                  <option value="">Tüm Kategoriler</option>
                  <option v-for="category in allCategories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
              </div>

              <!-- Subcategory -->
              <div v-if="filters.category_id">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alt Kategori</label>
                <select
                  v-model="filters.subcategory_id"
                  @change="onSubcategoryChange"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                >
                  <option value="">Tüm Alt Kategoriler</option>
                  <option v-for="subcategory in filteredSubcategories" :key="subcategory.id" :value="subcategory.id">
                    {{ subcategory.name }}
                  </option>
                </select>
              </div>

              <!-- Sub-Subcategory -->
              <div v-if="filters.subcategory_id">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alt Alt Kategori</label>
                <select
                  v-model="filters.sub_subcategory_id"
                  @change="loadProducts"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                >
                  <option value="">Tüm Alt Alt Kategoriler</option>
                  <option v-for="subSubcategory in filteredSubSubcategories" :key="subSubcategory.id" :value="subSubcategory.id">
                    {{ subSubcategory.name }}
                  </option>
                </select>
              </div>

              <!-- Brand -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Marka</label>
                <select
                  v-model="filters.brand_id"
                  @change="loadProducts"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                >
                  <option value="">Tüm Markalar</option>
                  <option v-for="brand in allBrands" :key="brand.id" :value="brand.id">
                    {{ brand.name }}
                  </option>
                </select>
              </div>

              <!-- Sort -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
                <select
                  v-model="filters.sortBy"
                  @change="loadProducts"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-base min-h-[44px] touch-manipulation"
                >
                  <option value="created_at">Yeni Eklenenler</option>
                  <option value="spot_price_asc">Fiyat (Düşük-Yüksek)</option>
                  <option value="spot_price_desc">Fiyat (Yüksek-Düşük)</option>
                  <option value="name_asc">İsim (A-Z)</option>
                  <option value="name_desc">İsim (Z-A)</option>
                </select>
              </div>
            </div>

            <!-- Desktop Filter Grid -->
            <div class="hidden sm:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
              <!-- Search -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
                <input
                  v-model="filters.search"
                  type="text"
                  placeholder="Ürün adı, kod veya açıklama..."
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                  @input="debouncedSearch"
                />
              </div>

              <!-- Category -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select
                  v-model="filters.category_id"
                  @change="onCategoryChange"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                >
                  <option value="">Tüm Kategoriler</option>
                  <option v-for="category in allCategories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
              </div>

              <!-- Subcategory -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alt Kategori</label>
                <select
                  v-model="filters.subcategory_id"
                  @change="onSubcategoryChange"
                  :disabled="!filters.category_id"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 disabled:bg-gray-100"
                >
                  <option value="">Tüm Alt Kategoriler</option>
                  <option v-for="subcategory in filteredSubcategories" :key="subcategory.id" :value="subcategory.id">
                    {{ subcategory.name }}
                  </option>
                </select>
              </div>

              <!-- Sub-Subcategory -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alt Alt Kategori</label>
                <select
                  v-model="filters.sub_subcategory_id"
                  @change="loadProducts"
                  :disabled="!filters.subcategory_id"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 disabled:bg-gray-100"
                >
                  <option value="">Tüm Alt Alt Kategoriler</option>
                  <option v-for="subSubcategory in filteredSubSubcategories" :key="subSubcategory.id" :value="subSubcategory.id">
                    {{ subSubcategory.name }}
                  </option>
                </select>
              </div>

              <!-- Brand -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Marka</label>
                <select
                  v-model="filters.brand_id"
                  @change="loadProducts"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                >
                  <option value="">Tüm Markalar</option>
                  <option v-for="brand in allBrands" :key="brand.id" :value="brand.id">
                    {{ brand.name }}
                  </option>
                </select>
              </div>

              <!-- Sort -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
                <select
                  v-model="filters.sortBy"
                  @change="loadProducts"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                >
                  <option value="created_at">Yeni Eklenenler</option>
                  <option value="spot_price_asc">Fiyat (Düşükten Yükseğe)</option>
                  <option value="spot_price_desc">Fiyat (Yüksekten Düşüğe)</option>
                  <option value="name_asc">Ürün Adı (A-Z)</option>
                  <option value="name_desc">Ürün Adı (Z-A)</option>
                </select>
              </div>
            </div>

            <!-- Clear Filters -->
            <div class="mt-6 flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0">
              <button
                @click="clearFilters"
                type="button"
                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200 min-h-[44px] touch-manipulation"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span class="hidden sm:inline">Filtreleri Temizle</span>
                <span class="sm:hidden">Temizle</span>
              </button>
            </div>
          </div>
        </div>
      </transition>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-500"></div>
      </div>

      <!-- Products Grid -->
      <div v-else-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
        <div 
          v-for="product in products" 
          :key="product.id"
          class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden touch-manipulation"
        >
          <!-- Spot Badge -->
          <div class="absolute top-3 left-3 z-10">
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-orange-500 to-red-500 text-white shadow-lg">
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
              SPOT
            </span>
          </div>

          <!-- Product Image -->
          <div class="relative w-full bg-gray-100 cursor-pointer" @click="showProductDetail(product)">
            <img 
              v-if="product.main_image" 
              :src="product.main_image" 
              :alt="product.name"
              class="w-full h-48 sm:h-52 object-contain object-center group-hover:opacity-75 transition-opacity p-2"
            />
            <div v-else class="w-full h-48 sm:h-52 bg-gray-200 flex items-center justify-center">
              <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>

          <!-- Product Info -->
          <div class="p-4">
            <!-- Brand -->
            <div v-if="product.brand" class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-2">
              {{ product.brand.name }}
            </div>

            <!-- Product Name -->
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 line-clamp-2 cursor-pointer hover:text-orange-600 transition-colors leading-tight" @click="showProductDetail(product)">
              {{ product.name }}
            </h3>

            <!-- Categories -->
            <div class="hidden sm:block mb-4 space-y-1">
              <div v-if="product.category" class="text-xs text-gray-600">
                <span class="font-medium">Kategori:</span> {{ product.category.name }}
              </div>
              <div v-if="product.subcategory" class="text-xs text-gray-600">
                <span class="font-medium">Alt Kategori:</span> {{ product.subcategory.name }}
              </div>
              <div v-if="product.sub_subcategory" class="text-xs text-gray-600">
                <span class="font-medium">Alt Alt Kategori:</span> {{ product.sub_subcategory.name }}
              </div>
            </div>

            <!-- Mobile Category (Single line) -->
            <div class="block sm:hidden mb-3">
              <div v-if="product.category" class="text-xs text-gray-600 truncate">
                <span class="font-medium">Kategori:</span> {{ product.category.name }}
              </div>
            </div>

            <!-- Spot Price -->
            <div class="mb-4">
              <div class="flex items-center flex-wrap gap-2 mb-2">
                <!-- Spot Price -->
                <span class="text-xl sm:text-2xl font-bold text-orange-600">
                  {{ formatPrice(product.price) }}
                </span>
                <span v-if="product.unit" class="text-sm text-gray-500">
                  / {{ product.unit.abbreviation }}
                </span>
              </div>
              <!-- Special Price Badge -->
              <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-800">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Özel Fiyat
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
              <button
                @click="showProductDetail(product)"
                class="flex-1 bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg text-sm font-medium transition-colors min-h-[48px] touch-manipulation flex items-center justify-center"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span class="hidden sm:inline">Detayları Gör</span>
                <span class="sm:hidden">Detay</span>
              </button>
              <button
                v-if="product.stock > 0"
                @click="addToCart(product)"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition-colors min-h-[48px] min-w-[48px] touch-manipulation flex items-center justify-center"
                title="Sepete Ekle"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0L4 5H2m5 8v6a2 2 0 002 2h6a2 2 0 002-2v-6" />
                </svg>
              </button>
              <button
                v-else
                disabled
                class="bg-gray-400 text-white px-4 py-3 rounded-lg cursor-not-allowed min-h-[48px] min-w-[48px] touch-manipulation flex items-center justify-center"
                title="Stokta Yok"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="!loading" class="text-center py-12 sm:py-16">
        <div class="max-w-md mx-auto px-4">
          <div class="bg-orange-100 rounded-full w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mx-auto mb-4 sm:mb-6">
            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">
            <span class="hidden sm:inline">Şu anda spot ürün bulunmuyor</span>
            <span class="sm:hidden">Spot ürün yok</span>
          </h3>
          <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">
            <span class="hidden sm:inline">Henüz spot fiyatlı ürün eklenmemiş. Güncel fırsatlar için daha sonra tekrar kontrol edin.</span>
            <span class="sm:hidden">Güncel fırsatlar için daha sonra kontrol edin.</span>
          </p>
          <Link 
            href="/customer/urunler"
            class="inline-flex items-center px-4 py-2 sm:px-6 sm:py-3 border border-transparent text-sm sm:text-base font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 transition-colors min-h-[44px] touch-manipulation"
          >
            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span class="hidden sm:inline">Tüm Ürünleri İncele</span>
            <span class="sm:hidden">Tüm Ürünler</span>
          </Link>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="products.length > 0" class="mt-8">
        <Pagination
          :current-page="pagination.page"
          :total-pages="pagination.pages"
          :total-items="pagination.total"
          :per-page="pagination.limit"
          :total="pagination.total"
          @page-change="onPageChange"
        />
      </div>
    </div>

    <!-- Product Detail Modal -->
    <ProductDetailModal
      :show="showDetailModal"
      :product="selectedProduct"
      :company-info="$page.props.companyInfo"
      @close="showDetailModal = false"
      @add-to-cart="addToCart"
      @toggle-favorite="handleFavoriteToggle"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </PublicLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import ProductDetailModal from '@/Components/Customer/ProductDetailModal.vue';
import Toaster from '@/Components/Toaster.vue';

// Props
const props = defineProps({
  products: {
    type: Array,
    default: () => []
  },
  pagination: {
    type: Object,
    default: () => ({
      page: 1,
      pages: 1,
      total: 0,
      limit: 20
    })
  },
  allCategories: {
    type: Array,
    default: () => []
  },
  allSubcategories: {
    type: Array,
    default: () => []
  },
  allSubSubcategories: {
    type: Array,
    default: () => []
  },
  allBrands: {
    type: Array,
    default: () => []
  },
  appliedFilters: {
    type: Object,
    default: () => ({})
  }
});

// Reactive data
const toaster = ref(null);
const loading = ref(false);
const showFilters = ref(false);
const showDetailModal = ref(false);
const selectedProduct = ref(null);

// Filters
const filters = reactive({
  search: props.appliedFilters.search || '',
  category_id: props.appliedFilters.category_id || '',
  subcategory_id: props.appliedFilters.subcategory_id || '',
  sub_subcategory_id: props.appliedFilters.sub_subcategory_id || '',
  brand_id: props.appliedFilters.brand_id || '',
  sortBy: props.appliedFilters.sortBy || 'created_at',
  limit: props.appliedFilters.limit || 20
});

// Computed
const filteredSubcategories = computed(() => {
  if (!filters.category_id) return [];
  return props.allSubcategories.filter(sub => sub.category_id == filters.category_id);
});

const filteredSubSubcategories = computed(() => {
  if (!filters.subcategory_id) return [];
  return props.allSubSubcategories.filter(subSub => subSub.subcategory_id == filters.subcategory_id);
});

const products = computed(() => props.products || []);

// Methods
const loadProducts = () => {
  loading.value = true;
  
  const params = { ...filters };
  Object.keys(params).forEach(key => {
    if (!params[key]) delete params[key];
  });

  router.get('/spot-urunler', params, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => {
      loading.value = false;
    }
  });
};

const debouncedSearch = debounce(() => {
  loadProducts();
}, 500);

const clearFilters = () => {
  Object.assign(filters, {
    search: '',
    category_id: '',
    subcategory_id: '',
    sub_subcategory_id: '',
    brand_id: '',
    sortBy: 'created_at',
    limit: 20
  });
  loadProducts();
};

const onCategoryChange = () => {
  filters.subcategory_id = '';
  filters.sub_subcategory_id = '';
  loadProducts();
};

const onSubcategoryChange = () => {
  filters.sub_subcategory_id = '';
  loadProducts();
};

const onPageChange = (page) => {
  const params = { ...filters, page };
  Object.keys(params).forEach(key => {
    if (!params[key]) delete params[key];
  });

  router.get('/spot-urunler', params, {
    preserveState: true
  });
};

const showProductDetail = (product) => {
  selectedProduct.value = product;
  showDetailModal.value = true;
};

const addToCart = async (product) => {
  if (product.stock <= 0) {
    toaster.value?.error('Bu ürün stokta bulunmamaktadır');
    return;
  }

  try {
    const response = await fetch('/cart', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify({
        product_id: product.id,
        quantity: 1,
        use_spot_price: true // Spot fiyatı kullan
      })
    });

    const data = await response.json();

    if (response.status === 401 || response.status === 403) {
      toaster.value?.error('Sadece sistemde kayıtlı müşterilerimiz bu işlemleri yapabilir.');
      return;
    }

    if (response.ok && data.success) {
      toaster.value?.success(`${product.name} sepete eklendi (Spot Fiyat)`);
      // Notify navbar badge
      window.dispatchEvent(new CustomEvent('cart:changed', { detail: { delta: 1 } }));
    } else {
      throw new Error(data?.message || 'İşlem başarısız');
    }
  } catch (error) {
    console.error('Error adding to cart:', error);
    
    // Check if it's an authentication/authorization error
    if (error.message.includes('unauthenticated') || error.message.includes('Unauthenticated') || 
        error.message.includes('müşteri yetkisi') || error.message.includes('Bu işlem için')) {
      toaster.value?.error('Sadece sistemde kayıtlı müşterilerimiz bu işlemleri yapabilir.');
    } else {
      toaster.value?.error(error.message || 'Sepete eklenirken hata oluştu');
    }
  }
};

const handleFavoriteToggle = () => {
  // Anonim kullanıcı için özel mesaj
  toaster.value?.error('Sadece sistemde kayıtlı müşterilerimiz bu işlemleri yapabilir.');
};

const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0);
};

// Mounted
onMounted(() => {
  // Auto open filters if no products initially
  if (products.value.length === 0) {
    showFilters.value = true;
  }
});
</script>

<style scoped>
/* Filter panel transitions */
.slide-filters-enter-active,
.slide-filters-leave-active {
  transition: all 0.3s ease-out;
}

.slide-filters-enter-from {
  opacity: 0;
  transform: scaleY(0.95) translateY(-10px);
}

.slide-filters-leave-to {
  opacity: 0;
  transform: scaleY(0.95) translateY(-10px);
}

/* Touch-friendly interactions */
@media (hover: hover) {
  .hover\:shadow-xl:hover {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  }
  
  .hover\:-translate-y-1:hover {
    transform: translateY(-0.25rem);
  }
}

/* Ensure proper touch targets on mobile */
@media (max-width: 640px) {
  .touch-manipulation {
    touch-action: manipulation;
  }
  
  /* Prevent zoom on inputs on iOS */
  input, select, textarea {
    font-size: 16px;
  }
}

/* Line clamp utility for text truncation */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.4;
  max-height: 2.8em;
}

/* Touch-friendly interactions */
@media (hover: hover) {
  .hover\:shadow-xl:hover {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  }
  
  .hover\:-translate-y-1:hover {
    transform: translateY(-0.25rem);
  }
}

/* Ensure proper touch targets on mobile */
@media (max-width: 640px) {
  .touch-manipulation {
    touch-action: manipulation;
  }
  
  /* Prevent zoom on inputs on iOS */
  input, select, textarea {
    font-size: 16px;
  }
}

/* Custom scrollbar for webkit browsers */
@media (min-width: 768px) {
  ::-webkit-scrollbar {
    width: 8px;
  }
  
  ::-webkit-scrollbar-track {
    background: #f1f5f9;
  }
  
  ::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
  }
  
  ::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }
}

/* Loading animation enhancement */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Focus styles for accessibility */
button:focus,
input:focus,
select:focus,
a:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* High contrast mode support */
@media (prefers-contrast: high) {
  .bg-gradient-to-r {
    background: #ea580c !important;
  }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
</style>
