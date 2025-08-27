<template>
  <CustomerLayout>
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Yeni Adres</h1>
        <Link :href="route('addresses.index')" class="text-sm text-gray-600 hover:text-gray-900">Geri</Link>
      </div>

      <Toaster ref="toasterRef" />

      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6">
        <AddressForm :initial-values="{}" @submit="submit">
          <template #actions="{ processing }">
            <Link :href="route('addresses.index')" class="px-4 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">İptal</Link>
            <button type="submit" :disabled="processing" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50">
              Kaydet
            </button>
          </template>
        </AddressForm>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Toaster from '@/Components/Toaster.vue';
import AddressForm from '@/Components/AddressForm.vue';

const toasterRef = ref(null);

function submit(form) {
  form
    .transform((data) => ({
      ...data,
      address_name: data.address_name?.trim() ?? '',
      name: data.name?.trim() ? data.name.trim() : null,
      lastname: data.lastname?.trim() ? data.lastname.trim() : null,
      address: data.address?.trim() ?? '',
      city: data.city?.trim() ?? '',
      district: data.district?.trim() ?? '',
      // Optional alanlar: boş stringleri null'a çevir
      phone: data.phone?.trim() ? data.phone.trim() : null,
      postal_code: data.postal_code?.trim() ? data.postal_code.trim() : null,
      // country backend'de kullanılmıyorsa gönderilmesi sorun değil
    }))
    .post(route('addresses.store'), {
    preserveScroll: true,
    onSuccess: () => toasterRef.value?.success('Adres oluşturuldu'),
    onError: () => toasterRef.value?.error('Adres oluşturulamadı'),
  });
}
</script>
