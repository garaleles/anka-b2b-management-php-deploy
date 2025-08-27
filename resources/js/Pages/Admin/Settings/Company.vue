<template>
  <AdminLayout>
    <div class="w-full max-w-none">
      <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900">Firma Ayarları</h1>
          <p class="mt-2 text-gray-600">Şirket bilgilerini yönetin ve düzenleyin</p>
        </div>

        <!-- Tab Navigation -->
        <div class="mb-6">
          <nav class="flex space-x-8 border-b border-gray-200">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              @click="activeTab = tab.id"
              :class="[
                'py-2 px-1 border-b-2 font-medium text-sm whitespace-nowrap',
                activeTab === tab.id
                  ? 'border-blue-500 text-blue-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              ]"
            >
              {{ tab.name }}
            </button>
          </nav>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- Form Content -->
        <form v-else @submit.prevent="submitForm">
          <!-- Temel Bilgiler Tab -->
                    <!-- Temel Bilgiler Tab -->
          <div v-if="activeTab === 'basic'" class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Temel Bilgiler</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Firma Adı</label>
                  <input v-model="form.name" type="text" placeholder="Firma adı" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">E-posta</label>
                  <input v-model="form.email" type="email" placeholder="info@firma.com" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                  <input v-model="form.phone" type="tel" placeholder="+90 212 xxx xx xx" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Vergi Dairesi</label>
                  <input v-model="form.tax_office" type="text" placeholder="Vergi dairesi" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Vergi Numarası</label>
                  <input v-model="form.tax_number" type="text" placeholder="1234567890" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Adres</label>
                  <textarea v-model="form.address" rows="3" placeholder="Firma adresi" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- İletişim & Konum Tab -->
          <div v-if="activeTab === 'contact'" class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Konum Bilgileri</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Enlem (Latitude)</label>
                  <input
                    v-model="form.location_lat"
                    type="number"
                    step="any"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Boylam (Longitude)</label>
                  <input
                    v-model="form.location_lng"
                    type="number"
                    step="any"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp</label>
                  <input
                    v-model="form.whatsapp"
                    type="text"
                    placeholder="+90 555 123 45 67"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                </div>
              </div>
              <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Google Maps API Key</label>
                <div class="relative">
                  <input
                    v-model="googleMapsApiKeyDisplay"
                    :type="showGoogleMapsKey ? 'text' : 'password'"
                    class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    @focus="handleApiKeyFocus"
                    @blur="handleApiKeyBlur"
                    @input="handleApiKeyInput"
                  />
                  <button
                    type="button"
                    @click="toggleGoogleMapsKeyVisibility"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <svg v-if="showGoogleMapsKey" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Banka Bilgileri Tab -->
          <div v-if="activeTab === 'bank'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Banka 1 -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">1. Banka Bilgileri</h3>
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Banka Adı</label>
                    <input v-model="form.bank1_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hesap Sahibi</label>
                    <input v-model="form.bank1_account_holder" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hesap Numarası</label>
                    <input v-model="form.bank1_account_number" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">IBAN</label>
                    <input v-model="form.bank1_iban" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                </div>
              </div>
              <!-- Banka 2 -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">2. Banka Bilgileri</h3>
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Banka Adı</label>
                    <input v-model="form.bank2_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hesap Sahibi</label>
                    <input v-model="form.bank2_account_holder" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hesap Numarası</label>
                    <input v-model="form.bank2_account_number" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">IBAN</label>
                    <input v-model="form.bank2_iban" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sosyal Medya Tab -->
          <div v-if="activeTab === 'social'" class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Sosyal Medya Hesapları</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                  <input v-model="form.facebook" type="url" placeholder="https://facebook.com/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
                  <input v-model="form.twitter" type="url" placeholder="https://twitter.com/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                  <input v-model="form.instagram" type="url" placeholder="https://instagram.com/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">YouTube</label>
                  <input v-model="form.youtube" type="url" placeholder="https://youtube.com/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">LinkedIn</label>
                  <input v-model="form.linkedin" type="url" placeholder="https://linkedin.com/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
              </div>
            </div>
          </div>

          <!-- İçerikler Tab -->
          <div v-if="activeTab === 'content'" class="space-y-6">
            <!-- Hakkımızda -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">İçerik Bilgileri</h3>
              <div class="space-y-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Hakkımızda</label>
                  <textarea v-model="form.about" rows="6" placeholder="Firma hakkında detaylı açıklama..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Misyon</label>
                    <textarea v-model="form.mission" rows="4" placeholder="Firma misyonu..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Vizyon</label>
                    <textarea v-model="form.vision" rows="4" placeholder="Firma vizyonu..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Footer Metni</label>
                  <textarea v-model="form.footer_text" rows="3" placeholder="Web sitesi footer alanında gösterilecek metin..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- E-ticaret Ayarları Tab -->
          <div v-if="activeTab === 'ecommerce'" class="space-y-6">
            <!-- E-ticaret Ayarları -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">E-ticaret Ayarları</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Varsayılan KDV Oranı (%)</label>
                  <input type="number" v-model="form.default_vat_rate" placeholder="18" step="0.01" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  <p class="mt-1 text-xs text-gray-500">Örn: 18.00 (% olarak)</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Ücretsiz Kargo Sınırı (TL)</label>
                  <input type="number" v-model="form.free_shipping_limit" placeholder="250" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Kargo Ücreti (TL)</label>
                  <input type="number" v-model="form.shipping_cost" placeholder="25" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex items-center pt-6">
                  <input type="checkbox" v-model="form.vat_included" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                  <label class="ml-2 text-sm font-medium text-gray-700">KDV Dahil Fiyat Gösterimi</label>
                </div>
              </div>
            </div>
          </div>

          <!-- Logo & Favicon Tab -->
          <div v-if="activeTab === 'images'" class="space-y-6">
            <!-- Logo Yükleme -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Logo</h3>
              <div class="space-y-4">
                <div v-if="form.logo_url" class="flex items-center space-x-4">
                  <img :src="form.logo_url" alt="Logo" class="h-20 w-auto object-contain border border-gray-300 rounded" />
                  <button type="button" @click="removeLogo" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                    Logoyu Kaldır
                  </button>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                  <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="mt-4">
                    <label class="cursor-pointer">
                      <span class="mt-2 block text-sm font-medium text-gray-900">Logo Yükle</span>
                      <input type="file" @change="uploadLogo" accept="image/*" class="sr-only" />
                    </label>
                    <p class="mt-1 text-xs text-gray-500">PNG, JPG, SVG. Maksimum 2MB</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Favicon Yükleme -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Favicon</h3>
              <div class="space-y-4">
                <div v-if="form.favicon_url" class="flex items-center space-x-4">
                  <img :src="form.favicon_url" alt="Favicon" class="h-8 w-8 object-contain border border-gray-300 rounded" />
                  <button type="button" @click="removeFavicon" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                    Favicon'u Kaldır
                  </button>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                  <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="mt-4">
                    <label class="cursor-pointer">
                      <span class="mt-2 block text-sm font-medium text-gray-900">Favicon Yükle</span>
                      <input type="file" @change="uploadFavicon" accept="image/*,.ico" class="sr-only" />
                    </label>
                    <p class="mt-1 text-xs text-gray-500">ICO, PNG. 16x16, 32x32 veya 64x64 piksel</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-8 flex justify-end space-x-4">
            <button
              type="button"
              @click="saveCurrentTab"
              :disabled="submitting"
              class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 disabled:opacity-50 transition-colors"
            >
              Bu Sekmeyi Kaydet
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="inline-flex items-center px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 transition-colors"
            >
              <svg v-if="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ submitting ? 'Kaydediliyor...' : 'Tümünü Kaydet' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

// Reactive data
const loading = ref(true);
const activeTab = ref('basic');
const submitting = ref(false);
const showTaxNumber = ref(false);
const showGoogleMapsKey = ref(false);
const errors = ref({});

// Google Maps API Key görüntüleme için özel değişkenler
const googleMapsApiKeyDisplay = ref('');
const googleMapsApiKeyReal = ref('');
const isGoogleMapsApiKeyFocused = ref(false);

// Tabs
const tabs = ref([
  { id: 'basic', name: 'Temel Bilgiler' },
  { id: 'contact', name: 'İletişim & Konum' },
  { id: 'bank', name: 'Banka Bilgileri' },
  { id: 'social', name: 'Sosyal Medya' },
  { id: 'content', name: 'İçerikler' },
  { id: 'ecommerce', name: 'E-ticaret Ayarları' },
  { id: 'images', name: 'Logo & Favicon' },
]);

// Form data
const form = reactive({
  // Temel Bilgiler
  name: '',
  email: '',
  phone: '',
  address: '',
  tax_office: '',
  tax_number: '',
  
  // İletişim & Konum
  whatsapp: '',
  location_lat: null,
  location_lng: null,
  google_maps_api_key: '',
  
  // Sosyal Medya
  facebook: '',
  twitter: '',
  instagram: '',
  youtube: '',
  linkedin: '',
  
  // Banka Bilgileri
  bank1_name: '',
  bank1_account_holder: '',
  bank1_account_number: '',
  bank1_iban: '',
  bank2_name: '',
  bank2_account_holder: '',
  bank2_account_number: '',
  bank2_iban: '',
  
  // İçerikler
  about: '',
  mission: '',
  vision: '',
  footer_text: '',
  
  // E-ticaret Ayarları
  vat_included: false,
  free_shipping_limit: 0,
  shipping_cost: 0,
  default_vat_rate: 18.00,
  
  // Görseller
  logo_url: '',
  favicon_url: '',
});

// Methods
const loadCompanyInfo = async () => {
  loading.value = true;
  try {
    const response = await fetch('/admin/company-info', {
      headers: { 
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      }
    });
    
    if (response.ok) {
      const data = await response.json();
      Object.assign(form, data);
      
      // Google Maps API Key için maskelenmiş değeri göster
      if (data.masked_google_maps_api_key) {
        googleMapsApiKeyDisplay.value = data.masked_google_maps_api_key;
      } else {
        googleMapsApiKeyDisplay.value = '';
      }
      googleMapsApiKeyReal.value = '';
    } else {
      showToast('Firma bilgileri yüklenirken hata oluştu', 'error');
    }
  } catch (error) {
    console.error('Firma bilgileri yüklenirken hata:', error);
    showToast('Firma bilgileri yüklenirken hata oluştu', 'error');
  } finally {
    loading.value = false;
  }
};

// Google Maps API Key yönetimi
const handleApiKeyFocus = async () => {
  isGoogleMapsApiKeyFocused.value = true;
  if (!googleMapsApiKeyReal.value) {
    try {
      const response = await fetch('/admin/company-info/google-maps-api-key', {
        headers: { 
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        }
      });
      
      if (response.ok) {
        const data = await response.json();
        googleMapsApiKeyReal.value = data.google_maps_api_key || '';
        if (showGoogleMapsKey.value) {
          googleMapsApiKeyDisplay.value = googleMapsApiKeyReal.value;
        }
      }
    } catch (error) {
      console.error('API key alınırken hata:', error);
    }
  }
};

const handleApiKeyBlur = () => {
  isGoogleMapsApiKeyFocused.value = false;
  if (!showGoogleMapsKey.value && googleMapsApiKeyReal.value) {
    // Maskelenmiş hali göster
    const masked = googleMapsApiKeyReal.value.length > 8 
      ? googleMapsApiKeyReal.value.substring(0, 4) + '*'.repeat(googleMapsApiKeyReal.value.length - 8) + googleMapsApiKeyReal.value.slice(-4)
      : googleMapsApiKeyReal.value;
    googleMapsApiKeyDisplay.value = masked;
  }
};

const handleApiKeyInput = (event) => {
  googleMapsApiKeyReal.value = event.target.value;
  form.google_maps_api_key = event.target.value;
};

const toggleGoogleMapsKeyVisibility = async () => {
  showGoogleMapsKey.value = !showGoogleMapsKey.value;
  
  if (showGoogleMapsKey.value) {
    // Gerçek değeri getir ve göster
    if (!googleMapsApiKeyReal.value) {
      await handleApiKeyFocus();
    }
    googleMapsApiKeyDisplay.value = googleMapsApiKeyReal.value;
  } else {
    // Maskelenmiş hali göster
    if (googleMapsApiKeyReal.value) {
      const masked = googleMapsApiKeyReal.value.length > 8 
        ? googleMapsApiKeyReal.value.substring(0, 4) + '*'.repeat(googleMapsApiKeyReal.value.length - 8) + googleMapsApiKeyReal.value.slice(-4)
        : googleMapsApiKeyReal.value;
      googleMapsApiKeyDisplay.value = masked;
    }
  }
};

const submitForm = async () => {
  if (submitting.value) return;
  
  submitting.value = true;
  errors.value = {};
  
  try {
    // Google Maps API key'in gerçek değerini form'a ekle
    const formData = { ...form };
    if (googleMapsApiKeyReal.value) {
      formData.google_maps_api_key = googleMapsApiKeyReal.value;
    }
    
    const method = formData.id ? 'PUT' : 'POST';
    const response = await fetch('/admin/company-info', {
      method: method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
      body: JSON.stringify(formData),
    });

    const data = await response.json();

    if (response.ok) {
      Object.assign(form, data);
      showToast('Firma bilgileri başarıyla kaydedildi!', 'success');
      
      // Google Maps API Key için maskelenmiş değeri güncelle
      if (googleMapsApiKeyReal.value && !showGoogleMapsKey.value) {
        const masked = googleMapsApiKeyReal.value.length > 8 
          ? googleMapsApiKeyReal.value.substring(0, 4) + '*'.repeat(googleMapsApiKeyReal.value.length - 8) + googleMapsApiKeyReal.value.slice(-4)
          : googleMapsApiKeyReal.value;
        googleMapsApiKeyDisplay.value = masked;
      }
    } else {
      showToast(data.message || 'Kaydetme sırasında hata oluştu!', 'error');
    }
  } catch (error) {
    showToast('Kaydetme sırasında hata oluştu!', 'error');
  } finally {
    submitting.value = false;
  }
};

const saveCurrentTab = () => {
  submitForm();
};

// Logo upload
const uploadLogo = async (event) => {
  const file = event.target.files[0];
  if (!file) return;
  
  // Dosya boyutu kontrolü (2MB)
  if (file.size > 2 * 1024 * 1024) {
    showToast('Dosya boyutu 2MB dan büyük olamaz!', 'error');
    return;
  }
  
  // Dosya tipi kontrolü
  if (!file.type.startsWith('image/')) {
    showToast('Lütfen geçerli bir resim dosyası seçin!', 'error');
    return;
  }
  
  const formData = new FormData();
  formData.append('logo', file);
  
  try {
    submitting.value = true;
    const response = await fetch('/admin/company-info/upload-logo', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
    });
    
    const data = await response.json();
    
    if (response.ok) {
      form.logo_url = data.logo_url;
      showToast('Logo başarıyla yüklendi!', 'success');
    } else {
      showToast(data.message || 'Logo yüklenirken hata oluştu!', 'error');
    }
  } catch (error) {
    showToast('Logo yüklenirken hata oluştu!', 'error');
  } finally {
    submitting.value = false;
  }
};

// Favicon upload
const uploadFavicon = async (event) => {
  const file = event.target.files[0];
  if (!file) return;
  
  // Dosya boyutu kontrolü (1MB)
  if (file.size > 1024 * 1024) {
    showToast('Dosya boyutu 1MB dan büyük olamaz!', 'error');
    return;
  }
  
  const formData = new FormData();
  formData.append('favicon', file);
  
  try {
    submitting.value = true;
    const response = await fetch('/admin/company-info/upload-favicon', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
    });
    
    const data = await response.json();
    
    if (response.ok) {
      form.favicon_url = data.favicon_url;
      showToast('Favicon başarıyla yüklendi!', 'success');
    } else {
      showToast(data.message || 'Favicon yüklenirken hata oluştu!', 'error');
    }
  } catch (error) {
    showToast('Favicon yüklenirken hata oluştu!', 'error');
  } finally {
    submitting.value = false;
  }
};

// Logo kaldır
const removeLogo = async () => {
  try {
    submitting.value = true;
    const response = await fetch('/admin/company-info/remove-logo', {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
    });
    
    if (response.ok) {
      form.logo_url = '/assets/images/noImage.png';
      showToast('Logo başarıyla kaldırıldı!', 'success');
    } else {
      showToast('Logo kaldırılırken hata oluştu!', 'error');
    }
  } catch (error) {
    showToast('Logo kaldırılırken hata oluştu!', 'error');
  } finally {
    submitting.value = false;
  }
};

// Favicon kaldır
const removeFavicon = async () => {
  try {
    submitting.value = true;
    const response = await fetch('/admin/company-info/remove-favicon', {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      },
    });
    
    if (response.ok) {
      form.favicon_url = '';
      showToast('Favicon başarıyla kaldırıldı!', 'success');
    } else {
      showToast('Favicon kaldırılırken hata oluştu!', 'error');
    }
  } catch (error) {
    showToast('Favicon kaldırılırken hata oluştu!', 'error');
  } finally {
    submitting.value = false;
  }
};

// Toast notification
const showToast = (message, type = 'info') => {
  const toast = document.createElement('div');
  toast.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-md shadow-lg text-white max-w-sm transition-all duration-300 transform translate-x-full`;
  
  if (type === 'success') {
    toast.className += ' bg-green-500';
  } else if (type === 'error') {
    toast.className += ' bg-red-500';
  } else {
    toast.className += ' bg-blue-500';
  }
  
  toast.innerHTML = `
    <div class="flex items-start justify-between">
      <span class="text-sm">${message}</span>
      <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </button>
    </div>
  `;
  
  document.body.appendChild(toast);
  
  setTimeout(() => {
    toast.classList.remove('translate-x-full');
  }, 100);
  
  setTimeout(() => {
    toast.classList.add('translate-x-full');
    setTimeout(() => {
      if (toast.parentElement) {
        toast.remove();
      }
    }, 300);
  }, 5000);
};

onMounted(() => {
  loadCompanyInfo();
});
</script>
