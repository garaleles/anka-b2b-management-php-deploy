<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Ürünler</h1>
              <p class="mt-1 text-sm text-gray-600">Sizin için özenle seçilmiş ürünleri keşfedin</p>
            </div>
            <div class="flex items-center space-x-4">
              <div class="text-sm text-gray-500">
                Toplam {{ pagination.total }} ürün
              </div>
              <button
                type="button"
                class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 shadow-sm"
                @click="showFilters = !showFilters"
                :aria-expanded="showFilters ? 'true' : 'false'"
                aria-controls="filters-panel"
                title="Filtreleri göster/gizle"
              >
                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12M10 20h4" />
                </svg>
                Filtrele
                <svg class="w-4 h-4 ml-2 text-gray-500 transition-transform" :class="showFilters ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <transition name="slide-filters">
        <div
          id="filters-panel"
          v-show="showFilters"
          class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 origin-top"
        >
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
              <!-- Search -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Arama</label>
                <input
                  v-model="filters.search"
                  type="text"
                  placeholder="Ürün adı, kod veya açıklama..."
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  @input="debouncedSearch"
                />
              </div>

              <!-- Category -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="filters.category_id"
                @change="onCategoryChange"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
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
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100"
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
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100"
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
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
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
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="created_at">Yeni Eklenenler</option>
                <option value="name_asc">Ürün Adı (A-Z)</option>
                <option value="name_desc">Ürün Adı (Z-A)</option>
                <option value="price_asc">Fiyat (Düşük-Yüksek)</option>
                <option value="price_desc">Fiyat (Yüksek-Düşük)</option>
                <option value="stock_desc">Stok (Çok-Az)</option>
                <option value="stock_asc">Stok (Az-Çok)</option>
              </select>
            </div>
          </div>

          <!-- Second Row Filters -->
          <div class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <!-- Color Filter -->
            <div id="color-dropdown" class="relative z-40">
              <label class="block text-sm font-medium text-gray-700 mb-2">Renk</label>
              <div class="relative">
                <button
                  @click="toggleColorDropdown"
                  type="button"
                  class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-left shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                  <div class="flex items-center justify-between">
                    <div class="flex items-center">
                      <div 
                        v-if="filters.color && getSelectedColorCode()"
                        class="w-4 h-4 rounded-full border border-gray-300 mr-2"
                        :style="{ backgroundColor: getSelectedColorCode() }"
                      ></div>
                      <span class="text-gray-900">
                        {{ filters.color || 'Tüm Renkler' }}
                      </span>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                  </div>
                </button>

                <!-- Dropdown Menu -->
                <div
                  v-if="showColorDropdown"
                  class="absolute z-50 mt-1 w-full rounded-md bg-white shadow-lg border border-gray-200 max-h-60 overflow-auto"
                >
                  <!-- All Colors Option -->
                  <div
                    @click="selectColor('')"
                    class="cursor-pointer px-3 py-2 hover:bg-gray-50 flex items-center"
                    :class="filters.color === '' ? 'bg-blue-50 text-blue-700' : 'text-gray-900'"
                  >
                    <span>Tüm Renkler</span>
                  </div>
                  
                  <!-- Color Options -->
                  <div
                    v-for="color in allColors"
                    :key="color.name"
                    @click="selectColor(color.name)"
                    class="cursor-pointer px-3 py-2 hover:bg-gray-50 flex items-center justify-between"
                    :class="filters.color === color.name ? 'bg-blue-50 text-blue-700' : 'text-gray-900'"
                  >
                    <span>{{ color.name }}</span>
                    <div 
                      class="w-5 h-5 rounded-full border border-gray-300 ml-2"
                      :style="{ backgroundColor: color.code }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Min Price -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Min Fiyat</label>
              <input
                v-model="filters.price_min"
                type="number"
                min="0"
                step="0.01"
                placeholder="0.00"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>

            <!-- Max Price -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Max Fiyat</label>
              <input
                v-model="filters.price_max"
                type="number"
                min="0"
                step="0.01"
                placeholder="999999.99"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                @input="debouncedSearch"
              />
            </div>

            <!-- Unit Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Birim</label>
              <select
                v-model="filters.unit_id"
                @change="loadProducts"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tüm Birimler</option>
                <option v-for="unit in allUnits" :key="unit.id" :value="unit.id">
                  {{ unit.name }} ({{ unit.abbreviation }})
                </option>
              </select>
            </div>

            <!-- Spot Product Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Tipi</label>
              <select
                v-model="filters.is_spot_product"
                @change="loadProducts"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="">Tüm Ürünler</option>
                <option value="1">Sadece Spot Ürünler</option>
                <option value="0">Normal Ürünler</option>
              </select>
            </div>

            <!-- Items per page -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına</label>
              <select
                v-model="filters.limit"
                @change="loadProducts"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              >
                <option value="12">12</option>
                <option value="24">24</option>
                <option value="48">48</option>
                <option value="96">96</option>
              </select>
            </div>

            <!-- Clear Filters -->
            <div class="flex items-end">
              <button
                @click="clearFilters"
                type="button"
                class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                Filtreleri Temizle
              </button>
            </div>
          </div>
        </div>
      </div>
      </transition>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <LoadingSpinner />
      </div>

      <!-- Products Grid -->
      <div v-else-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        <div
          v-for="product in products"
          :key="product.id"
          class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200"
        >
          <!-- Product Image -->
          <div class="relative aspect-square w-full bg-gray-100 rounded-t-lg overflow-hidden cursor-pointer" @click="goToProduct(product)">
            <!-- Spot Product Badge -->
            <div v-if="product.is_spot_product" class="absolute top-2 left-1/2 transform -translate-x-1/2 z-20">
              <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wide">
                SPOT FIRSAT
              </div>
            </div>
            
            <!-- Favorite Button -->
            <button
              class="absolute top-2 right-2 z-10 p-2 rounded-full bg-white/90 hover:bg-white shadow"
              @click.stop="toggleFavorite(product)"
              :aria-label="isFavorite(product.id) ? 'Favorilerden çıkar' : 'Favorilere ekle'"
            >
              <svg class="w-5 h-5" :class="isFavorite(product.id) ? 'text-red-500' : 'text-gray-400'" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <!-- Preview (Eye) Button -->
            <button
              class="absolute top-2 left-2 z-10 p-2 rounded-full bg-white/90 hover:bg-white shadow"
              @click.stop="viewProductDetail(product)"
              aria-label="Önizleme"
              title="Önizleme"
            >
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
            <img
              v-if="product.main_image"
              :src="product.main_image"
              :alt="product.name"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-200"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
              <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          </div>

          <!-- Product Info -->
          <div class="p-4">
            <!-- Brand & Category -->
            <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
              <span v-if="product.brand">{{ product.brand.name }}</span>
              <span v-if="product.category">{{ product.category.name }}</span>
            </div>

            <!-- Product Name -->
            <h3 class="font-medium text-blue-600 text-base mb-2 line-clamp-2 cursor-pointer" @click="goToProduct(product)">
              {{ product.name }}
            </h3>

            <!-- Product Code & Color -->
            <div class="text-xs text-gray-500 mb-2">
              <p>Kod: {{ product.product_code }}</p>
              <div v-if="product.color && product.color.name" class="flex items-center mt-1">
                <span>Renk: {{ product.color.name }}</span>
                <div 
                  v-if="product.color.code"
                  class="w-3 h-3 rounded-full ml-2 border border-gray-300"
                  :style="{ backgroundColor: product.color.code }"
                ></div>
              </div>
            </div>

            <!-- Modern Fiyat Kutusu ve İskontolar -->
            <div class="mb-3">
              <div v-if="product.is_spot_product" class="bg-gradient-to-r from-orange-50 to-red-50 rounded-lg p-2 border border-orange-200">
                <!-- Spot Ürün Fiyat Kutusu -->
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between text-xs text-gray-500">
                    <span>Liste Fiyatı:</span>
                    <span class="font-semibold text-gray-900">{{ formatPrice(product.price_breakdown.list_price) }}</span>
                  </div>
                  <div class="flex justify-between text-xs text-gray-400">
                    <span>İsk-1 (%0)</span>
                    <span>-{{ formatPrice(0) }}</span>
                  </div>
                  <div class="flex justify-between text-xs text-gray-400">
                    <span>İsk-2 (%0)</span>
                    <span>-{{ formatPrice(0) }}</span>
                  </div>
                  <div class="flex justify-between text-xs text-gray-400">
                    <span>Müşt-İsk. (%0)</span>
                    <span>-{{ formatPrice(0) }}</span>
                  </div>
                  <div class="border-t border-orange-200 my-1"></div>
                  <div class="flex justify-between text-sm font-bold text-orange-700">
                    <span>Net Fiyat:</span>
                    <span>{{ formatPrice(product.price_breakdown.list_price) }}</span>
                  </div>
                  <div class="text-center mt-1">
                    <span class="text-xs text-orange-600 font-medium">SPOT FIRSAT</span>
                  </div>
                </div>
              </div>
              <div v-else class="bg-gray-50 rounded-lg p-2 border border-gray-200">
                <!-- Normal Ürün Fiyat Kutusu -->
                <div class="flex flex-col gap-1">
                  <div class="flex justify-between text-xs text-gray-500">
                    <span>Liste Fiyatı:</span>
                    <span class="font-semibold text-gray-900">{{ formatPrice(product.price_breakdown.list_price) }}</span>
                  </div>
                  <div class="flex justify-between text-xs text-gray-500">
                    <span>İsk-1 (%{{ product.price_breakdown.discount_01_rate ?? 0 }})</span>
                    <span>-{{ formatPrice(product.price_breakdown.discount_01_amount) }}</span>
                  </div>
                  <div class="flex justify-between text-xs text-gray-500">
                    <span>İsk-2 (%{{ product.price_breakdown.discount_02_rate ?? 0 }})</span>
                    <span>-{{ formatPrice(product.price_breakdown.discount_02_amount) }}</span>
                  </div>
                  <div v-if="product.price_breakdown && product.price_breakdown.customer_discount_rate && Number(product.price_breakdown.customer_discount_rate) > 0" class="flex justify-between text-xs text-blue-700">
                    <span>Müşt-İsk. (%{{ product.price_breakdown.customer_discount_rate }})</span>
                    <span>-{{ formatPrice(product.price_breakdown.customer_discount_amount) }}</span>
                  </div>
                  <div v-else class="flex justify-between text-xs text-blue-700">
                    <span>Müşt-İsk. (%0)</span>
                    <span>-{{ formatPrice(0) }}</span>
                  </div>
                  <div class="border-t border-gray-200 my-1"></div>
                  <div class="flex justify-between text-sm font-bold text-green-700">
                    <span>Net Fiyat:</span>
                    <span>{{ formatPrice(product.price_breakdown.net_price) }}</span>
                  </div>
                </div>
              </div>
            </div>
            <span v-if="product.unit" class="text-xs text-gray-500 mt-1 block">
              / {{ product.unit.abbreviation }}
            </span>
            
            <div v-if="product.ratings && product.ratings > 0" class="flex items-center mb-2">
              <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
              </svg>
              <span class="text-xs text-gray-600">{{ Number(product.ratings).toFixed(1) }}</span>
            </div>

            <!-- Stock Status -->
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div :class="getStockStatusClass(product)" class="w-2 h-2 rounded-full mr-2"></div>
                <span class="text-xs" :class="getStockTextClass(product)">
                  {{ getStockText(product) }}
                </span>
              </div>
              <button
                @click.stop="addToCart(product)"
                :disabled="product.stock <= 0"
                class="px-3 py-1 text-xs font-medium rounded-md transition-colors duration-200"
                :class="product.stock > 0 
                  ? 'bg-blue-600 text-white hover:bg-blue-700' 
                  : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
              >
                {{ product.stock > 0 ? 'Sepete Ekle' : 'Stokta Yok' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-6l-2 2-2-2H4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Ürün bulunamadı</h3>
        <p class="mt-1 text-sm text-gray-500">
          Aradığınız kriterlere uygun ürün bulunamadı. Filtrelerinizi değiştirmeyi deneyin.
        </p>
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
      :is-favorite="selectedProduct ? isFavorite(selectedProduct.id) : false"
      @close="showDetailModal = false"
      @add-to-cart="addToCart"
      @toggle-favorite="onModalToggleFavorite"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, onMounted, onUnmounted, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import Toaster from '@/Components/Toaster.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import ProductDetailModal from '@/Components/Customer/ProductDetailModal.vue'

// Props
const props = defineProps({
  products: Array,
  pagination: Object,
  allCategories: Array,
  allSubcategories: Array,
  allSubSubcategories: Array,
  allBrands: Array,
  allUnits: Array,
  allColors: Array,
  filters: Object,
  // Backend'den gelen mevcut kullanıcı bilgisi ve müşteri iskonto oranı
  currentUser: Object,
  customerDiscountRate: Number,
  companyInfo: Object,
})

// Reactive state
const loading = ref(false)
const products = ref(props.products || [])
const pagination = ref(props.pagination || { total: 0, page: 1, limit: 12, pages: 1 })
const showDetailModal = ref(false)
const selectedProduct = ref(null)
const showColorDropdown = ref(false)
const showFilters = ref(false)

// Favorites
const favoriteIds = ref(new Set())

// Toast reference
const toaster = ref(null)

// Filters
const filters = reactive({
  search: props.filters?.search || '',
  category_id: props.filters?.category_id || '',
  subcategory_id: props.filters?.subcategory_id || '',
  sub_subcategory_id: props.filters?.sub_subcategory_id || '',
  brand_id: props.filters?.brand_id || '',
  unit_id: props.filters?.unit_id || '',
  color: props.filters?.color || '',
  price_min: props.filters?.price_min || '',
  price_max: props.filters?.price_max || '',
  is_spot_product: props.filters?.is_spot_product || '',
  sortBy: 'created_at',
  sortOrder: 'desc',
  limit: 12,
  page: 1
})

// Computed
const filteredSubcategories = computed(() => {
  if (!filters.category_id) return []
  return props.allSubcategories.filter(sub => sub.category_id == filters.category_id)
})

const filteredSubSubcategories = computed(() => {
  if (!filters.subcategory_id) return []
  return props.allSubSubcategories.filter(subsub => subsub.subcategory_id == filters.subcategory_id)
})

// Debounce for search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    filters.page = 1
    loadProducts()
  }, 500)
}

// Methods
const loadProducts = async () => {
  loading.value = true
  
  try {
    const query = new URLSearchParams()
    
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== null && value !== undefined && value !== '') {
        query.append(key, value)
      }
    })
    
    // Handle special sorting cases
    let sortBy = filters.sortBy
    let sortOrder = 'desc'
    
    if (filters.sortBy === 'name_asc') {
      sortBy = 'name'
      sortOrder = 'asc'
    } else if (filters.sortBy === 'name_desc') {
      sortBy = 'name'
      sortOrder = 'desc'
    } else if (filters.sortBy === 'price_asc') {
      sortBy = 'price'
      sortOrder = 'asc'
    } else if (filters.sortBy === 'price_desc') {
      sortBy = 'price'
      sortOrder = 'desc'
    } else if (filters.sortBy === 'stock_asc') {
      sortBy = 'stock'
      sortOrder = 'asc'
    } else if (filters.sortBy === 'stock_desc') {
      sortBy = 'stock'
      sortOrder = 'desc'
    } else if (filters.sortBy === 'created_at') {
      sortBy = 'created_at'
      sortOrder = 'desc'
    }
    
    query.set('sortBy', sortBy)
    query.set('sortOrder', sortOrder)

    const response = await fetch(`/customer/urunler?${query.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) {
      throw new Error('Ürünler yüklenirken hata oluştu')
    }

    const data = await response.json()
    
    if (data.success) {
      products.value = data.data
      pagination.value = data.meta
    } else {
      throw new Error(data.message || 'Beklenmeyen hata')
    }
  } catch (error) {
    console.error('Error loading products:', error)
    toaster.value?.error(error.message || 'Ürünler yüklenirken hata oluştu')
  } finally {
    loading.value = false
  }
}

// Favorites helpers
const isFavorite = (productId) => {
  return favoriteIds.value.has(productId)
}

const loadFavoriteIds = async () => {
  try {
    const response = await fetch('/favorites/my-favorites-ids', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) return
    const json = await response.json()
    const idsArr = Array.isArray(json?.data?.ids) ? json.data.ids : []
    favoriteIds.value = new Set(idsArr)
  } catch (e) {
    // Sessizce yut
    console.warn('Favori ID\'leri yüklenemedi', e)
  }
}

const toggleFavorite = async (product) => {
  try {
    const response = await fetch(`/favorites/toggle/${product.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()
    if (data?.success) {
      if (favoriteIds.value.has(product.id)) {
        favoriteIds.value.delete(product.id)
        toaster.value?.success('Favorilerden çıkarıldı')
        // notify navbar badge
        window.dispatchEvent(new CustomEvent('favorites:changed', { detail: { delta: -1 } }))
      } else {
        favoriteIds.value.add(product.id)
        toaster.value?.success('Favorilere eklendi')
        // notify navbar badge
        window.dispatchEvent(new CustomEvent('favorites:changed', { detail: { delta: 1 } }))
      }
      // Force reactive update for Set
      favoriteIds.value = new Set(favoriteIds.value)
    } else {
      throw new Error(data?.message || 'İşlem başarısız')
    }
  } catch (error) {
    console.error('Error toggling favorite:', error)
    toaster.value?.error(error.message || 'İşlem başarısız')
  }
}

const onCategoryChange = () => {
  filters.subcategory_id = ''
  filters.sub_subcategory_id = ''
  filters.page = 1
  loadProducts()
}

const onSubcategoryChange = () => {
  filters.sub_subcategory_id = ''
  filters.page = 1
  loadProducts()
}

const onPageChange = (page) => {
  filters.page = page
  loadProducts()
  
  // Scroll to top
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const clearFilters = () => {
  filters.search = ''
  filters.category_id = ''
  filters.subcategory_id = ''
  filters.sub_subcategory_id = ''
  filters.brand_id = ''
  filters.unit_id = ''
  filters.color = ''
  filters.price_min = ''
  filters.price_max = ''
  filters.sortBy = 'created_at'
  filters.page = 1
  loadProducts()
}

const viewProductDetail = (product) => {
  selectedProduct.value = product
  showDetailModal.value = true
}

const goToProduct = (product) => {
  router.visit(`/customer/urunler/${product.id}`)
}

const onModalToggleFavorite = () => {
  if (selectedProduct.value) {
    toggleFavorite(selectedProduct.value)
  }
}

const addToCart = async (product) => {
  if (product.stock <= 0) {
    toaster.value?.error('Bu ürün stokta bulunmamaktadır')
    return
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
        quantity: 1
      })
    })

    const data = await response.json()

    if (data.success) {
      toaster.value?.success(`${product.name} sepete eklendi`)
      // Notify navbar badge
      window.dispatchEvent(new CustomEvent('cart:changed', { detail: { delta: 1 } }))
    } else {
      throw new Error(data.message || 'Sepete eklenirken hata oluştu')
    }
  } catch (error) {
    console.error('Error adding to cart:', error)
    toaster.value?.error(error.message || 'Sepete eklenirken hata oluştu')
  }
}

// Helper methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price)
}

const getStockStatusClass = (product) => {
  if (product.stock <= 0) return 'bg-red-500'
  if (product.stock <= (product.low_stock_threshold || 10)) return 'bg-yellow-500'
  return 'bg-green-500'
}

const getStockTextClass = (product) => {
  if (product.stock <= 0) return 'text-red-600'
  if (product.stock <= (product.low_stock_threshold || 10)) return 'text-yellow-600'
  return 'text-green-600'
}

const getStockText = (product) => {
  if (product.stock <= 0) return 'Stokta Yok'
  if (product.stock <= (product.low_stock_threshold || 10)) return 'Az Stok'
  return 'Stokta Var'
}

const getSelectedColorCode = () => {
  if (!filters.color || !props.allColors) return null
  const selectedColor = props.allColors.find(color => color.name === filters.color)
  return selectedColor ? selectedColor.code : null
}

// Color dropdown methods
const toggleColorDropdown = () => {
  showColorDropdown.value = !showColorDropdown.value
}

const closeColorDropdown = (event) => {
  if (!event.target.closest('#color-dropdown')) {
    showColorDropdown.value = false
  }
}

const selectColor = (colorName) => {
  filters.color = colorName
  showColorDropdown.value = false
  applyFilters()
}

const clearColor = () => {
  filters.color = ''
  showColorDropdown.value = false
  applyFilters()
}

// Apply filters function
const applyFilters = () => {
  filters.page = 1
  loadProducts()
}

// Handle outside click to close dropdown
const handleOutsideClick = (event) => {
  const colorDropdown = document.getElementById('color-dropdown')
  if (colorDropdown && !colorDropdown.contains(event.target)) {
    showColorDropdown.value = false
  }
}

// Initialize
onMounted(() => {
  // Products are already loaded from server-side, no need to load again initially
  document.addEventListener('click', handleOutsideClick)
  document.addEventListener('click', closeColorDropdown)
  loadFavoriteIds()
})

onUnmounted(() => {
  document.removeEventListener('click', handleOutsideClick)
  document.removeEventListener('click', closeColorDropdown)
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  /* Standard property for compatibility */
  line-clamp: 2;
}

/* Slide animation for filters panel */
.slide-filters-enter-active,
.slide-filters-leave-active {
  transition: transform 200ms ease, opacity 180ms ease;
}
.slide-filters-enter-from,
.slide-filters-leave-to {
  transform: scaleY(0.9);
  opacity: 0;
}
.slide-filters-enter-to,
.slide-filters-leave-from {
  transform: scaleY(1);
  opacity: 1;
}
</style>
