<template>
  <AdminLayout>
    <div class="w-full max-w-none">
      <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900">E-posta Ayarları</h1>
          <p class="mt-2 text-gray-600">SMTP e-posta konfigürasyonlarını yönetin</p>
        </div>

        <!-- Action Buttons -->
        <div class="mb-6 flex flex-col sm:flex-row gap-3">
          <button
            @click="showCreateForm = true"
            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Yeni Konfigürasyon Ekle
          </button>
          
          <button
            @click="loadConfigs"
            :disabled="loading"
            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50"
          >
            <svg class="w-4 h-4 mr-2" :class="{ 'animate-spin': loading }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Yenile
          </button>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- Email Configurations List -->
        <div v-else class="grid gap-6">
          <div
            v-for="config in configs"
            :key="config.id"
            class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden"
          >
            <div class="p-6">
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <!-- Header -->
                  <div class="flex items-center space-x-3 mb-4">
                    <div :class="config.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" class="px-3 py-1 rounded-full text-xs font-medium">
                      {{ config.is_active ? 'Aktif' : 'Pasif' }}
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">{{ config.host }}:{{ config.port }}</h3>
                  </div>

                  <!-- Config Details -->
                  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-600">SMTP Sunucu</label>
                      <p class="text-sm text-gray-900">{{ config.host }}</p>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-600">Port</label>
                      <p class="text-sm text-gray-900">{{ config.port }}</p>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-600">Güvenlik</label>
                      <p class="text-sm text-gray-900">{{ config.secure ? 'SSL' : 'TLS' }}</p>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-600">Kullanıcı Adı</label>
                      <p class="text-sm text-gray-900">{{ config.user }}</p>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-600">Gönderici Adı</label>
                      <p class="text-sm text-gray-900">{{ config.from_name }}</p>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-600">Gönderici E-posta</label>
                      <p class="text-sm text-gray-900">{{ config.from_address }}</p>
                    </div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col space-y-2 ml-4">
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
                    @click="testConnection(config.id)"
                    :disabled="processing"
                    class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-xs font-medium rounded text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                  >
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Test Et
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Empty State -->
          <div v-if="!configs || configs.length === 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">E-posta konfigürasyonu bulunamadı</h3>
            <p class="mt-1 text-sm text-gray-500">İlk e-posta konfigürasyonunuzu oluşturmak için başlayın.</p>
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
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">
              {{ editingConfig ? 'E-posta Konfigürasyonunu Düzenle' : 'Yeni E-posta Konfigürasyonu' }}
            </h3>
            <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form @submit.prevent="saveConfig" class="space-y-6">
            <!-- Name -->
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700">Konfigürasyon Adı</label>
              <input
                v-model="form.name"
                type="text"
                id="name"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                placeholder="Örn: Gmail SMTP"
              />
            </div>

            <!-- SMTP Settings -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="host" class="block text-sm font-medium text-gray-700">SMTP Host</label>
                <input
                  v-model="form.host"
                  type="text"
                  id="host"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="smtp.gmail.com"
                />
              </div>
              <div>
                <label for="port" class="block text-sm font-medium text-gray-700">Port</label>
                <input
                  v-model="form.port"
                  type="number"
                  id="port"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="587"
                />
              </div>
            </div>

            <!-- Authentication -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="user" class="block text-sm font-medium text-gray-700">Kullanıcı Adı</label>
                <input
                  v-model="form.user"
                  type="text"
                  id="user"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="email@example.com"
                />
              </div>
              <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Şifre</label>
                <div class="mt-1 relative">
                  <input
                    v-model="form.password"
                    :type="showPassword ? 'text' : 'password'"
                    id="password"
                    required
                    class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm pr-10"
                    placeholder="••••••••"
                  />
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <svg v-if="showPassword" class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

            <!-- From Settings -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="from_address" class="block text-sm font-medium text-gray-700">Gönderen E-posta</label>
                <input
                  v-model="form.from_address"
                  type="email"
                  id="from_address"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="noreply@example.com"
                />
              </div>
              <div>
                <label for="from_name" class="block text-sm font-medium text-gray-700">Gönderen İsim</label>
                <input
                  v-model="form.from_name"
                  type="text"
                  id="from_name"
                  required
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  placeholder="Şirket Adı"
                />
              </div>
            </div>

            <!-- Security Settings -->
            <div class="flex items-center">
              <input
                v-model="form.secure"
                type="checkbox"
                id="secure"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label for="secure" class="ml-2 block text-sm text-gray-900">
                SSL/TLS Güvenli Bağlantı Kullan
              </label>
            </div>

            <!-- Active Setting -->
            <div class="flex items-center">
              <input
                v-model="form.is_active"
                type="checkbox"
                id="is_active"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label for="is_active" class="ml-2 block text-sm text-gray-900">
                Bu konfigürasyonu aktif yap
              </label>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-4">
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
import { ref, reactive, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import axios from 'axios';

// Reactive Data
const loading = ref(true);
const processing = ref(false);
const configs = ref([]);
const showCreateForm = ref(false);
const editingConfig = ref(null);
const showPassword = ref(false);

// Form data
const form = reactive({
  name: '',
  host: '',
  port: 587,
  secure: false,
  user: '',
  password: '',
  from_name: '',
  from_address: '',
  frontend_url: '',
  admin_notification_email: '',
  is_active: false,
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
    const response = await axios.get('/email-configs', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      }
    });
    
    if (response.data && response.data.success) {
      configs.value = response.data.data || [];
    } else {
      showToast('E-posta konfigürasyonları yüklenirken hata oluştu', 'error');
    }
  } catch (error) {
    console.error('Error loading configs:', error);
    showToast('E-posta konfigürasyonları yüklenirken hata oluştu', 'error');
  } finally {
    loading.value = false;
  }
};

// Form methods
const showEditForm = ref(false);
const saving = ref(false);

const closeForm = () => {
  showCreateForm.value = false;
  showEditForm.value = false;
  editingConfig.value = null;
  showPassword.value = false;
  resetForm();
};

const resetForm = () => {
  Object.assign(form, {
    name: '',
    host: '',
    port: 587,
    secure: false,
    user: '',
    password: '',
    from_name: '',
    from_address: '',
    frontend_url: '',
    admin_notification_email: '',
    is_active: false,
  });
};

const editConfig = async (config) => {
  editingConfig.value = config;
  showEditForm.value = true;
  
  // Form'u config ile doldur ama şifreyi boş bırak
  Object.assign(form, {
    ...config,
    password: '', // Don't populate password for security
  });
  
  // Şifreyi ayrı olarak çek
  try {
    const response = await axios.get(`/email-configs/${config.id}/password`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });
    
    if (response.data && response.data.success) {
      form.password = response.data.password;
    }
  } catch (error) {
    console.error('Error fetching password:', error);
    // Şifre alınamazsa boş bırak
  }
};

const saveConfig = async () => {
  if (saving.value) return;
  
  saving.value = true;
  
  try {
    let response;
    
    if (editingConfig.value) {
      // Update existing config
      response = await axios.put(`/email-configs/${editingConfig.value.id}`, form, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });
    } else {
      // Create new config
      response = await axios.post('/email-configs', form, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });
    }

    if (response.data && response.data.success) {
      showToast(response.data.message || 'Konfigürasyon başarıyla kaydedildi!');
      closeForm();
      await loadConfigs();
    } else {
      showToast(response.data.message || 'Kaydetme sırasında hata oluştu!', 'error');
    }
  } catch (error) {
    console.error('Error saving config:', error);
    if (error.response && error.response.data && error.response.data.errors) {
      const errors = Object.values(error.response.data.errors).flat();
      showToast(errors.join(', '), 'error');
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
    const response = await axios.patch(`/email-configs/${configId}/set-active`, {}, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (response.data && response.data.success) {
      showToast(response.data.message || 'Konfigürasyon aktif edildi!');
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

const testConnection = async (configId) => {
  if (processing.value) return;
  
  processing.value = true;
  
  try {
    const response = await axios.post(`/email-configs/${configId}/test-connection`, {}, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (response.data && response.data.success) {
      showToast(response.data.message || 'Bağlantı testi başarılı!');
    } else {
      showToast(response.data.message || 'Bağlantı testi başarısız!', 'error');
    }
  } catch (error) {
    console.error('Error testing connection:', error);
    showToast('Bağlantı testi sırasında hata oluştu!', 'error');
  } finally {
    processing.value = false;
  }
};

// Lifecycle
onMounted(async () => {
  await loadConfigs();
});
</script>
