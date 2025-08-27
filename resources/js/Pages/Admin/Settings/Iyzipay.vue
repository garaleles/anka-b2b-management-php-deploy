<template>
  <AdminLayout>
    <div class="min-h-screen bg-gray-50 py-8">
      <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
          <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
              <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Iyzipay Ayarları
              </h2>
              <p class="mt-1 text-sm text-gray-500">
                Ödeme sistemi yapılandırmalarını yönetin
              </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
              <button
                @click="showCreateForm = true"
                class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Yeni Konfigürasyon
              </button>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- Configurations List -->
        <div v-else class="space-y-6">
          <div v-for="config in configs" :key="config.id" class="bg-white shadow rounded-lg">
            <div class="px-6 py-4">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                  <div class="flex-shrink-0">
                    <div :class="config.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" 
                         class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                      <div :class="config.is_active ? 'bg-green-400' : 'bg-gray-400'" class="w-2 h-2 rounded-full mr-1.5"></div>
                      {{ config.is_active ? 'Aktif' : 'Pasif' }}
                    </div>
                  </div>
                  <div>
                    <h3 class="text-lg font-medium text-gray-900">{{ config.name }}</h3>
                    <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500">
                      <span>{{ config.is_test_mode ? 'Test Modu' : 'Canlı Mod' }}</span>
                      <span>•</span>
                      <span>{{ config.currency }}</span>
                      <span>•</span>
                      <span>{{ config.installment }} Taksit</span>
                      <span v-if="config.masked_api_key">•</span>
                      <span v-if="config.masked_api_key" class="font-mono">{{ config.masked_api_key }}</span>
                    </div>
                  </div>
                </div>
                <div class="flex items-center space-x-2">
                  <button
                    v-if="!config.is_active"
                    @click="setActive(config.id)"
                    :disabled="processing"
                    class="inline-flex items-center px-3 py-1.5 border border-green-300 text-xs font-medium rounded text-green-700 bg-green-50 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50"
                  >
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Aktif Et
                  </button>
                  
                  <button
                    @click="editConfig(config)"
                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Düzenle
                  </button>
                  
                  <button
                    v-if="!config.is_active"
                    @click="deleteConfig(config.id)"
                    :disabled="processing"
                    class="inline-flex items-center px-3 py-1.5 border border-red-300 text-xs font-medium rounded text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
                  >
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Sil
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="!configs || configs.length === 0" class="bg-white rounded-lg shadow-sm border-2 border-dashed border-gray-300 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Iyzipay konfigürasyonu bulunamadı</h3>
            <p class="mt-1 text-sm text-gray-500">İlk ödeme sistemi konfigürasyonunuzu oluşturmak için başlayın.</p>
            <div class="mt-6">
              <button
                @click="showCreateForm = true"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Yeni Konfigürasyon Ekle
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Form Modal -->
    <div v-if="showCreateForm || showEditForm" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <!-- Modal Header -->
          <div class="flex items-center justify-between pb-4 border-b">
            <h3 class="text-lg font-medium text-gray-900">
              {{ editingConfig ? 'Konfigürasyonu Düzenle' : 'Yeni Konfigürasyon Ekle' }}
            </h3>
            <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Modal Body -->
          <form @submit.prevent="saveConfig" class="space-y-6 mt-6">
            <!-- Basic Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Konfigürasyon Adı</label>
                <input
                  v-model="form.name"
                  type="text"
                  id="name"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="Ör: Prod Iyzipay Config"
                />
              </div>
              <div>
                <label for="currency" class="block text-sm font-medium text-gray-700">Para Birimi</label>
                <select
                  v-model="form.currency"
                  id="currency"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                >
                  <option value="TRY">TRY - Türk Lirası</option>
                  <option value="USD">USD - Amerikan Doları</option>
                  <option value="EUR">EUR - Euro</option>
                </select>
              </div>
            </div>

            <!-- API Credentials -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div>
                <label for="api_key" class="block text-sm font-medium text-gray-700">API Key</label>
                <div class="mt-1 relative">
                  <input
                    v-model="form.api_key"
                    :type="showApiKey ? 'text' : 'password'"
                    id="api_key"
                    required
                    class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm pr-10"
                    :placeholder="editingConfig ? 'Mevcut API Key...' : 'API Key girin...'"
                  />
                  <button
                    type="button"
                    @click="showApiKey = !showApiKey"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <svg v-if="showApiKey" class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464a.5.5 0 00-.707 0l-.707.707M9.878 9.878v0M15.12 15.12l.707-.707a.5.5 0 00.707 0l.707.707M15.12 15.12v0" />
                    </svg>
                    <svg v-else class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                </div>
              </div>
              <div>
                <label for="secret_key" class="block text-sm font-medium text-gray-700">Secret Key</label>
                <div class="mt-1 relative">
                  <input
                    v-model="form.secret_key"
                    :type="showSecretKey ? 'text' : 'password'"
                    id="secret_key"
                    required
                    class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm pr-10"
                    placeholder="Secret Key girin..."
                  />
                  <button
                    type="button"
                    @click="showSecretKey = !showSecretKey"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <svg v-if="showSecretKey" class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464a.5.5 0 00-.707 0l-.707.707M9.878 9.878v0M15.12 15.12l.707-.707a.5.5 0 00.707 0l.707.707M15.12 15.12v0" />
                    </svg>
                    <svg v-else class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Configuration Settings -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
              <div>
                <label for="base_url" class="block text-sm font-medium text-gray-700">Base URL</label>
                <input
                  v-model="form.base_url"
                  type="url"
                  id="base_url"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="https://sandbox-api.iyzipay.com"
                />
              </div>
              <div>
                <label for="installment" class="block text-sm font-medium text-gray-700">Maksimum Taksit</label>
                <select
                  v-model="form.installment"
                  id="installment"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                >
                  <option v-for="n in 12" :key="n" :value="n">{{ n }} Taksit</option>
                </select>
              </div>
              <div class="flex items-center space-x-6 pt-6">
                <div class="flex items-center">
                  <input
                    v-model="form.is_test_mode"
                    id="is_test_mode"
                    type="checkbox"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label for="is_test_mode" class="ml-2 block text-sm text-gray-900">Test Modu</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="form.is_active"
                    id="is_active"
                    type="checkbox"
                    :disabled="editingConfig && form.is_active && !canDeactivate"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded disabled:opacity-50"
                  />
                  <label for="is_active" class="ml-2 block text-sm text-gray-900">
                    Aktif
                    <span v-if="editingConfig && form.is_active && !canDeactivate" class="text-xs text-gray-500 block">
                      (Son aktif konfigürasyon deaktif edilemez)
                    </span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Installment Options -->
            <div>
              <div class="flex items-center justify-between mb-4">
                <label class="block text-sm font-medium text-gray-700">Taksit Seçenekleri</label>
                <button
                  type="button"
                  @click="addInstallmentOption"
                  class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50"
                >
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                  Ekle
                </button>
              </div>
              <div v-if="form.installment_options.length > 0" class="space-y-3">
                <div
                  v-for="(option, index) in form.installment_options"
                  :key="index"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border border-gray-200 rounded-lg bg-gray-50"
                >
                  <div>
                    <label class="block text-xs font-medium text-gray-700">Taksit Sayısı</label>
                    <select
                      v-model="option.count"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                    >
                      <option v-for="n in 12" :key="n" :value="n">{{ n }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-700">Min. Tutar</label>
                    <input
                      v-model="option.min_amount"
                      type="number"
                      step="0.01"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-700">Max. Tutar</label>
                    <input
                      v-model="option.max_amount"
                      type="number"
                      step="0.01"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                    />
                  </div>
                  <div class="flex items-end">
                    <button
                      type="button"
                      @click="removeInstallmentOption(index)"
                      class="inline-flex items-center px-3 py-2 border border-red-300 text-xs font-medium rounded text-red-700 bg-red-50 hover:bg-red-100"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
              <div v-else class="text-sm text-gray-500 text-center py-4 border-2 border-dashed border-gray-300 rounded-lg">
                Henüz taksit seçeneği eklenmemiş
              </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t">
              <button
                type="button"
                @click="closeForm"
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                İptal
              </button>
              <button
                type="submit"
                :disabled="saving"
                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
              >
                {{ saving ? 'Kaydediliyor...' : (editingConfig ? 'Güncelle' : 'Kaydet') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import axios from 'axios';

// Reactive Data
const loading = ref(true);
const processing = ref(false);
const configs = ref([]);
const showCreateForm = ref(false);
const showEditForm = ref(false);
const editingConfig = ref(null);
const saving = ref(false);
const showApiKey = ref(false);
const showSecretKey = ref(false);

// Computed
const activeConfigsCount = computed(() => {
  return configs.value.filter(config => config.is_active).length;
});

const canDeactivate = computed(() => {
  return activeConfigsCount.value > 1;
});

// Form data
const form = reactive({
  name: '',
  api_key: '',
  secret_key: '',
  base_url: 'https://sandbox-api.iyzipay.com',
  installment: 1,
  is_test_mode: true,
  currency: 'TRY',
  is_active: false,
  installment_options: [],
});

// Toast function
const showToast = (message, type = 'success') => {
  const toast = document.createElement('div');
  toast.className = `fixed top-4 right-4 z-50 p-4 rounded-md text-white ${type === 'success' ? 'bg-green-600' : 'bg-red-600'}`;
  toast.textContent = message;
  document.body.appendChild(toast);
  
  setTimeout(() => {
    toast.remove();
  }, 3000);
};

// Methods
const loadConfigs = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/iyzipay/configs', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });
    configs.value = response.data;
  } catch (error) {
    console.error('Error loading configs:', error);
    showToast('Konfigürasyonlar yüklenirken hata oluştu!', 'error');
  } finally {
    loading.value = false;
  }
};

const closeForm = () => {
  showCreateForm.value = false;
  showEditForm.value = false;
  editingConfig.value = null;
  showApiKey.value = false;
  showSecretKey.value = false;
  resetForm();
};

const resetForm = () => {
  Object.assign(form, {
    name: '',
    api_key: '',
    secret_key: '',
    base_url: 'https://sandbox-api.iyzipay.com',
    installment: 1,
    is_test_mode: true,
    currency: 'TRY',
    is_active: false,
    installment_options: [],
  });
};

const editConfig = async (config) => {
  try {
    // Decrypt edilmiş veriyi almak için özel endpoint kullan
    const response = await axios.get(`/api/iyzipay/configs/${config.id}/for-edit`);
    const decryptedConfig = response.data.data;
    
    editingConfig.value = config;
    showEditForm.value = true;
    Object.assign(form, {
      ...decryptedConfig,
      api_key: decryptedConfig.api_key || '',
      secret_key: decryptedConfig.secret_key || '',
    });
  } catch (error) {
    console.error('Config yüklenirken hata:', error);
    // Fallback olarak mevcut config'i kullan
    editingConfig.value = config;
    showEditForm.value = true;
    Object.assign(form, {
      ...config,
      api_key: config.api_key || '',
      secret_key: config.secret_key || '',
    });
  }
};

const saveConfig = async () => {
  if (saving.value) return;
  
  saving.value = true;
  
  try {
    let response;
    
    if (editingConfig.value) {
      // Update existing config
      response = await axios.put(`/api/iyzipay/configs/${editingConfig.value.id}`, form, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });
    } else {
      // Create new config
      response = await axios.post('/api/iyzipay/configs', form, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });
    }

    if (response.data && response.data.success !== false) {
      showToast(editingConfig.value ? 'Konfigürasyon başarıyla güncellendi!' : 'Konfigürasyon başarıyla oluşturuldu!');
      closeForm();
      await loadConfigs();
    } else {
      showToast(response.data.message || 'Kaydetme sırasında hata oluştu!', 'error');
    }
  } catch (error) {
    console.error('Error saving config:', error);
    if (error.response && error.response.data) {
      if (error.response.data.error) {
        showToast(error.response.data.error, 'error');
      } else if (error.response.data.errors) {
        const errors = Object.values(error.response.data.errors).flat();
        showToast(errors.join(', '), 'error');
      } else {
        showToast('Kaydetme sırasında hata oluştu!', 'error');
      }
    } else {
      showToast('Kaydetme sırasında hata oluştu!', 'error');
    }
  } finally {
    saving.value = false;
  }
};

const setActive = async (configId) => {
  if (processing.value) return;
  
  processing.value = true;
  
  try {
    const response = await axios.patch(`/api/iyzipay/configs/${configId}/set-active`, {}, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (response.data && response.data.success !== false) {
      showToast('Konfigürasyon aktif edildi!');
      await loadConfigs();
    } else {
      showToast(response.data.message || 'Aktif etme sırasında hata oluştu!', 'error');
    }
  } catch (error) {
    console.error('Error setting active:', error);
    showToast('Aktif etme sırasında hata oluştu!', 'error');
  } finally {
    processing.value = false;
  }
};

const deleteConfig = async (configId) => {
  if (processing.value) return;
  
  if (!confirm('Bu konfigürasyonu silmek istediğinizden emin misiniz?')) {
    return;
  }
  
  processing.value = true;
  
  try {
    const response = await axios.delete(`/api/iyzipay/configs/${configId}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (response.data && response.data.success !== false) {
      showToast('Konfigürasyon başarıyla silindi!');
      await loadConfigs();
    } else {
      showToast(response.data.message || 'Silme sırasında hata oluştu!', 'error');
    }
  } catch (error) {
    console.error('Error deleting config:', error);
    showToast('Silme sırasında hata oluştu!', 'error');
  } finally {
    processing.value = false;
  }
};

const addInstallmentOption = () => {
  form.installment_options.push({
    count: 2,
    min_amount: 100,
    max_amount: 10000,
  });
};

const removeInstallmentOption = (index) => {
  form.installment_options.splice(index, 1);
};

// Load configs on mount
onMounted(() => {
  loadConfigs();
});
</script>
