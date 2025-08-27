<template>
  <AdminLayout>
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0 flex-1">
              <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Profilim
              </h1>
              <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
                <div class="mt-2 flex items-center text-sm text-gray-500">
                  <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  Admin hesap bilgilerinizi buradan yönetebilirsiniz.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Profile Picture Card -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Profil Fotoğrafı</h3>
              
              <div class="flex flex-col items-center">
                <!-- Current Profile Picture -->
                <div class="relative mb-4">
                  <div v-if="props.user?.profile_pic_url" class="relative">
                    <img 
                      :src="props.user.profile_pic_url" 
                      :alt="props.user.full_name"
                      class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-lg"
                    >
                    <button
                      @click="confirmRemovePicture"
                      class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-1.5 shadow-md transition-colors"
                      title="Fotoğrafı Kaldır"
                    >
                      <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                      </svg>
                    </button>
                  </div>
                  <div v-else class="h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center">
                    <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                </div>

                <!-- Upload Button -->
                <label class="w-full">
                  <input
                    ref="fileInput"
                    type="file"
                    accept="image/*"
                    @change="handleFileSelect"
                    class="hidden"
                  >
                  <div class="w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-md cursor-pointer transition-colors">
                    <svg class="inline h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Fotoğraf Seç
                  </div>
                </label>
                
                <p class="text-xs text-gray-500 mt-2 text-center">
                  JPEG, PNG, JPG, GIF formatları desteklenir.<br>
                  Maksimum dosya boyutu: 2MB
                </p>
              </div>
            </div>
          </div>

          <!-- Profile Information & Password -->
          <div class="lg:col-span-2 space-y-8">
            <!-- Profile Information Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Profil Bilgileri</h3>
                <span :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  props.user?.type === 'corporate' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'
                ]">
                  {{ props.user?.type === 'corporate' ? 'Kurumsal' : 'Bireysel' }}
                </span>
              </div>

              <form @submit.prevent="updateProfile" class="space-y-6">
                <!-- Name & Lastname -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                      Ad <span class="text-red-500">*</span>
                    </label>
                    <input
                      id="name"
                      v-model="profileForm.name"
                      type="text"
                      required
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-300': profileForm.errors.name }"
                    >
                    <p v-if="profileForm.errors.name" class="mt-1 text-sm text-red-600">
                      {{ profileForm.errors.name }}
                    </p>
                  </div>

                  <div>
                    <label for="lastname" class="block text-sm font-medium text-gray-700 mb-2">
                      Soyad <span class="text-red-500">*</span>
                    </label>
                    <input
                      id="lastname"
                      v-model="profileForm.lastname"
                      type="text"
                      required
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-300': profileForm.errors.lastname }"
                    >
                    <p v-if="profileForm.errors.lastname" class="mt-1 text-sm text-red-600">
                      {{ profileForm.errors.lastname }}
                    </p>
                  </div>
                </div>

                <!-- Email -->
                <div>
                  <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    E-posta <span class="text-red-500">*</span>
                  </label>
                  <input
                    id="email"
                    v-model="profileForm.email"
                    type="email"
                    required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-300': profileForm.errors.email }"
                  >
                  <p v-if="profileForm.errors.email" class="mt-1 text-sm text-red-600">
                    {{ profileForm.errors.email }}
                  </p>
                </div>

                <!-- Phone -->
                <div>
                  <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Telefon
                  </label>
                  <input
                    id="phone"
                    v-model="profileForm.phone"
                    type="tel"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-300': profileForm.errors.phone }"
                  >
                  <p v-if="profileForm.errors.phone" class="mt-1 text-sm text-red-600">
                    {{ profileForm.errors.phone }}
                  </p>
                </div>

                <!-- Account Type -->
                <div>
                  <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                    Hesap Türü <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="type"
                    v-model="profileForm.type"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    :class="{ 'border-red-300': profileForm.errors.type }"
                  >
                    <option value="individual">Bireysel</option>
                    <option value="corporate">Kurumsal</option>
                  </select>
                  <p v-if="profileForm.errors.type" class="mt-1 text-sm text-red-600">
                    {{ profileForm.errors.type }}
                  </p>
                </div>

                <!-- Corporate Fields (only show if type is corporate) -->
                <div v-if="profileForm.type === 'corporate'" class="space-y-6 p-4 bg-blue-50 rounded-lg">
                  <h4 class="text-md font-medium text-blue-900">Kurumsal Bilgiler</h4>
                  
                  <div>
                    <label for="companyname" class="block text-sm font-medium text-gray-700 mb-2">
                      Şirket Adı
                    </label>
                    <input
                      id="companyname"
                      v-model="profileForm.companyname"
                      type="text"
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-300': profileForm.errors.companyname }"
                    >
                    <p v-if="profileForm.errors.companyname" class="mt-1 text-sm text-red-600">
                      {{ profileForm.errors.companyname }}
                    </p>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                      <label for="taxoffice" class="block text-sm font-medium text-gray-700 mb-2">
                        Vergi Dairesi
                      </label>
                      <input
                        id="taxoffice"
                        v-model="profileForm.taxoffice"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-300': profileForm.errors.taxoffice }"
                      >
                      <p v-if="profileForm.errors.taxoffice" class="mt-1 text-sm text-red-600">
                        {{ profileForm.errors.taxoffice }}
                      </p>
                    </div>

                    <div>
                      <label for="taxnumber" class="block text-sm font-medium text-gray-700 mb-2">
                        Vergi Numarası
                      </label>
                      <input
                        id="taxnumber"
                        v-model="profileForm.taxnumber"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-300': profileForm.errors.taxnumber }"
                      >
                      <p v-if="profileForm.errors.taxnumber" class="mt-1 text-sm text-red-600">
                        {{ profileForm.errors.taxnumber }}
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                  <button
                    type="submit"
                    :disabled="profileForm.processing"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                  >
                    <svg v-if="profileForm.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ profileForm.processing ? 'Kaydediliyor...' : 'Profili Güncelle' }}
                  </button>
                </div>
              </form>
            </div>

            <!-- Password Update Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <h3 class="text-lg font-medium text-gray-900 mb-6">Şifre Değiştir</h3>

              <form @submit.prevent="updatePassword" class="space-y-6">
                <!-- Current Password -->
                <div>
                  <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                    Mevcut Şifre <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="current_password"
                      v-model="passwordForm.current_password"
                      :type="showCurrentPassword ? 'text' : 'password'"
                      required
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-10"
                      :class="{ 'border-red-300': passwordForm.errors.current_password }"
                    >
                    <button
                      type="button"
                      @click="showCurrentPassword = !showCurrentPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                    >
                      <svg v-if="showCurrentPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                      <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.current_password" class="mt-1 text-sm text-red-600">
                    {{ passwordForm.errors.current_password }}
                  </p>
                </div>

                <!-- New Password -->
                <div>
                  <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Yeni Şifre <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="password"
                      v-model="passwordForm.password"
                      :type="showNewPassword ? 'text' : 'password'"
                      required
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-10"
                      :class="{ 'border-red-300': passwordForm.errors.password }"
                    >
                    <button
                      type="button"
                      @click="showNewPassword = !showNewPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                    >
                      <svg v-if="showNewPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                      <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.password" class="mt-1 text-sm text-red-600">
                    {{ passwordForm.errors.password }}
                  </p>
                </div>

                <!-- Confirm New Password -->
                <div>
                  <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Yeni Şifre Onayı <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <input
                      id="password_confirmation"
                      v-model="passwordForm.password_confirmation"
                      :type="showConfirmPassword ? 'text' : 'password'"
                      required
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-10"
                      :class="{ 'border-red-300': passwordForm.errors.password_confirmation }"
                    >
                    <button
                      type="button"
                      @click="showConfirmPassword = !showConfirmPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                    >
                      <svg v-if="showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                      <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.password_confirmation" class="mt-1 text-sm text-red-600">
                    {{ passwordForm.errors.password_confirmation }}
                  </p>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                  <button
                    type="submit"
                    :disabled="passwordForm.processing"
                    class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                  >
                    <svg v-if="passwordForm.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ passwordForm.processing ? 'Güncelleniyor...' : 'Şifreyi Güncelle' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="showConfirmModal"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :type="confirmModal.type"
      :confirm-text="confirmModal.confirmText"
      :cancel-text="confirmModal.cancelText"
      :loading="confirmModal.loading"
      @confirm="confirmModal.onConfirm"
      @cancel="cancelConfirm"
    />

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import Toaster from '@/Components/Toaster.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

// Props
const props = defineProps({
  user: Object,
  success: String,
  error: String,
});

// Refs  
const toaster = ref(null);
const fileInput = ref(null);
const showConfirmModal = ref(false);

// Password visibility states
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);

const confirmModal = ref({
  title: '',
  message: '',
  type: 'warning',
  confirmText: 'Evet',
  cancelText: 'Hayır',
  loading: false,
  onConfirm: () => {},
});

// Forms
const profileForm = useForm({
  name: '',
  lastname: '',
  email: '',
  phone: '',
  companyname: '',
  taxoffice: '',
  taxnumber: '',
  type: 'individual',
  profile_pic: null,
});

const passwordForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

// Initialize form with user data
onMounted(() => {
  if (props.user) {
    profileForm.name = props.user.name || '';
    profileForm.lastname = props.user.lastname || '';
    profileForm.email = props.user.email || '';
    profileForm.phone = props.user.phone || '';
    profileForm.companyname = props.user.companyname || '';
    profileForm.taxoffice = props.user.taxoffice || '';
    profileForm.taxnumber = props.user.taxnumber || '';
    profileForm.type = props.user.type || 'individual';
  }

  // Show success/error messages
  if (props.success && toaster) {
    toaster.value?.success(props.success);
  }
  if (props.error && toaster) {
    toaster.value?.error(props.error);
  }
});

// Methods
const updateProfile = async () => {
  try {
    await profileForm.patch(route('admin.profilim.update-profile'), {
      preserveScroll: true,
      onSuccess: (page) => {
        toaster.value?.success('Profil bilgileriniz başarıyla güncellendi');
      },
      onError: (errors) => {
        if (errors.general) {
          toaster.value?.error(errors.general);
        } else {
          toaster.value?.error('Profil güncellenirken bir hata oluştu');
        }
      }
    });
  } catch (error) {
    console.error('Profile update error:', error);
    toaster.value?.error('Profil güncellenirken bir hata oluştu');
  }
};

const updatePassword = () => {
  passwordForm.patch(route('admin.profilim.update-password'), {
    preserveScroll: true,
    onSuccess: () => {
      passwordForm.reset();
      toaster.value?.success('Şifreniz başarıyla güncellendi');
    },
    onError: (errors) => {
      console.error('Password update errors:', errors);
      if (errors.general) {
        toaster.value?.error(errors.general);
      } else {
        toaster.value?.error('Şifre güncellenirken bir hata oluştu');
      }
    },
  });
};

const handleFileSelect = (event) => {
  const file = event.target.files[0];
  if (file) {
    // Validate file
    if (!file.type.startsWith('image/')) {
      toaster.value?.error('Lütfen geçerli bir resim dosyası seçin');
      return;
    }

    if (file.size > 2048 * 1024) { // 2MB
      toaster.value?.error('Dosya boyutu maksimum 2MB olabilir');
      return;
    }

    // Create form data for file upload only
    const uploadForm = useForm({
      profile_pic: file,
    });

    // Submit form automatically with POST method for file upload
    uploadForm.post(route('admin.profilim.upload-picture'), {
      preserveScroll: true,
      onSuccess: () => {
        toaster.value?.success('Profil fotoğrafı başarıyla güncellendi');
        if (fileInput.value) {
          fileInput.value.value = ''; // Clear input
        }
      },
      onError: (errors) => {
        console.error('Profile picture upload errors:', errors);
        toaster.value?.error('Profil fotoğrafı yüklenirken bir hata oluştu');
        if (fileInput.value) {
          fileInput.value.value = ''; // Clear input
        }
      },
      onFinish: () => {
        uploadForm.profile_pic = null; // Reset form
      },
    });
  }
};

const confirmRemovePicture = () => {
  confirmModal.value = {
    title: 'Profil Fotoğrafını Kaldır',
    message: 'Profil fotoğrafınızı kaldırmak istediğinizden emin misiniz? Bu işlem geri alınamaz.',
    type: 'danger',
    confirmText: 'Kaldır',
    cancelText: 'İptal',
    loading: false,
    onConfirm: removePicture,
  };
  showConfirmModal.value = true;
};

const removePicture = () => {
  confirmModal.value.loading = true;
  
  useForm({}).delete(route('admin.profilim.remove-picture'), {
    preserveScroll: true,
    onSuccess: () => {
      showConfirmModal.value = false;
      toaster.value?.success('Profil fotoğrafı başarıyla kaldırıldı');
    },
    onError: (errors) => {
      console.error('Profile picture removal errors:', errors);
      toaster.value?.error('Profil fotoğrafı kaldırılırken bir hata oluştu');
    },
    onFinish: () => {
      confirmModal.value.loading = false;
    },
  });
};

const cancelConfirm = () => {
  if (!confirmModal.value.loading) {
    showConfirmModal.value = false;
  }
};
</script>
