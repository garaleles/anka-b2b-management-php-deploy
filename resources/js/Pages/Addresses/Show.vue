<template>
  <CustomerLayout>
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Adres Detayı</h1>
        <div class="flex items-center gap-3">
          <Link :href="route('addresses.edit', address.id)" class="text-sm text-indigo-600 hover:text-indigo-800">Düzenle</Link>
          <Link :href="route('addresses.index')" class="text-sm text-gray-600 hover:text-gray-900">Listeye Dön</Link>
        </div>
      </div>

      <Toaster ref="toasterRef" />

      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6">
        <dl class="divide-y divide-gray-200">
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Başlık</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ address.address_name || '-' }}</dd>
          </div>
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Kişi</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ [address.name, address.lastname].filter(Boolean).join(' ') || '-' }}</dd>
          </div>
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Telefon</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ address.phone || '-' }}</dd>
          </div>
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Adres</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ address.address || '-' }}</dd>
          </div>
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Şehir / İlçe</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ address.city || '-' }} / {{ address.district || '-' }}</dd>
          </div>
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Posta Kodu</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">{{ address.postal_code || '-' }}</dd>
          </div>
          
          <div class="py-3 grid grid-cols-3 gap-4">
            <dt class="text-sm font-medium text-gray-500">Varsayılan</dt>
            <dd class="mt-1 text-sm text-gray-900 col-span-2">
              <span v-if="address.is_default" class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Evet</span>
              <span v-else class="inline-flex items-center rounded-full bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-600/20">Hayır</span>
            </dd>
          </div>
        </dl>

        <div class="mt-6 flex items-center justify-between">
          <button v-if="!address.is_default" class="text-indigo-600 hover:text-indigo-800 text-sm" @click="setDefault">Varsayılan Yap</button>
          <div class="flex items-center gap-3 ml-auto">
            <button class="px-4 py-2 text-sm rounded-md border border-rose-200 text-rose-700 hover:bg-rose-50" @click="openDelete">Sil</button>
            <Link :href="route('addresses.edit', address.id)" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Düzenle</Link>
          </div>
        </div>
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
import { ref, computed } from 'vue';
import { Link, useForm, usePage, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Toaster from '@/Components/Toaster.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const page = usePage();
const address = computed(() => page.props.address);
const toasterRef = ref(null);
const showDelete = ref(false);
const deleting = ref(false);

function openDelete() {
  showDelete.value = true;
}

function confirmDelete() {
  deleting.value = true;
  const del = useForm({});
  del.delete(route('addresses.destroy', address.value.id), {
    preserveScroll: true,
    onFinish: () => {
      deleting.value = false;
      showDelete.value = false;
    },
    onSuccess: () => {
      toasterRef.value?.success('Adres silindi.');
      router.visit(route('addresses.index'));
    },
    onError: () => toasterRef.value?.error('Adres silinemedi.'),
  });
}

function setDefault() {
  const userId = page.props.auth?.user?.id || page.props.user?.id;
  if (!userId) {
    toasterRef.value?.error('Kullanıcı bilgisi bulunamadı.');
    return;
  }
  const form = useForm({});
  form.patch(route('addresses.set-default', { userId, addressId: address.value.id }), {
    preserveScroll: true,
    onSuccess: () => {
      toasterRef.value?.success('Varsayılan adres ayarlandı.');
      router.reload({ only: ['address', 'success', 'error'] });
    },
    onError: () => toasterRef.value?.error('Varsayılan adres ayarlanamadı.'),
  });
}
</script>
