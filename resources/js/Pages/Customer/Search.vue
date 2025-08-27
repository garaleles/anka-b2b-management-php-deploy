<template>
  <CustomerLayout>
    <Head title="Arama" />

    <!-- Main Search Container -->
    <div class="w-full bg-gray-50 min-h-screen">
      <!-- Header Section -->
      <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
          <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Gelişmiş Arama</h1>
            <p class="text-gray-600 mb-6">Ürünler, kategoriler, markalar arasında arama yapın</p>
            
            <!-- Main Search Input -->
            <div class="max-w-2xl mx-auto relative">
              <div class="relative">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Ne arıyorsunuz? (ürün adı, kategori, marka...)"
                  class="w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-300 rounded-xl focus:border-emerald-500 focus:ring-0 shadow-lg"
                  @keyup.enter="performSearch"
                  @input="onSearchInput"
                  ref="searchInput"
                />
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center">
                  <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </div>
                <button
                  @click="performSearch"
                  class="absolute inset-y-0 right-0 px-6 bg-emerald-600 text-white rounded-r-xl hover:bg-emerald-700 transition-colors"
                >
                  Ara
                </button>
              </div>

              <!-- Search Suggestions -->
              <div
                v-if="showSuggestions && suggestions.length > 0"
                class="absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-lg shadow-xl mt-2 z-50 max-h-80 overflow-y-auto"
              >
                <div
                  v-for="suggestion in suggestions"
                  :key="suggestion.id + suggestion.type"
                  @click="selectSuggestion(suggestion)"
                  class="px-4 py-3 hover:bg-gray-50 cursor-pointer flex items-center border-b border-gray-100 last:border-b-0"
                >
                  <div class="flex-shrink-0 mr-3">
                    <span
                      :class="{
                        'bg-blue-100 text-blue-800': suggestion.type === 'product',
                        'bg-green-100 text-green-800': suggestion.type === 'category',
                        'bg-teal-100 text-teal-800': suggestion.type === 'subcategory',
                        'bg-indigo-100 text-indigo-800': suggestion.type === 'sub_subcategory',
                        'bg-purple-100 text-purple-800': suggestion.type === 'brand'
                      }"
                      class="px-2 py-1 rounded-full text-xs font-semibold"
                    >
                      {{ getSuggestionLabel(suggestion.type) }}
                    </span>
                  </div>
                  <span class="text-gray-800">{{ suggestion.text }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Filters -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Category Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="filters.categoryId"
                @change="performSearch"
                class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
              >
                <option value="">Tüm Kategoriler</option>
                <option v-for="category in allCategories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
            </div>

            <!-- Brand Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Marka</label>
              <select
                v-model="filters.brandId"
                @change="performSearch"
                class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
              >
                <option value="">Tüm Markalar</option>
                <option v-for="brand in allBrands" :key="brand.id" :value="brand.id">
                  {{ brand.name }}
                </option>
              </select>
            </div>

            <!-- Price Range -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Min Fiyat</label>
              <input
                v-model="filters.minPrice"
                type="number"
                placeholder="₺ 0"
                class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                @input="debouncedSearch"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Max Fiyat</label>
              <input
                v-model="filters.maxPrice"
                type="number"
                placeholder="₺ 10,000"
                class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                @input="debouncedSearch"
              />
            </div>
          </div>

          <!-- Sort Options -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="sortOption in sortOptions"
                :key="sortOption.value"
                @click="setSortBy(sortOption.value)"
                :class="{
                  'bg-emerald-600 text-white': filters.sortBy === sortOption.value,
                  'bg-gray-100 text-gray-700 hover:bg-gray-200': filters.sortBy !== sortOption.value
                }"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
              >
                {{ sortOption.label }}
              </button>
            </div>
          </div>

          <!-- Clear Filters -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <button
              @click="clearFilters"
              class="text-sm text-gray-600 hover:text-gray-800 underline"
            >
              Filtreleri Temizle
            </button>
          </div>
        </div>

        <!-- Popular & Trending Searches (Show when no search has been performed) -->
        <div v-if="!searchResults && !loading" class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <!-- Popular Searches -->
          <div v-if="popularSearches && popularSearches.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
              Popüler Aramalar (Son 30 Gün)
            </h3>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="search in popularSearches"
                :key="'popular-' + search.keyword"
                @click="performPopularSearch(search.keyword)"
                class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-100 hover:text-orange-700 transition-colors cursor-pointer"
              >
                {{ search.keyword }}
                <span class="ml-1 text-xs text-gray-500">({{ search.count }})</span>
              </button>
            </div>
          </div>

          <!-- Trending Searches -->
          <div v-if="trendingSearches && trendingSearches.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
              Trend Aramalar (Son 7 Gün)
            </h3>
            <div class="space-y-2">
              <button
                v-for="(search, index) in trendingSearches"
                :key="'trending-' + search.keyword"
                @click="performPopularSearch(search.keyword)"
                class="w-full flex items-center justify-between px-3 py-2 bg-gray-50 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors cursor-pointer text-left"
              >
                <div class="flex items-center">
                  <span class="w-6 h-6 flex items-center justify-center bg-red-100 text-red-600 text-xs font-bold rounded-full mr-3">
                    {{ index + 1 }}
                  </span>
                  <span>{{ search.keyword }}</span>
                </div>
                <span class="text-xs text-gray-500">{{ search.count }} arama</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Search Results -->
        <div v-if="loading" class="text-center py-8">
          <div class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-emerald-500 bg-white">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Aranıyor...
          </div>
        </div>

        <!-- Search Results Summary -->
        <div v-else-if="searchResults" class="mb-6">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-600">
                <span v-if="searchResults.total_products > 0">
                  <strong>{{ searchResults.total_products }}</strong> ürün,
                </span>
                <span v-if="searchResults.total_categories > 0">
                  <strong>{{ searchResults.total_categories }}</strong> kategori,
                </span>
                <span v-if="searchResults.total_brands > 0">
                  <strong>{{ searchResults.total_brands }}</strong> marka bulundu
                </span>
                <span v-if="searchQuery"> "<strong>{{ searchQuery }}</strong>" için</span>
              </div>
            </div>
          </div>
        </div>

        <!-- No Results -->
        <div
          v-if="searchResults && searchResults.total_products === 0 && searchResults.total_categories === 0 && searchResults.total_brands === 0 && !loading"
          class="text-center py-12"
        >
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Sonuç bulunamadı</h3>
            <p class="text-gray-600 mb-4">Arama kriterlerinizi değiştirmeyi deneyin</p>
            <button
              @click="clearFilters"
              class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition-colors"
            >
              Filtreleri Temizle
            </button>
          </div>
        </div>

        <!-- Search Results Content -->
        <div v-else-if="searchResults && !loading" class="grid grid-cols-1 lg:grid-cols-4 gap-6">
          <!-- Categories Results -->
          <div v-if="searchResults.categories && searchResults.categories.length > 0" class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Kategoriler ({{ searchResults.total_categories }})
              </h3>
              <div class="space-y-2">
                <button
                  v-for="category in searchResults.categories"
                  :key="category.id + '-' + category.type"
                  @click="selectCategory(category, category.type)"
                  class="w-full text-left px-3 py-2 text-sm text-gray-700 bg-gray-50 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors"
                >
                  <div class="flex items-center justify-between">
                    <span>{{ category.name }}</span>
                    <span 
                      :class="{
                        'bg-green-100 text-green-700': category.type === 'category',
                        'bg-blue-100 text-blue-700': category.type === 'subcategory',
                        'bg-purple-100 text-purple-700': category.type === 'sub_subcategory'
                      }"
                      class="px-2 py-1 rounded-full text-xs font-medium"
                    >
                      {{ category.type_label }}
                    </span>
                  </div>
                </button>
              </div>
            </div>
          </div>

          <!-- Brands Results -->
          <div v-if="searchResults.brands && searchResults.brands.length > 0" class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Markalar ({{ searchResults.total_brands }})
              </h3>
              <div class="space-y-2">
                <button
                  v-for="brand in searchResults.brands"
                  :key="brand.id"
                  @click="selectBrand(brand.id)"
                  class="w-full text-left px-3 py-2 text-sm text-gray-700 bg-gray-50 hover:bg-purple-50 hover:text-purple-700 rounded-md transition-colors"
                >
                  {{ brand.name }}
                </button>
              </div>
            </div>
          </div>

          <!-- Products Results -->
          <div :class="getProductsGridClass" class="space-y-6">
            <div v-if="searchResults.products && searchResults.products.length > 0">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Ürünler ({{ searchResults.total_products }})
              </h3>

              <!-- Products Grid -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <div
                  v-for="product in searchResults.products"
                  :key="product.id"
                  class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 group"
                >
                  <!-- Product Image -->
                  <div 
                    class="relative bg-gray-100 overflow-hidden cursor-pointer"
                    @click="goToProduct(product.id)"
                  >
                    <div class="aspect-w-1 aspect-h-1">
                      <img
                        v-if="product.images && product.images[0]"
                        :src="product.images[0].url"
                        :alt="product.name"
                        class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-300"
                      />
                      <div v-else class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                    </div>
                    
                    <!-- Quick View Overlay -->
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
                      <div class="transform translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <button class="bg-white text-gray-900 px-4 py-2 rounded-lg font-medium shadow-lg hover:bg-gray-50">
                          Hızlı Görünüm
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Product Info -->
                  <div class="p-5">
                    <div class="mb-3">
                      <h4 class="text-base font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">{{ product.name }}</h4>
                      
                      <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                        <span v-if="product.category" class="bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">
                          {{ product.category.name }}
                        </span>
                        <span v-if="product.brand" class="bg-purple-100 text-purple-700 px-2 py-1 rounded-full font-medium">
                          {{ product.brand.name }}
                        </span>
                      </div>
                    </div>

                    <div class="flex items-center justify-between">
                      <div class="text-xl font-bold text-emerald-600">
                        ₺{{ formatPrice(product.price) }}
                      </div>
                      <Link
                        :href="route('customer.urunler.show', product.id)"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors cursor-pointer shadow-sm hover:shadow-md"
                      >
                        Detay
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                      </Link>
                    </div>

                    <!-- Product Code -->
                    <div v-if="product.product_code" class="mt-3 pt-3 border-t border-gray-100">
                      <p class="text-xs text-gray-500">Kod: <span class="font-mono">{{ product.product_code }}</span></p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Load More Button -->
              <div v-if="searchResults.total_products > searchResults.products.length" class="text-center mt-8">
                <button
                  @click="loadMore"
                  :disabled="loadingMore"
                  class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors disabled:opacity-50"
                >
                  <svg v-if="loadingMore" class="animate-spin -ml-1 mr-3 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ loadingMore ? 'Yükleniyor...' : 'Daha Fazla Ürün Yükle' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toast Component -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, nextTick } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Toaster from '@/Components/Toaster.vue';
import axios from 'axios';

// Props
const props = defineProps({
  filters: { type: Object, default: () => ({}) },
  allCategories: { type: Array, default: () => [] },
  allBrands: { type: Array, default: () => [] },
  searchResults: { type: Object, default: null },
  popularSearches: { type: Array, default: () => [] },
  trendingSearches: { type: Array, default: () => [] },
});

// Page & router
const page = usePage();
const toaster = ref(null);

// Search state
const searchQuery = ref(props.filters.query || '');
const searchInput = ref(null);
const loading = ref(false);
const loadingMore = ref(false);
const searchResults = ref(props.searchResults);
const suggestions = ref([]);
const showSuggestions = ref(false);
const popularSearches = ref(props.popularSearches || []);
const trendingSearches = ref(props.trendingSearches || []);

// Filters
const filters = reactive({
  categoryId: props.filters.category_id || '',
  categoryType: props.filters.category_type || 'category',
  brandId: props.filters.brand_id || '',
  minPrice: props.filters.min_price || '',
  maxPrice: props.filters.max_price || '',
  sortBy: props.filters.sort_by || 'relevance',
  limit: 20,
});

// Sort options
const sortOptions = [
  { label: 'İlgililik', value: 'relevance' },
  { label: 'Fiyat (Düşük→Yüksek)', value: 'price' },
  { label: 'Fiyat (Yüksek→Düşük)', value: 'price_desc' },
  { label: 'İsim (A→Z)', value: 'name' },
  { label: 'İsim (Z→A)', value: 'name_desc' },
  { label: 'En Yeni', value: 'created_at' },
  { label: 'En Popüler', value: 'popularity' },
];

// Computed
const getProductsGridClass = computed(() => {
  const hasCategories = searchResults.value?.categories?.length > 0;
  const hasBrands = searchResults.value?.brands?.length > 0;
  
  if (hasCategories && hasBrands) {
    return 'lg:col-span-2';
  } else if (hasCategories || hasBrands) {
    return 'lg:col-span-3';
  } else {
    return 'lg:col-span-4';
  }
});

// Methods
const performSearch = async () => {
  if (!searchQuery.value.trim() && !filters.categoryId && !filters.brandId && !filters.minPrice && !filters.maxPrice) {
    return;
  }

  loading.value = true;
  showSuggestions.value = false;

  try {
    const searchParams = {
      q: searchQuery.value.trim(),
      categoryId: filters.categoryId,
      categoryType: filters.categoryType,
      brandId: filters.brandId,
      minPrice: filters.minPrice,
      maxPrice: filters.maxPrice,
      sortBy: filters.sortBy,
      limit: filters.limit,
    };

    // Remove empty params
    Object.keys(searchParams).forEach(key => {
      if (!searchParams[key]) delete searchParams[key];
    });

    router.get(route('customer.arama'), searchParams, {
      preserveState: true,
      preserveScroll: true,
      onSuccess: (page) => {
        if (page.props.searchResults) {
          searchResults.value = page.props.searchResults;
        }
      },
      onError: (errors) => {
        console.error('Search error:', errors);
        toaster.value?.error('Arama sırasında hata oluştu');
      }
    });
  } catch (error) {
    console.error('Search error:', error);
    toaster.value?.error('Arama sırasında hata oluştu');
  } finally {
    loading.value = false;
  }
};

const loadMore = async () => {
  if (loadingMore.value || !searchResults.value) return;

  loadingMore.value = true;
  const currentLimit = searchResults.value.products.length + 20;

  try {
    const searchParams = {
      q: searchQuery.value.trim(),
      categoryId: filters.categoryId,
      brandId: filters.brandId,
      minPrice: filters.minPrice,
      maxPrice: filters.maxPrice,
      sortBy: filters.sortBy,
      limit: currentLimit,
    };

    // Remove empty params
    Object.keys(searchParams).forEach(key => {
      if (!searchParams[key]) delete searchParams[key];
    });

    router.get(route('customer.arama'), searchParams, {
      preserveState: true,
      preserveScroll: true,
      onSuccess: (page) => {
        if (page.props.searchResults) {
          searchResults.value = page.props.searchResults;
        }
      },
      onError: (errors) => {
        console.error('Load more error:', errors);
        toaster.value?.error('Daha fazla ürün yüklenirken hata oluştu');
      }
    });
  } catch (error) {
    console.error('Load more error:', error);
    toaster.value?.error('Daha fazla ürün yüklenirken hata oluştu');
  } finally {
    loadingMore.value = false;
  }
};

const setSortBy = (sortBy) => {
  filters.sortBy = sortBy;
  performSearch();
};

const clearFilters = () => {
  searchQuery.value = '';
  filters.categoryId = '';
  filters.categoryType = 'category';
  filters.brandId = '';
  filters.minPrice = '';
  filters.maxPrice = '';
  filters.sortBy = 'relevance';
  searchResults.value = null;
  if (searchInput.value) {
    searchInput.value.focus();
  }
};

const selectCategory = (category, categoryType = 'category') => {
  // Ürünler sayfasına filtrelenmiş olarak yönlendir
  const filterParams = {};
  
  if (categoryType === 'category') {
    filterParams.category_id = category.ids ? category.ids[0] : category.id;
  } else if (categoryType === 'subcategory') {
    filterParams.subcategory_id = category.ids ? category.ids[0] : category.id;
  } else if (categoryType === 'sub_subcategory') {
    // Alt-alt kategoriler için gruplandırılmış veriler varsa isim bazlı arama yap
    if (category.ids && category.ids.length > 1) {
      // Birden fazla aynı isimli kategori varsa, isim bazlı arama yap
      filterParams.search = category.name;
    } else {
      // Tek kategori varsa normal ID filtrelemesi yap
      filterParams.sub_subcategory_id = category.ids ? category.ids[0] : category.id;
    }
  }
  
  console.log('Category selection:', { category, categoryType, filterParams });
  
  router.visit(route('customer.urunler'), {
    data: filterParams,
    preserveState: false,
  });
};

const selectBrand = (brandId) => {
  // Ürünler sayfasına marka filtresi ile yönlendir
  router.visit(route('customer.urunler'), {
    data: { brand_id: brandId },
    preserveState: false,
  });
};

const selectSuggestion = (suggestion) => {
  searchQuery.value = suggestion.text;
  showSuggestions.value = false;
  
  if (suggestion.type === 'category' || suggestion.type === 'subcategory' || suggestion.type === 'sub_subcategory') {
    filters.categoryId = suggestion.id;
    filters.categoryType = suggestion.type;
    filters.brandId = '';
  } else if (suggestion.type === 'brand') {
    filters.brandId = suggestion.id;
    filters.categoryId = '';
    filters.categoryType = 'category';
  }
  
  performSearch();
};

const getSuggestionLabel = (type) => {
  const labels = {
    'product': 'Ürün',
    'category': 'Kategori',
    'subcategory': 'Alt Kategori',
    'sub_subcategory': 'Alt-Alt Kategori',
    'brand': 'Marka'
  };
  return labels[type] || type;
};

const goToProduct = (productId) => {
  router.visit(route('customer.urunler.show', productId));
};

const performPopularSearch = (keyword) => {
  searchQuery.value = keyword;
  showSuggestions.value = false;
  performSearch();
};

const onSearchInput = () => {
  debouncedSuggestions();
};

const getSuggestions = async () => {
  if (!searchQuery.value || searchQuery.value.length < 2) {
    suggestions.value = [];
    showSuggestions.value = false;
    return;
  }

  try {
    // Backend'den gerçek suggestions al
    const response = await axios.get(route('search.suggestions'), {
      params: { q: searchQuery.value, limit: 8 }
    });

    if (response.data.success) {
      suggestions.value = response.data.data;
      showSuggestions.value = response.data.data.length > 0;
    } else {
      // Fallback: kategoriler ve markalardan filtreleme
      const categoryMatches = props.allCategories
        .filter(category => category.name.toLowerCase().includes(searchQuery.value.toLowerCase()))
        .slice(0, 4)
        .map(category => ({
          id: category.id,
          text: category.name,
          type: 'category',
        }));

      const brandMatches = props.allBrands
        .filter(brand => brand.name.toLowerCase().includes(searchQuery.value.toLowerCase()))
        .slice(0, 4)
        .map(brand => ({
          id: brand.id,
          text: brand.name,
          type: 'brand',
        }));

      suggestions.value = [...categoryMatches, ...brandMatches].slice(0, 8);
      showSuggestions.value = suggestions.value.length > 0;
    }
  } catch (error) {
    console.error('Suggestions error:', error);
    // Fallback suggestions
    suggestions.value = [];
    showSuggestions.value = false;
  }
};

const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', { 
    minimumFractionDigits: 2, 
    maximumFractionDigits: 2 
  }).format(price);
};

// Debounced functions
let searchTimeout = null;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(performSearch, 500);
};

let suggestionsTimeout = null;
const debouncedSuggestions = () => {
  clearTimeout(suggestionsTimeout);
  suggestionsTimeout = setTimeout(getSuggestions, 300);
};

// Lifecycle
onMounted(async () => {
  await nextTick();
  
  // Focus search input
  if (searchInput.value) {
    searchInput.value.focus();
  }

  // Handle click outside for suggestions
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.relative')) {
      showSuggestions.value = false;
    }
  });
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
