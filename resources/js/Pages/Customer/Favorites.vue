<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Favorilerim</h1>
              <p class="mt-1 text-sm text-gray-600">Favoriye eklediğiniz ürünlere hızlıca erişin</p>
            </div>
            <div class="text-sm text-gray-500" v-if="!loading">
              Toplam {{ pagination.total }} ürün
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <LoadingSpinner />
      </div>

      <!-- Favorites Grid -->
      <div v-else-if="favorites.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        <div
          v-for="product in favorites"
          :key="product.id"
          class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200"
        >
          <!-- Product Image -->
          <div class="relative aspect-square w-full bg-gray-100 rounded-t-lg overflow-hidden">
            <!-- Favorite Button -->
            <button
              class="absolute top-2 right-2 z-10 p-2 rounded-full bg-white/90 hover:bg-white shadow"
              @click.stop="toggleFavorite(product)"
              aria-label="Favorilerden çıkar"
            >
              <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <img
              v-if="product.main_image"
              :src="product.main_image"
              :alt="product.name"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-200 cursor-pointer"
              @click="goToProduct(product)"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-gray-400 cursor-pointer" @click="goToProduct(product)">
              <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          </div>

          <!-- Product Info -->
          <div class="p-4">
            <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
              <span v-if="product.brand">{{ product.brand.name }}</span>
              <span v-if="product.category">{{ product.category.name }}</span>
            </div>

            <h3 class="font-medium text-blue-600 text-base mb-2 line-clamp-2 cursor-pointer" @click="goToProduct(product)">
              {{ product.name }}
            </h3>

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

            <div class="mb-3">
              <div class="bg-gray-50 rounded-lg p-2 border border-gray-200">
                <div class="flex justify-between text-sm font-bold text-green-700">
                  <span>Net Fiyat:</span>
                  <span>{{ formatPrice(product.price_breakdown?.net_price ?? product.price) }}</span>
                </div>
              </div>
              <span v-if="product.unit" class="text-xs text-gray-500 mt-1 block">
                / {{ product.unit.abbreviation }}
              </span>
            </div>

            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div :class="getStockStatusClass(product)" class="w-2 h-2 rounded-full mr-2"></div>
                <span class="text-xs" :class="getStockTextClass(product)">
                  {{ getStockText(product) }}
                </span>
              </div>
              <div class="flex items-center gap-2">
                <button
                  @click.stop="openPreview(product)"
                  class="px-3 py-1 text-xs font-medium rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors duration-200"
                >
                  Görüntüle
                </button>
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
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-7 7a9 9 0 1118 0 9 9 0 01-18 0z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Henüz favori ürününüz yok</h3>
        <p class="mt-1 text-sm text-gray-500">Ürünleri favoriye ekleyin ve burada görün.</p>
      </div>

      <!-- Pagination -->
      <div v-if="favorites.length > 0 && pagination.pages > 1" class="mt-8">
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

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="confirm.show"
      title="Favoriler"
      type="danger"
      :message="confirm.message"
      confirm-text="Evet, kaldır"
      cancel-text="İptal"
      @confirm="confirm.onConfirm"
      @cancel="confirm.onCancel"
    />

    <!-- Product Preview Modal -->
    <ProductDetailModal
      :show="showPreview"
      :product="previewProduct"
      :companyInfo="null"
      :isFavorite="previewProduct ? isFavoriteId(previewProduct.id) : false"
      @close="showPreview = false"
      @add-to-cart="onModalAddToCart"
      @toggle-favorite="onModalToggleFavorite"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
  
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import Toaster from '@/Components/Toaster.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import LoadingSpinner from '@/Components/LoadingSpinner.vue'
import ProductDetailModal from '@/Components/Customer/ProductDetailModal.vue'

const favorites = ref([])
const loading = ref(false)
const pagination = ref({ total: 0, page: 1, limit: 12, pages: 1 })

const toaster = ref(null)

// Preview modal state
const showPreview = ref(false)
const previewProduct = ref(null)

const confirm = ref({
  show: false,
  message: '',
  onConfirm: null,
  onCancel: () => (confirm.value.show = false)
})

const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price ?? 0)
}

// Get customer discount rate from Inertia page props
const page = usePage()
const getCustomerDiscountRate = () => {
  const rate = page?.props?.auth?.user?.discount_rate
  const n = Number(rate)
  return isNaN(n) ? 0 : n
}

// Mirror backend Product::getPriceBreakdown logic
const getPriceBreakdown = (p, customerRate) => {
  const price = Number(p?.price) || 0
  const d1Rate = Number(p?.discount_01) || 0
  const d2Rate = Number(p?.discount_02) || 0
  const custRate = Number(customerRate) || 0

  const discount01Amount = (price * d1Rate) / 100
  const priceAfterD1 = price - discount01Amount
  const discount02Amount = (priceAfterD1 * d2Rate) / 100
  const priceAfterD1D2 = price - discount01Amount - discount02Amount
  const customerDiscountAmount = (priceAfterD1D2 * custRate) / 100
  const netPrice = priceAfterD1D2 - customerDiscountAmount

  return {
    list_price: price,
    discount_01_rate: d1Rate,
    discount_01_amount: discount01Amount,
    discount_02_rate: d2Rate,
    discount_02_amount: discount02Amount,
    customer_discount_rate: custRate,
    customer_discount_amount: customerDiscountAmount,
    net_price: netPrice,
  }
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

// Helper: check if a product id is currently in favorites (compare as string for safety)
const isFavoriteId = (id) => {
  const target = String(id)
  return favorites.value.some(p => String(p?.id) === target)
}

const goToProduct = (product) => {
  router.visit(`/customer/urunler/${product.id}`)
}

const openPreview = (product) => {
  previewProduct.value = product
  showPreview.value = true
}

const onPageChange = (page) => {
  pagination.value.page = page
  loadFavorites()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const loadFavorites = async () => {
  loading.value = true
  try {
    const query = new URLSearchParams()
    query.set('page', pagination.value.page)
    query.set('limit', pagination.value.limit)

    const response = await fetch(`/favorites/my-favorites?${query.toString()}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    if (!response.ok) throw new Error('Favoriler yüklenirken hata oluştu')

    const data = await response.json()

    if (data.success) {
      let items = []
      if (Array.isArray(data.data)) {
        items = data.data
      } else if (Array.isArray(data.data?.items)) {
        items = data.data.items
      } else if (Array.isArray(data.data?.data)) {
        items = data.data.data
      }

      const custRate = getCustomerDiscountRate()
      favorites.value = (items || []).map(it => {
        const p = it?.product ? it.product : it
        if (!p || typeof p !== 'object') return it
        const mainImage = p.main_image
          || p.main_image_url
          || p.image
          || (Array.isArray(p.images) ? (p.images[0]?.url || p.images[0]?.path) : null)
        const price_breakdown = getPriceBreakdown(p, custRate)
        // Build a safe, stable string id for v-for key and comparisons
        const safeId = String(p.id ?? p.product_id ?? p.product_code ?? '')
        const withId = safeId ? { ...p, id: safeId } : p
        return { ...withId, main_image: mainImage, price_breakdown }
      })

      const meta = data.meta || data.data?.meta
      if (meta) {
        pagination.value = {
          total: meta.total ?? favorites.value.length,
          page: meta.page ?? meta.current_page ?? 1,
          limit: meta.limit ?? meta.per_page ?? pagination.value.limit,
          pages: meta.pages ?? meta.last_page ?? 1
        }
      } else {
        pagination.value.total = favorites.value.length
        pagination.value.pages = 1
        pagination.value.page = 1
      }
    } else {
      throw new Error(data.message || 'Favoriler alınamadı')
    }
  } catch (error) {
    console.error('Error loading favorites:', error)
    toaster.value?.error(error.message || 'Favoriler yüklenirken hata oluştu')
  } finally {
    loading.value = false
  }
}

const toggleFavorite = async (product) => {
  // Confirm removal
  confirm.value = {
    show: true,
    message: `${product.name} favorilerden kaldırılsın mı?`,
    onCancel: () => (confirm.value.show = false),
    onConfirm: async () => {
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
          const removedId = String(product.id)
          favorites.value = favorites.value.filter(p => String(p.id) !== removedId)
          pagination.value.total = Math.max(0, pagination.value.total - 1)
          // Navbar rozetini güncelle
          window.dispatchEvent(new CustomEvent('favorites:changed', { detail: { delta: -1 } }))
          toaster.value?.success('Favorilerden çıkarıldı')
        } else {
          throw new Error(data?.message || 'İşlem başarısız')
        }
      } catch (error) {
        console.error('Error toggling favorite:', error)
        toaster.value?.error(error.message || 'İşlem başarısız')
      } finally {
        confirm.value.show = false
      }
    }
  }
}

const addToCart = async (product, qty = 1) => {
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
        quantity: qty
      })
    })

    const data = await response.json()

    if (data.success) {
      toaster.value?.success(`${product.name} sepete eklendi`)
    } else {
      throw new Error(data.message || 'Sepete eklenirken hata oluştu')
    }
  } catch (error) {
    console.error('Error adding to cart:', error)
    toaster.value?.error(error.message || 'Sepete eklenirken hata oluştu')
  }
}

// Handlers for ProductDetailModal events
const onModalAddToCart = (payload) => {
  // payload is { ...product, quantity }
  const qty = Number(payload?.quantity) || 1
  addToCart(payload, qty)
}

const onModalToggleFavorite = async () => {
  if (!previewProduct.value) return
  try {
    const response = await fetch(`/favorites/toggle/${previewProduct.value.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      }
    })

    const data = await response.json()
    if (data?.success) {
      const removedId = String(previewProduct.value.id)
      favorites.value = favorites.value.filter(p => String(p.id) !== removedId)
      pagination.value.total = Math.max(0, pagination.value.total - 1)
      window.dispatchEvent(new CustomEvent('favorites:changed', { detail: { delta: -1 } }))
      toaster.value?.success('Favorilerden çıkarıldı')
      showPreview.value = false
    } else {
      throw new Error(data?.message || 'İşlem başarısız')
    }
  } catch (error) {
    console.error('Error toggling favorite (modal):', error)
    toaster.value?.error(error.message || 'İşlem başarısız')
  }
}

// Global favorites changes (from other pages) should refresh this list
const onFavoritesChanged = () => {
  loadFavorites()
}

onMounted(() => {
  loadFavorites()
  window.addEventListener('favorites:changed', onFavoritesChanged)
})

onUnmounted(() => {
  window.removeEventListener('favorites:changed', onFavoritesChanged)
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-clamp: 2;
}
</style>
