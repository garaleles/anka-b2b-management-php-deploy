<template>
  <CustomerLayout>
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Adresi Düzenle</h1>
        <div class="flex items-center gap-3">
          <Link :href="route('addresses.show', address.id)" class="text-sm text-gray-600 hover:text-gray-900">Görüntüle</Link>
          <Link :href="route('addresses.index')" class="text-sm text-gray-600 hover:text-gray-900">Listeye Dön</Link>
        </div>
      </div>

      <Toaster ref="toasterRef" />

      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6">
        <AddressForm :initial-values="address" @submit="submit">
          <template #actions="{ processing }">
            <button type="button" class="px-4 py-2 text-sm rounded-md border border-rose-200 text-rose-700 hover:bg-rose-50" @click="openDelete">
              Sil
            </button>
            <div class="flex items-center gap-3 ml-auto">
              <Link :href="route('addresses.index')" class="px-4 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">İptal</Link>
              <button type="submit" :disabled="processing" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50">
                Güncelle
              </button>
            </div>
          </template>
        </AddressForm>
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
import AddressForm from '@/Components/AddressForm.vue';

const page = usePage();
const address = computed(() => page.props.address);

const toasterRef = ref(null);
const showDelete = ref(false);
const deleting = ref(false);

function submit(form) {
  form
    .transform((data) => ({
      ...data,
      address_name: data.address_name?.trim() ?? undefined,
      name: data.name?.trim() ? data.name.trim() : null,
      lastname: data.lastname?.trim() ? data.lastname.trim() : null,
      address: data.address?.trim() ?? undefined,
      city: data.city?.trim() ?? undefined,
      district: data.district?.trim() ?? undefined,
      // Optional alanlar: boşsa null gönder (nullable + min:1 çakışmasını önler)
      phone: data.phone?.trim() ? data.phone.trim() : null,
      postal_code: data.postal_code?.trim() ? data.postal_code.trim() : null,
    }))
    .put(route('addresses.update', address.value.id), {
    preserveScroll: true,
    onSuccess: () => toasterRef.value?.success('Adres güncellendi'),
    onError: () => toasterRef.value?.error('Adres güncellenemedi'),
  });
}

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
</script>
