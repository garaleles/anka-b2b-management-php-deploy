<template>
  <transition name="modal" appear>
    <div 
      v-if="show"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="$emit('close')"
    >
      <div class="flex items-center justify-center min-h-screen px-2 sm:px-4 py-2 sm:py-6">
        <transition name="modal-backdrop" appear>
          <div 
            v-if="show"
            class="fixed inset-0 bg-black opacity-50"
            @click="$emit('close')"
          ></div>
        </transition>
        
        <transition name="modal-content" appear>
          <div 
            v-if="show && product"
            class="relative bg-white rounded-lg shadow-xl w-full mx-2 sm:mx-4 max-w-xs sm:max-w-lg md:max-w-2xl lg:max-w-4xl xl:max-w-5xl max-h-screen overflow-y-auto"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-3 sm:p-6 border-b border-gray-200">
              <h3 class="text-base sm:text-lg font-semibold text-gray-900">
                Ürün Detayları
              </h3>
              <div class="flex items-center gap-2 sm:gap-3">
                <!-- Favorite Toggle Button -->
                <button
                  class="p-1.5 sm:p-2 rounded-full bg-white hover:bg-gray-50 border border-gray-200 shadow-sm"
                  @click="handleFavoriteToggle"
                  :aria-label="isFavorite ? 'Favorilerden çıkar' : 'Favorilere ekle'"
                  title="Favorilere ekle/çıkar"
                >
                  <svg class="w-4 h-4 sm:w-5 sm:h-5" :class="isFavorite ? 'text-red-500' : 'text-gray-400'" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                  </svg>
                </button>
                <!-- Close Button -->
                <button
                  @click="$emit('close')"
                  class="text-gray-400 hover:text-gray-600 transition-colors"
                >
                  <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Content -->
            <div class="p-3 sm:p-6">
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-8">
                <!-- Product Images -->
                <div>
                  <!-- Main Image -->
                  <div class="aspect-square w-full bg-gray-100 rounded-lg overflow-hidden mb-2 sm:mb-4">
                    <img
                      v-if="selectedImage || product.main_image"
                      :src="selectedImage || product.main_image"
                      :alt="product.name"
                      class="w-full h-full object-cover"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                      <svg class="w-12 h-12 sm:w-20 sm:h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                  </div>

                  <!-- Thumbnail Images -->
                  <div v-if="product.images && product.images.length > 0" class="grid grid-cols-3 sm:grid-cols-4 gap-1 sm:gap-2">
                    <div
                      v-for="image in product.images"
                      :key="image.id"
                      @click="selectedImage = (image.image_url || image.url)"
                      class="aspect-square bg-gray-100 rounded-md overflow-hidden cursor-pointer border-2 transition-colors"
                      :class="selectedImage === (image.image_url || image.url) ? 'border-blue-500' : 'border-transparent hover:border-gray-300'"
                    >
                      <img
                        :src="image.image_url || image.url"
                        :alt="product.name"
                        class="w-full h-full object-cover"
                      />
                    </div>
                  </div>
                </div>

                <!-- Product Info -->
                <div>
                  <!-- Brand & Category -->
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs sm:text-sm text-gray-500 mb-2 space-y-1 sm:space-y-0">
                    <span v-if="product.brand">{{ product.brand.name }}</span>
                    <div class="flex items-center space-x-2">
                      <span v-if="product.category">{{ product.category.name }}</span>
                      <span v-if="product.subcategory">• {{ product.subcategory.name }}</span>
                    </div>
                  </div>

                  <!-- Product Name -->
                  <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-600 mb-2">
                    {{ product.name }}
                  </h1>

                  <!-- Product Code -->
                  <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4">
                    Ürün Kodu: {{ product.product_code }}
                  </p>

          <!-- Ratings -->
          <div v-if="product.ratings && product.ratings > 0" class="flex items-center mb-3 sm:mb-4">
            <div class="flex items-center">
              <div class="flex">
                <svg
                  v-for="i in 5"
                  :key="i"
                  class="w-4 h-4 sm:w-5 sm:h-5"
                  :class="i <= Math.floor(Number(product.ratings)) ? 'text-yellow-400' : 'text-gray-300'"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
              </div>
              <span class="ml-2 text-xs sm:text-sm text-gray-600">
                {{ Number(product.ratings).toFixed(1) }} / 5
              </span>
              <span v-if="product.num_of_reviews" class="ml-2 text-xs sm:text-sm text-gray-500">
                ({{ product.num_of_reviews }} değerlendirme)
              </span>
            </div>
          </div>                  <!-- Price -->
                  <div class="mb-4 sm:mb-6">
                    <div class="flex items-center space-x-2">
                      <span class="text-xl sm:text-2xl lg:text-3xl font-bold" :class="product.is_spot_product ? 'text-orange-600' : 'text-blue-600'">
                        {{ formatPrice(product.price) }}
                      </span>
                      <span v-if="product.unit" class="text-sm sm:text-base lg:text-lg text-gray-500">
                        / {{ product.unit.abbreviation }}
                      </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-3 mt-1 space-y-1 sm:space-y-0">
                      <div v-if="companyInfo" class="text-xs sm:text-sm text-gray-500">
                        {{ companyInfo.vat_included ? 'KDV Dahil' : 'KDV Hariç' }} ({{ product.tax_rate || 0 }}%)
                      </div>
                      <div v-if="product.is_spot_product" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-800">
                        Özel Fiyat
                      </div>
                    </div>
                  </div>

                  <!-- Stock Status -->
                  <div class="mb-4 sm:mb-6">
                    <div class="flex items-center space-x-2">
                      <div :class="getStockStatusClass(product)" class="w-3 h-3 rounded-full"></div>
                      <span class="font-medium text-sm sm:text-base" :class="getStockTextClass(product)">
                        {{ getStockText(product) }}
                      </span>
                    </div>
                    <div v-if="product.stock > 0" class="text-xs sm:text-sm text-gray-500 mt-1">
                      Stok: {{ product.stock }} {{ product.unit?.abbreviation || 'adet' }}
                    </div>
                  </div>

                  <!-- Quantity & Add to Cart -->
                  <div v-if="product.stock > 0" class="mb-4 sm:mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Miktar</label>
                    <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                      <div class="flex items-center border border-gray-300 rounded-md">
                        <button
                          @click="decrementQuantity"
                          type="button"
                          class="px-2 sm:px-3 py-2 text-gray-500 hover:text-gray-700"
                          :disabled="quantity <= 1"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                          </svg>
                        </button>
                        <input
                          v-model.number="quantity"
                          type="number"
                          min="1"
                          :max="product.stock"
                          class="w-16 sm:w-20 px-2 sm:px-3 py-2 text-center border-none focus:ring-0 text-sm sm:text-base"
                          @input="validateQuantity"
                        />
                        <button
                          @click="incrementQuantity"
                          type="button"
                          class="px-2 sm:px-3 py-2 text-gray-500 hover:text-gray-700"
                          :disabled="quantity >= product.stock"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                          </svg>
                        </button>
                      </div>
                      <button
                        @click="addToCart"
                        class="w-full sm:flex-1 px-4 sm:px-6 py-2 sm:py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors text-sm sm:text-base"
                      >
                        Sepete Ekle
                      </button>
                    </div>
                  </div>

                  <!-- Product Features -->
                  <div v-if="product.features" class="mb-4 sm:mb-6">
                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 sm:mb-3">Ürün Özellikleri</h3>
                    <div class="prose prose-sm text-gray-600 text-sm sm:text-base" v-html="product.features"></div>
                  </div>

                  <!-- Product Description -->
                  <div v-if="product.description" class="mb-4 sm:mb-6">
                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 sm:mb-3">Ürün Açıklaması</h3>
                    <div class="prose prose-sm text-gray-600 text-sm sm:text-base" v-html="product.description"></div>
                  </div>

                  <!-- Product Details -->
                  <div class="grid grid-cols-1 gap-2 sm:gap-4 text-xs sm:text-sm">
                    <div v-if="product.color && (product.color.name || product.color.code)" class="flex justify-between items-center py-1">
                      <span class="text-gray-500">Renk:</span>
                      <span class="text-gray-900 flex items-center">
                        {{ product.color.name || 'Renkli' }}
                        <span 
                          v-if="product.color.code && product.color.code !== '#000000'"
                          class="w-3 h-3 rounded-full ml-2 border border-gray-300 inline-block"
                          :style="{ backgroundColor: product.color.code }"
                        ></span>
                      </span>
                    </div>
                    <div v-if="product.volume" class="flex justify-between py-1">
                      <span class="text-gray-500">Hacim:</span>
                      <span class="text-gray-900">{{ product.volume }}</span>
                    </div>
                    <div v-if="product.packaging" class="flex justify-between py-1">
                      <span class="text-gray-500">Ambalaj:</span>
                      <span class="text-gray-900">{{ product.packaging }}</span>
                    </div>
                    <div v-if="product.items_per_package" class="flex justify-between py-1">
                      <span class="text-gray-500">Paket İçi:</span>
                      <span class="text-gray-900">{{ product.items_per_package }} adet</span>
                    </div>
                    <div v-if="product.barcode" class="flex justify-between py-1">
                      <span class="text-gray-500">Barkod:</span>
                      <span class="text-gray-900 break-all">{{ product.barcode }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, watch } from 'vue'

// Props
const props = defineProps({
  show: Boolean,
  product: Object,
  companyInfo: Object,
  isFavorite: { type: Boolean, default: false },
})

// Emits
const emit = defineEmits(['close', 'add-to-cart', 'toggle-favorite'])

// State
const selectedImage = ref(null)
const quantity = ref(1)

// Watch for product changes
watch(() => props.product, (newProduct) => {
  if (newProduct) {
    selectedImage.value = newProduct.main_image
    quantity.value = 1
  }
}, { immediate: true })

// Methods
const incrementQuantity = () => {
  if (quantity.value < props.product.stock) {
    quantity.value++
  }
}

const decrementQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--
  }
}

const validateQuantity = () => {
  if (quantity.value < 1) quantity.value = 1
  if (quantity.value > props.product.stock) quantity.value = props.product.stock
}

const addToCart = () => {
  emit('add-to-cart', { ...props.product, quantity: quantity.value })
}

const handleFavoriteToggle = () => {
  // Anonim kullanıcı için kontrol ekleyelim
  try {
    emit('toggle-favorite')
  } catch (error) {
    // Bu hata durumunu parent component'te yakalayacağız
    console.log('Favorite toggle attempted')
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
  if (product.stock <= (product.low_stock_threshold || 10)) return `Az Stok (${product.stock} adet)`
  return 'Stokta Var'
}
</script>

<style scoped>
.modal-enter-active, .modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from, .modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active, .modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from, .modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active, .modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from, .modal-content-leave-to {
  opacity: 0;
  transform: scale(0.9) translateY(-50px);
}

.prose {
  max-width: none;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
  margin-top: 0;
  margin-bottom: 0.5em;
}

.prose p {
  margin-top: 0;
  margin-bottom: 0.75em;
}

.prose ul, .prose ol {
  margin-top: 0;
  margin-bottom: 0.75em;
  padding-left: 1.5em;
}

.prose li {
  margin: 0.25em 0;
}
</style>
