<template>
  <form @submit.prevent="onSubmit">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700">Adres Adı</label>
        <input v-model="form.address_name" type="text" autocomplete="shipping address-line1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.address_name" class="mt-1 text-sm text-rose-600">{{ form.errors.address_name }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">İsim</label>
        <input v-model="form.name" type="text" autocomplete="given-name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.name" class="mt-1 text-sm text-rose-600">{{ form.errors.name }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Soyisim</label>
        <input v-model="form.lastname" type="text" autocomplete="family-name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.lastname" class="mt-1 text-sm text-rose-600">{{ form.errors.lastname }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Telefon</label>
        <input v-model="form.phone" type="tel" inputmode="tel" autocomplete="tel" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.phone" class="mt-1 text-sm text-rose-600">{{ form.errors.phone }}</p>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Adres</label>
        <textarea v-model="form.address" rows="3" autocomplete="shipping street-address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
        <p v-if="form.errors.address" class="mt-1 text-sm text-rose-600">{{ form.errors.address }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Şehir</label>
        <input v-model="form.city" type="text" autocomplete="address-level1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.city" class="mt-1 text-sm text-rose-600">{{ form.errors.city }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">İlçe</label>
        <input v-model="form.district" type="text" autocomplete="address-level2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.district" class="mt-1 text-sm text-rose-600">{{ form.errors.district }}</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Posta Kodu</label>
        <input v-model="form.postal_code" type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="postal-code" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        <p v-if="form.errors.postal_code" class="mt-1 text-sm text-rose-600">{{ form.errors.postal_code }}</p>
      </div>
      <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2">
          <input v-model="form.is_default" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
          <span class="text-sm text-gray-700">Varsayılan adres</span>
        </label>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-3">
      <slot name="actions" :processing="form.processing"></slot>
    </div>
  </form>
</template>

<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
  initialValues: {
    type: Object,
    default: () => ({})
  }
});

const emit = defineEmits(['submit']);

const form = useForm({
  address_name: props.initialValues.address_name || props.initialValues.title || '',
  name: props.initialValues.name || '',
  lastname: props.initialValues.lastname || '',
  phone: props.initialValues.phone || '',
  address: props.initialValues.address || '',
  city: props.initialValues.city || '',
  district: props.initialValues.district || '',
  postal_code: props.initialValues.postal_code || '',
  is_default: !!props.initialValues.is_default,
});

watch(() => props.initialValues, (val) => {
  form.defaults({
    address_name: val.address_name || val.title || '',
    name: val.name || '',
    lastname: val.lastname || '',
    phone: val.phone || '',
    address: val.address || '',
    city: val.city || '',
    district: val.district || '',
    postal_code: val.postal_code || '',
    is_default: !!val.is_default,
  });
  form.reset();
}, { deep: true });

function onSubmit() {
  emit('submit', form);
}
</script>
