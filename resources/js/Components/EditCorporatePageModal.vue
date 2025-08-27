<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
      <h3 class="text-xl font-bold mb-4">Kurumsal Sayfa Düzenle</h3>
      <form @submit.prevent="handleSubmit">
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Başlık</label>
          <input v-model="form.title" type="text" class="w-full border rounded px-3 py-2" required />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Tip</label>
          <select v-model="form.type" class="w-full border rounded px-3 py-2">
            <option value="">Tip Seçiniz</option>
            <option v-for="type in pageTypes" :key="type.value" :value="type.value">{{ type.label }}</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">İçerik</label>
          <textarea v-model="form.content" class="w-full border rounded px-3 py-2" rows="4" required></textarea>
        </div>
        <div class="mb-4 flex items-center">
          <input v-model="form.is_active" type="checkbox" id="is_active" class="mr-2" />
          <label for="is_active" class="text-sm">Aktif</label>
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Meta Başlık</label>
          <input v-model="form.meta_title" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Meta Açıklama</label>
          <input v-model="form.meta_description" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div v-if="error" class="text-red-600 mb-2">{{ error }}</div>
        <div class="flex justify-end gap-2 mt-6">
          <button type="button" @click="$emit('close')" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">İptal</button>
          <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Güncelle</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, inject } from 'vue';
import axios from 'axios';

const props = defineProps({
  page: { type: Object, required: true }
});
const emits = defineEmits(['close', 'updated']);

const form = ref({
  title: '',
  type: '',
  content: '',
  is_active: true,
  meta_title: '',
  meta_description: ''
});
const pageTypes = ref([]);
const error = ref('');

const fetchPageTypes = async () => {
  try {
    const res = await axios.get('/corporate-pages/types');
    pageTypes.value = res.data;
  } catch {
    pageTypes.value = [];
  }
};

onMounted(() => {
  fetchPageTypes();
  if (props.page) {
    Object.assign(form.value, props.page);
  }
});

watch(() => props.page, (newPage) => {
  if (newPage) {
    Object.assign(form.value, newPage);
  }
});

const handleSubmit = async () => {
  error.value = '';
  try {
    await axios.put(`/corporate-pages/${props.page.id}`, form.value);
    emits('updated');
  } catch (err) {
    error.value = err.response?.data?.message || 'Bir hata oluştu.';
  }
};
</script>

<style scoped>
</style>
