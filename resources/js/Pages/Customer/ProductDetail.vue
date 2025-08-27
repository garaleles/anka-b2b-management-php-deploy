<template>
  <CustomerLayout>
    <!-- Breadcrumb -->
    <div class="bg-gray-50 border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex items-center space-x-2 text-sm">
          <Link href="/customer/dashboard" class="text-gray-500 hover:text-gray-700">
            Ana Sayfa
          </Link>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
          <Link href="/customer/urunler" class="text-gray-500 hover:text-gray-700">
            Ürünler
          </Link>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
          <span class="text-gray-900">{{ product.name }}</span>
        </nav>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Images -->
        <div>
          <!-- Main Image -->
          <div class="aspect-square w-full bg-gray-100 rounded-lg overflow-hidden mb-6">
            <img
              v-if="selectedImage || product.main_image"
              :src="selectedImage || product.main_image"
              :alt="product.name"
              class="w-full h-full object-cover"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
              <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          </div>

          <!-- Thumbnail Images -->
          <div v-if="product.images && product.images.length > 0" class="grid grid-cols-5 gap-3">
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
          <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
            <span v-if="product.brand">{{ product.brand.name }}</span>
            <div class="flex items-center space-x-2">
              <span v-if="product.category">{{ product.category.name }}</span>
              <span v-if="product.subcategory">• {{ product.subcategory.name }}</span>
            </div>
          </div>

          <!-- Product Name -->
          <h1 class="text-3xl font-bold text-gray-900 mb-3">
            {{ product.name }}
          </h1>

          <!-- Product Code -->
          <p class="text-gray-600 mb-4">
            Ürün Kodu: {{ product.product_code }}
          </p>

          <!-- Ratings -->
          <div v-if="product.ratings && product.ratings > 0" class="flex items-center mb-6">
            <div class="flex items-center">
              <div class="flex">
                <svg
                  v-for="i in 5"
                  :key="i"
                  class="w-5 h-5"
                  :class="i <= Math.floor(Number(product.ratings)) ? 'text-yellow-400' : 'text-gray-300'"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
              </div>
              <span class="ml-2 text-gray-600">
                {{ Number(product.ratings).toFixed(1) }} / 5
              </span>
              <span v-if="product.num_of_reviews" class="ml-2 text-gray-500">
                ({{ product.num_of_reviews }} değerlendirme)
              </span>
            </div>
          </div>

          <!-- Price -->
          <div class="mb-8">
            <!-- Fiyat Breakdown -->
            <div v-if="product.price_breakdown" class="bg-gray-50 rounded-lg p-4 border border-gray-200 mb-4">
              <h3 class="text-lg font-semibold text-gray-900 mb-3">Fiyat Detayı</h3>
              <div class="space-y-2">
                <div class="flex justify-between text-sm">
                  <span class="text-gray-600">Liste Fiyatı:</span>
                  <span class="font-semibold text-gray-900">{{ formatPrice(product.price_breakdown.list_price) }}</span>
                </div>
                <div v-if="product.price_breakdown.discount_01_rate > 0" class="flex justify-between text-sm text-gray-600">
                  <span>İsk-1 (%{{ product.price_breakdown.discount_01_rate }}):</span>
                  <span>-{{ formatPrice(product.price_breakdown.discount_01_amount) }}</span>
                </div>
                <div v-if="product.price_breakdown.discount_02_rate > 0" class="flex justify-between text-sm text-gray-600">
                  <span>İsk-2 (%{{ product.price_breakdown.discount_02_rate }}):</span>
                  <span>-{{ formatPrice(product.price_breakdown.discount_02_amount) }}</span>
                </div>
                <div v-if="product.price_breakdown.customer_discount_rate > 0" class="flex justify-between text-sm text-blue-700">
                  <span>Müşt-İsk. (%{{ product.price_breakdown.customer_discount_rate }}):</span>
                  <span>-{{ formatPrice(product.price_breakdown.customer_discount_amount) }}</span>
                </div>
                <div class="border-t border-gray-200 my-2"></div>
                <div class="flex justify-between text-lg font-bold text-green-700">
                  <span>Net Fiyat:</span>
                  <span>{{ formatPrice(product.price_breakdown.net_price) }}</span>
                </div>
              </div>
            </div>
            
            <!-- Ana Fiyat Gösterimi -->
            <div class="flex items-center space-x-3">
              <span class="text-4xl font-bold text-green-600">
                {{ product.price_breakdown ? formatPrice(product.price_breakdown.net_price) : formatPrice(product.price) }}
              </span>
              <span v-if="product.unit" class="text-xl text-gray-500">
                / {{ product.unit.abbreviation }}
              </span>
            </div>
            <div v-if="companyInfo" class="text-gray-500 mt-2">
              {{ companyInfo.vat_included ? 'KDV Dahil' : 'KDV Hariç' }} ({{ product.tax_rate || 0 }}%)
            </div>
          </div>

          <!-- Stock Status -->
          <div class="mb-8">
            <div class="flex items-center space-x-3">
              <div :class="getStockStatusClass(product)" class="w-4 h-4 rounded-full"></div>
              <span class="text-lg font-medium" :class="getStockTextClass(product)">
                {{ getStockText(product) }}
              </span>
            </div>
            <div v-if="product.stock > 0" class="text-gray-500 mt-2">
              Stok: {{ product.stock }} {{ product.unit?.abbreviation || 'adet' }}
            </div>
          </div>

          <!-- Quantity & Add to Cart -->
          <div v-if="product.stock > 0" class="mb-8">
            <label class="block text-lg font-medium text-gray-700 mb-3">Miktar</label>
            <div class="flex items-center space-x-6">
              <div class="flex items-center border border-gray-300 rounded-lg">
                <button
                  @click="decrementQuantity"
                  type="button"
                  class="px-4 py-3 text-gray-500 hover:text-gray-700"
                  :disabled="quantity <= 1"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                  </svg>
                </button>
                <input
                  v-model.number="quantity"
                  type="number"
                  min="1"
                  :max="product.stock"
                  class="w-24 px-4 py-3 text-center text-lg border-none focus:ring-0"
                  @input="validateQuantity"
                />
                <button
                  @click="incrementQuantity"
                  type="button"
                  class="px-4 py-3 text-gray-500 hover:text-gray-700"
                  :disabled="quantity >= product.stock"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                  </svg>
                </button>
              </div>
              <button
                @click="addToCart"
                class="flex-1 px-8 py-4 bg-blue-600 text-white text-lg font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
              >
                Sepete Ekle
              </button>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex items-center space-x-4 mb-8">
            <button
              @click="toggleFavorite"
              class="flex items-center px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors"
            >
              <svg class="w-5 h-5 mr-2" :class="isFavorite ? 'text-red-500' : 'text-gray-400'" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
              </svg>
              {{ isFavorite ? 'Favorilerden Çıkar' : 'Favorilere Ekle' }}
            </button>
          </div>

          <!-- Product Details Tabs -->
          <div class="mt-6">
            <div class="border-b border-gray-200">
              <nav class="-mb-px flex space-x-8">
                <button
                  v-for="tab in tabs"
                  :key="tab.id"
                  @click="activeTab = tab.id"
                  class="py-4 px-1 border-b-2 font-medium text-sm transition-colors"
                  :class="activeTab === tab.id 
                    ? 'border-blue-500 text-blue-600' 
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                >
                  {{ tab.name }}
                </button>
              </nav>
            </div>

            <div class="py-8">
              <!-- Description Tab -->
              <div v-if="activeTab === 'description'" class="prose prose-lg max-w-none">
                <div v-if="product.description" v-html="product.description"></div>
                <p v-else class="text-gray-500 italic">Bu ürün için açıklama bulunmamaktadır.</p>
              </div>

              <!-- Features Tab -->
              <div v-if="activeTab === 'features'" class="prose prose-lg max-w-none">
                <div v-if="product.features" v-html="product.features"></div>
                <p v-else class="text-gray-500 italic">Bu ürün için özellik bilgisi bulunmamaktadır.</p>
              </div>

              <!-- Specifications Tab -->
              <div v-if="activeTab === 'specifications'">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div v-if="product.color" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Renk:</span>
                    <span class="text-gray-900 flex items-center">
                      {{ product.color.name || product.color }}
                      <span 
                        v-if="product.color.code"
                        class="w-3 h-3 rounded-full ml-2 border border-gray-300 inline-block"
                        :style="{ backgroundColor: product.color.code }"
                      ></span>
                    </span>
                  </div>
                  <div v-if="product.volume" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Hacim:</span>
                    <span class="text-gray-900">{{ product.volume }}</span>
                  </div>
                  <div v-if="product.packaging" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Ambalaj:</span>
                    <span class="text-gray-900">{{ product.packaging }}</span>
                  </div>
                  <div v-if="product.items_per_package" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Paket İçi:</span>
                    <span class="text-gray-900">{{ product.items_per_package }} adet</span>
                  </div>
                  <div v-if="product.barcode" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Barkod:</span>
                    <span class="text-gray-900">{{ product.barcode }}</span>
                  </div>
                  <div class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Ürün Kodu:</span>
                    <span class="text-gray-900">{{ product.product_code }}</span>
                  </div>
                  <div v-if="product.unit" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">Birim:</span>
                    <span class="text-gray-900">{{ product.unit.name }} ({{ product.unit.abbreviation }})</span>
                  </div>
                  <div v-if="product.tax_rate" class="flex justify-between py-3 border-b border-gray-200">
                    <span class="font-medium text-gray-700">KDV Oranı:</span>
                    <span class="text-gray-900">{{ product.tax_rate }}%</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import Toaster from '@/Components/Toaster.vue'

// Props
const props = defineProps({
  product: Object,
  companyInfo: Object,
  customerDiscountRate: Number,
  currentUser: Object,
})

// State
const selectedImage = ref(props.product.main_image)
const quantity = ref(1)
const isFavorite = ref(false)
const activeTab = ref('description')

// Toast reference
const toaster = ref(null)

// Tabs
const tabs = [
  { id: 'description', name: 'Açıklama' },
  { id: 'features', name: 'Özellikler' },
  { id: 'specifications', name: 'Teknik Özellikler' }
]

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

const addToCart = async () => {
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
        product_id: props.product.id,
        quantity: quantity.value
      })
    })

    const data = await response.json()

    if (data.success) {
      toaster.value?.success(`${props.product.name} sepete eklendi`)
      // Notify navbar badge
      window.dispatchEvent(new CustomEvent('cart:changed', { detail: { delta: quantity.value } }))
    } else {
      throw new Error(data.message || 'Sepete eklenirken hata oluştu')
    }
  } catch (error) {
    console.error('Error adding to cart:', error)
    toaster.value?.error(error.message || 'Sepete eklenirken hata oluştu')
  }
}

const toggleFavorite = async () => {
  try {
    const response = await fetch(`/favorites/toggle/${props.product.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    if (data.success && data.data) {
      const action = data.data.action
      isFavorite.value = action === 'added'
      toaster.value?.success(isFavorite.value ? 'Favorilere eklendi' : 'Favorilerden çıkarıldı')
    } else {
      throw new Error(data.message || 'İşlem başarısız')
    }
  } catch (error) {
    console.error('Error toggling favorite:', error)
    toaster.value?.error(error.message || 'İşlem başarısız')
  }
}

const checkIfFavorite = async () => {
  try {
    const response = await fetch('/favorites/my-favorites-ids', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()

    // Beklenen JSON: { success: true, data: { ids: [...] } }
    const ids = data?.data?.ids || []
    if (Array.isArray(ids)) {
      isFavorite.value = ids.includes(props.product.id)
    }
  } catch (error) {
    console.error('Error checking favorite status:', error)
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

// Initialize
onMounted(() => {
  checkIfFavorite()
})
</script>

<style scoped>
.prose {
  max-width: none;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
  margin-top: 0;
  margin-bottom: 1em;
}

.prose p {
  margin-top: 0;
  margin-bottom: 1em;
}

.prose ul, .prose ol {
  margin-top: 0;
  margin-bottom: 1em;
  padding-left: 2em;
}

.prose li {
  margin: 0.5em 0;
}
</style>
