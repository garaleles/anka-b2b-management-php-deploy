<template>
  <CustomerLayout>
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Adresler</h1>
        <div class="flex gap-3">
          <Link :href="route('addresses.create')" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Yeni Adres
          </Link>
        </div>
      </div>

      <Toaster ref="toasterRef" />

      <div v-if="errorFlash" class="mb-4 rounded-md bg-rose-50 p-4 text-rose-700">{{ errorFlash }}</div>
      <div v-if="successFlash" class="mb-4 rounded-md bg-emerald-50 p-4 text-emerald-700">{{ successFlash }}</div>

      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kişi</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefon</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Adres</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Şehir/İlçe</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posta Kodu</th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Varsayılan</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="addr in sortedAddresses" :key="addr.id" :class="addr.is_default ? 'bg-emerald-50' : ''">
              <td class="px-4 py-3 text-sm text-gray-900">
                <span class="inline-flex items-center gap-2">
                  <svg v-if="addr.is_default" class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.802 2.036a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118L10.5 13.347a1 1 0 00-1.175 0l-2.935 2.136c-.785.57-1.84-.197-1.54-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.754 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z" />
                  </svg>
                  <span>{{ addr.address_name || '-' }}</span>
                </span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700">
                {{ [addr.name, addr.lastname].filter(Boolean).join(' ') || '-' }}
              </td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ addr.phone || '-' }}</td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ addr.address || '-' }}</td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ addr.city || '-' }} / {{ addr.district || '-' }}</td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ addr.postal_code || '-' }}</td>
              <td class="px-4 py-3 text-sm">
                <span v-if="addr.is_default" class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Varsayılan</span>
                <button v-else class="text-indigo-600 hover:text-indigo-800 text-sm" @click="setDefault(addr)">Varsayılan Yap</button>
              </td>
              <td class="px-4 py-3 text-sm text-right">
                <div class="inline-flex items-center gap-2">
                  <Link :href="route('addresses.show', addr.id)" class="p-1 text-gray-600 hover:text-gray-900" aria-label="Görüntüle" title="Görüntüle">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                      <path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-2a3 3 0 100-6 3 3 0 000 6z"/>
                    </svg>
                  </Link>
                  <Link :href="route('addresses.edit', addr.id)" class="p-1 text-indigo-600 hover:text-indigo-800" aria-label="Düzenle" title="Düzenle">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                      <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zm14.71-9.21a1.004 1.004 0 000-1.42l-2.34-2.34a1.004 1.004 0 00-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/>
                    </svg>
                  </Link>
                  <button class="p-1 text-rose-600 hover:text-rose-800" @click="openDelete(addr)" aria-label="Sil" title="Sil">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                      <path d="M6 7h12v2H6V7zm2 3h8v9a2 2 0 01-2 2H10a2 2 0 01-2-2V10zm3-6h2a1 1 0 011 1v1H10V5a1 1 0 011-1z"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="!addresses || !addresses.length">
              <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">Kayıtlı adres bulunamadı.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <ConfirmModal
        :show="showDelete"
        title="Adresi Sil"
        message="Bu adresi silmek istediğinize emin misiniz?"
        type="danger"
        confirmText="Evet, sil"
        cancelText="Vazgeç"
        :loading="deleting"
        @confirm="confirmDelete"
        @cancel="() => (showDelete = false)"
        @close="() => (showDelete = false)"
      />
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link, useForm, usePage, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Toaster from '@/Components/Toaster.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const page = usePage();
const addresses = computed(() => page.props.addresses || []);
const sortedAddresses = computed(() => {
  const list = Array.isArray(addresses.value) ? [...addresses.value] : [];
  return list.sort((a, b) => (b?.is_default ? 1 : 0) - (a?.is_default ? 1 : 0));
});
const successFlash = computed(() => page.props.success || null);
const errorFlash = computed(() => page.props.error || null);

const toasterRef = ref(null);
const showDelete = ref(false);
const deleting = ref(false);
const selected = ref(null);

function openDelete(addr) {
  selected.value = addr;
  showDelete.value = true;
}

// Flash mesajlarını Toaster ile göster
watch(successFlash, (val) => {
  if (val) toasterRef.value?.success(val);
}, { immediate: true });
watch(errorFlash, (val) => {
  if (val) toasterRef.value?.error(val);
}, { immediate: true });

function confirmDelete() {
  if (!selected.value) return;
  deleting.value = true;
  const form = useForm({});
  form.delete(route('addresses.destroy', selected.value.id), {
    preserveScroll: true,
    onFinish: () => {
      deleting.value = false;
      showDelete.value = false;
      selected.value = null;
    },
    onSuccess: () => {
      toasterRef.value?.success('Adres silindi.');
      router.reload({ only: ['addresses', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Adres silinemedi.'),
  });
}

function setDefault(addr) {
  const userId = page.props.auth?.user?.id || page.props.user?.id;
  if (!userId) {
    toasterRef.value?.error('Kullanıcı bilgisi bulunamadı.');
    return;
  }
  const form = useForm({});
  form.patch(route('addresses.set-default', { userId, addressId: addr.id }), {
    preserveScroll: true,
    onSuccess: () => {
      toasterRef.value?.success('Varsayılan adres ayarlandı.');
      router.reload({ only: ['addresses', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Varsayılan adres ayarlanamadı.'),
  });
}
</script>
