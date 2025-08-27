<template>
  <CustomerLayout>
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Profilim</h1>
      </div>

      <!-- Alerts via Toaster -->
      <Toaster ref="toasterRef" />

      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left: Profile Picture & Basic -->
        <div class="xl:col-span-1">
          <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center gap-4">
              <img
                :src="previewUrl || user.profile_pic_url || placeholderAvatar"
                alt="Profil Fotoğrafı"
                class="h-20 w-20 rounded-full object-cover border"
              />
              <div>
                <p class="font-semibold text-gray-900">{{ user.full_name || (user.name + ' ' + user.lastname) }}</p>
                <p class="text-sm text-gray-500">{{ user.email }}</p>
              </div>
            </div>

            <div class="mt-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">Profil Fotoğrafı</label>
              <input type="file" accept="image/*" @change="onFileChange" class="block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
              <div class="mt-3 flex gap-3">
                <button
                  type="button"
                  class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                  :disabled="uploading"
                  @click="uploadPicture"
                >
                  {{ uploading ? 'Yükleniyor...' : 'Yükle/Güncelle' }}
                </button>
                <button
                  type="button"
                  class="inline-flex items-center rounded-md bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700 disabled:opacity-50"
                  :disabled="removing"
                  @click="showRemoveModal = true"
                >
                  {{ removing ? 'Kaldırılıyor...' : 'Fotoğrafı Kaldır' }}
                </button>
              </div>
            </div>
          </div>
          <!-- Quick Access: Addresses -->
          <div class="mt-6 bg-white shadow rounded-lg p-6">
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-base font-semibold text-gray-900">Adreslerim</h3>
                <p class="mt-1 text-sm text-gray-500">Varsayılan adresiniz ve adres yönetimi.</p>
              </div>
              <svg class="h-6 w-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 12.414m0 0a4 4 0 10-5.657-5.657 4 4 0 005.657 5.657z" />
              </svg>
            </div>

            <!-- Default Address Card -->
            <div class="mt-4">
              <div v-if="defaultAddress" class="rounded-lg border border-gray-200 p-4 bg-gray-50">
                <div class="flex items-start justify-between">
                  <div>
                    <div class="flex items-center gap-2">
                      <h4 class="font-semibold text-gray-900">{{ defaultAddress.address_name || 'Varsayılan Adres' }}</h4>
                      <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700 border border-emerald-200">Varsayılan</span>
                    </div>
                    <p class="mt-1 text-sm text-gray-700">
                      <span v-if="defaultAddress.name || defaultAddress.lastname" class="font-medium">{{ [defaultAddress.name, defaultAddress.lastname].filter(Boolean).join(' ') }}</span>
                      <span v-if="defaultAddress.phone" class="ml-2 text-gray-500">• {{ defaultAddress.phone }}</span>
                    </p>
                    <p class="mt-2 text-sm text-gray-600">
                      {{ [defaultAddress.address, defaultAddress.district, defaultAddress.city, defaultAddress.postal_code].filter(Boolean).join(', ') }}
                    </p>
                  </div>
                </div>
              </div>
              <div v-else class="rounded-lg border border-dashed border-gray-300 p-4 text-sm text-gray-500">
                Henüz varsayılan adres tanımlı değil. Adreslerinizi yöneterek bir adresi varsayılan yapabilirsiniz.
              </div>
            </div>

            <div class="mt-4">
              <Link :href="route('addresses.index')" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Adresleri Yönet
              </Link>
            </div>
          </div>
        </div>

        <!-- Right: Profile Form & Password -->
        <div class="xl:col-span-2 space-y-6">
          <!-- Profile Form -->
          <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Bilgilerim</h2>
            <form @submit.prevent="submitProfile" class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Ad</label>
                  <input v-model="profileForm.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.name" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.name }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Soyad</label>
                  <input v-model="profileForm.lastname" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.lastname" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.lastname }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">E-posta</label>
                  <input v-model="profileForm.email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.email" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.email }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Telefon</label>
                  <input v-model="profileForm.phone" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.phone" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.phone }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Hesap Türü</label>
                  <select v-model="profileForm.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="individual">Bireysel</option>
                    <option value="corporate">Kurumsal</option>
                  </select>
                  <p v-if="profileForm.errors.type" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.type }}</p>
                </div>
                <div v-if="profileForm.type === 'corporate'">
                  <label class="block text-sm font-medium text-gray-700">Şirket Adı</label>
                  <input v-model="profileForm.companyname" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.companyname" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.companyname }}</p>
                </div>
                <div v-if="profileForm.type === 'corporate'">
                  <label class="block text-sm font-medium text-gray-700">Vergi Dairesi</label>
                  <input v-model="profileForm.taxoffice" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.taxoffice" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.taxoffice }}</p>
                </div>
                <div v-if="profileForm.type === 'corporate'">
                  <label class="block text-sm font-medium text-gray-700">Vergi No</label>
                  <input v-model="profileForm.taxnumber" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                  <p v-if="profileForm.errors.taxnumber" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.taxnumber }}</p>
                </div>
              </div>

              <div class="pt-2">
                <button
                  type="submit"
                  class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                  :disabled="profileForm.processing"
                >
                  {{ profileForm.processing ? 'Kaydediliyor...' : 'Kaydet' }}
                </button>
              </div>
            </form>
          </div>

          <!-- Password Form -->
          <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Şifre Güncelle</h2>
            <form @submit.prevent="submitPassword" class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Mevcut Şifre</label>
                  <div class="mt-1 relative">
                    <input
                      v-model="passwordForm.current_password"
                      :type="showCurrentPassword ? 'text' : 'password'"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pr-10"
                    />
                    <button
                      type="button"
                      class="absolute inset-y-0 right-0 px-2 flex items-center text-gray-500 hover:text-gray-700"
                      @click="showCurrentPassword = !showCurrentPassword"
                      :aria-pressed="showCurrentPassword.toString()"
                      :aria-label="showCurrentPassword ? 'Şifreyi gizle' : 'Şifreyi göster'"
                    >
                      <svg v-if="showCurrentPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path d="M3.53 2.47a.75.75 0 0 0-1.06 1.06l18 18a.75.75 0 1 0 1.06-1.06l-3.201-3.2a12.77 12.77 0 0 0 3.43-4.77.75.75 0 0 0 0-.52C19.613 6.043 15.2 3.25 12 3.25a8.7 8.7 0 0 0-4.6 1.31L3.53 2.47Zm8.904 9.964 2.132 2.132A3.75 3.75 0 0 1 8.43 10.5a3.75 3.75 0 0 1 4.004 1.934ZM12 6.25c2.58 0 6.34 2.23 8.46 6.25-.59 1.09-1.36 2.11-2.28 3.01l-1.11-1.11a5.25 5.25 0 0 0-7.67-7.05l-1.2-1.2A7.2 7.2 0 0 1 12 6.25Z"/>
                        <path d="M14.53 16.06 12.75 14.28c-.23.12-.49.2-.75.22a3 3 0 0 1-2.5-4.65l-1.2-1.2A5.25 5.25 0 0 0 15 15c-.14.39-.3.76-.47 1.1Z"/>
                      </svg>
                      <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.current_password" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.current_password }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Yeni Şifre</label>
                  <div class="mt-1 relative">
                    <input
                      v-model="passwordForm.password"
                      :type="showNewPassword ? 'text' : 'password'"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pr-10"
                    />
                    <button
                      type="button"
                      class="absolute inset-y-0 right-0 px-2 flex items-center text-gray-500 hover:text-gray-700"
                      @click="showNewPassword = !showNewPassword"
                      :aria-pressed="showNewPassword.toString()"
                      :aria-label="showNewPassword ? 'Şifreyi gizle' : 'Şifreyi göster'"
                    >
                      <svg v-if="showNewPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path d="M3.53 2.47a.75.75 0 0 0-1.06 1.06l18 18a.75.75 0 1 0 1.06-1.06l-3.201-3.2a12.77 12.77 0 0 0 3.43-4.77.75.75 0 0 0 0-.52C19.613 6.043 15.2 3.25 12 3.25a8.7 8.7 0 0 0-4.6 1.31L3.53 2.47Zm8.904 9.964 2.132 2.132A3.75 3.75 0 0 1 8.43 10.5a3.75 3.75 0 0 1 4.004 1.934ZM12 6.25c2.58 0 6.34 2.23 8.46 6.25-.59 1.09-1.36 2.11-2.28 3.01l-1.11-1.11a5.25 5.25 0 0 0-7.67-7.05l-1.2-1.2A7.2 7.2 0 0 1 12 6.25Z"/>
                        <path d="M14.53 16.06 12.75 14.28c-.23.12-.49.2-.75.22a3 3 0 0 1-2.5-4.65l-1.2-1.2A5.25 5.25 0 0 0 15 15c-.14.39-.3.76-.47 1.1Z"/>
                      </svg>
                      <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.password" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.password }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Yeni Şifre (Tekrar)</label>
                  <div class="mt-1 relative">
                    <input
                      v-model="passwordForm.password_confirmation"
                      :type="showConfirmPassword ? 'text' : 'password'"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pr-10"
                    />
                    <button
                      type="button"
                      class="absolute inset-y-0 right-0 px-2 flex items-center text-gray-500 hover:text-gray-700"
                      @click="showConfirmPassword = !showConfirmPassword"
                      :aria-pressed="showConfirmPassword.toString()"
                      :aria-label="showConfirmPassword ? 'Şifreyi gizle' : 'Şifreyi göster'"
                    >
                      <svg v-if="showConfirmPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path d="M3.53 2.47a.75.75 0 0 0-1.06 1.06l18 18a.75.75 0 1 0 1.06-1.06l-3.201-3.2a12.77 12.77 0 0 0 3.43-4.77.75.75 0 0 0 0-.52C19.613 6.043 15.2 3.25 12 3.25a8.7 8.7 0 0 0-4.6 1.31L3.53 2.47Zm8.904 9.964 2.132 2.132A3.75 3.75 0 0 1 8.43 10.5a3.75 3.75 0 0 1 4.004 1.934ZM12 6.25c2.58 0 6.34 2.23 8.46 6.25-.59 1.09-1.36 2.11-2.28 3.01l-1.11-1.11a5.25 5.25 0 0 0-7.67-7.05l-1.2-1.2A7.2 7.2 0 0 1 12 6.25Z"/>
                        <path d="M14.53 16.06 12.75 14.28c-.23.12-.49.2-.75.22a3 3 0 0 1-2.5-4.65l-1.2-1.2A5.25 5.25 0 0 0 15 15c-.14.39-.3.76-.47 1.1Z"/>
                      </svg>
                      <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                      </svg>
                    </button>
                  </div>
                  <p v-if="passwordForm.errors.password_confirmation" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.password_confirmation }}</p>
                </div>
              </div>

              <div class="pt-2">
                <button
                  type="submit"
                  class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                  :disabled="passwordForm.processing"
                >
                  {{ passwordForm.processing ? 'Güncelleniyor...' : 'Şifreyi Güncelle' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Confirm Remove Picture Modal -->
      <ConfirmModal
        :show="showRemoveModal"
        title="Profil Fotoğrafını Kaldır"
        message="Profil fotoğrafınızı kaldırmak istediğinize emin misiniz?"
        type="danger"
        confirmText="Evet, kaldır"
        cancelText="Vazgeç"
        :loading="removing"
        @confirm="removePicture"
        @cancel="() => (showRemoveModal = false)"
        @close="() => (showRemoveModal = false)"
      />
    </div>
  </CustomerLayout>
  </template>

<script setup>
import { ref, computed } from 'vue';
import { useForm, usePage, router, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Toaster from '@/Components/Toaster.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const page = usePage();
const user = computed(() => page.props.user);
const initialSuccess = computed(() => page.props.success);
const initialError = computed(() => page.props.error);
const defaultAddress = computed(() => page.props.defaultAddress || null);

const toasterRef = ref(null);
const showRemoveModal = ref(false);
const selectedFile = ref(null);
const previewUrl = ref(null);
const uploading = ref(false);
const removing = ref(false);
// Password visibility toggles
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);

const placeholderAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent((user.value?.name || '') + ' ' + (user.value?.lastname || '')) + '&background=E0E7FF&color=3730A3&size=128';

// Profile form
const profileForm = useForm({
  name: user.value?.name || '',
  lastname: user.value?.lastname || '',
  email: user.value?.email || '',
  phone: user.value?.phone || '',
  companyname: user.value?.companyname || '',
  taxoffice: user.value?.taxoffice || '',
  taxnumber: user.value?.taxnumber || '',
  type: user.value?.type || 'individual',
  profile_pic: null,
});

// Password form
const passwordForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

function onFileChange(e) {
  const file = e.target.files?.[0];
  selectedFile.value = file || null;
  // Revoke previous URL if exists
  if (previewUrl.value) {
    try { URL.revokeObjectURL(previewUrl.value); } catch (_) {}
    previewUrl.value = null;
  }
  if (file) {
    previewUrl.value = URL.createObjectURL(file);
  }
  // Notify navbars for live preview override
  window.dispatchEvent(new CustomEvent('avatar:preview', { detail: { url: previewUrl.value } }));
}

function notifyFromSession() {
  if (initialSuccess.value && toasterRef.value) toasterRef.value.success(initialSuccess.value);
  if (initialError.value && toasterRef.value) toasterRef.value.error(initialError.value);
}

function submitProfile() {
  // Include file if selected (will be handled on separate upload too)
  if (selectedFile.value) profileForm.profile_pic = selectedFile.value;
  // Use POST + _method=patch with transform to guarantee _method is sent in FormData
  profileForm.transform((data) => ({ ...data, _method: 'patch' }))
    .post(route('customer.profilim.update-profile'), {
    preserveScroll: true,
    forceFormData: true,
    onSuccess: () => {
      toasterRef.value?.success('Profil bilgileriniz güncellendi.');
      // Clear any selected file and temporary preview
      selectedFile.value = null;
      if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (_) {}
        previewUrl.value = null;
      }
      // Notify navbars to remove temporary override and refresh props
      window.dispatchEvent(new CustomEvent('avatar:preview', { detail: { url: null } }));
      router.reload({ only: ['auth', 'user', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Lütfen form hatalarını kontrol edin.'),
  });
}

function submitPassword() {
  passwordForm.patch(route('customer.profilim.update-password'), {
    preserveScroll: true,
    onSuccess: () => {
      toasterRef.value?.success('Şifreniz güncellendi.');
      passwordForm.reset('current_password', 'password', 'password_confirmation');
    },
    onError: () => toasterRef.value?.error('Şifre güncellenemedi. Lütfen alanları kontrol edin.'),
  });
}

function uploadPicture() {
  if (!selectedFile.value) {
    toasterRef.value?.error('Lütfen bir resim seçin.');
    return;
  }
  uploading.value = true;
  const form = useForm({ profile_pic: selectedFile.value });
  form.post(route('customer.profilim.upload-picture'), {
    forceFormData: true,
    preserveScroll: true,
    onFinish: () => (uploading.value = false),
    onSuccess: () => {
      toasterRef.value?.success('Profil fotoğrafı güncellendi.');
      selectedFile.value = null;
      // Clear temporary preview and notify navbars
      if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (_) {}
        previewUrl.value = null;
      }
      window.dispatchEvent(new CustomEvent('avatar:preview', { detail: { url: null } }));
      // Refresh page props (also refresh auth for navbars)
      router.reload({ only: ['auth', 'user', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Fotoğraf yüklenirken bir hata oluştu.'),
  });
}

function removePicture() {
  removing.value = true;
  const form = useForm({});
  form.delete(route('customer.profilim.remove-picture'), {
    preserveScroll: true,
    onFinish: () => {
      removing.value = false;
      showRemoveModal.value = false;
    },
    onSuccess: () => {
      toasterRef.value?.success('Profil fotoğrafı kaldırıldı.');
      // Clear temp preview and notify navbars
      if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (_) {}
        previewUrl.value = null;
      }
      window.dispatchEvent(new CustomEvent('avatar:preview', { detail: { url: null } }));
      router.reload({ only: ['auth', 'user', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Profil fotoğrafı kaldırılamadı.'),
  });
}

// Notify initial flash
notifyFromSession();
</script>
