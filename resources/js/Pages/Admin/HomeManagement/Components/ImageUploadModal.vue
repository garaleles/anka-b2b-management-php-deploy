<template>
  <Modal :show="true" @close="$emit('close')">
    <div class="p-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-medium text-gray-900">
          Resim Yükle - {{ item?.title }}
        </h3>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Current Image -->
      <div v-if="item?.image_url" class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Mevcut Resim
        </label>
        <div class="border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
          <div class="aspect-video">
            <img
              :src="item.image_url"
              :alt="item.title"
              class="w-full h-full object-cover"
              style="object-fit: contain !important;"
            />
          </div>
        </div>
      </div>

      <!-- Upload Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- File Input -->
        <div>
          <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
            Yeni Resim Seç *
          </label>
          <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
            <div class="text-center">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <div class="mt-4">
                <label for="image" class="cursor-pointer">
                  <span class="mt-2 block text-sm font-medium text-gray-900">
                    Dosya seçin veya sürükleyin
                  </span>
                  <input
                    id="image"
                    ref="fileInput"
                    type="file"
                    accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,image/avif"
                    class="sr-only"
                    @change="handleFileSelect"
                  />
                </label>
                <p class="mt-1 text-xs text-gray-500">
                  JPEG, JPG, PNG, GIF, WEBP, AVIF - Max 2MB
                </p>
              </div>
            </div>
          </div>
          <p v-if="errors.image" class="mt-1 text-sm text-red-600">{{ errors.image }}</p>
        </div>

        <!-- Preview -->
        <div v-if="preview" class="space-y-2">
          <label class="block text-sm font-medium text-gray-700">
            Önizleme
          </label>
          <div class="border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
            <div class="aspect-video">
              <img
                :src="preview"
                alt="Preview"
                class="w-full h-full object-cover"
                style="object-fit: contain !important;"
              />
            </div>
          </div>
          <button
            type="button"
            @click="clearPreview"
            class="text-sm text-red-600 hover:text-red-800"
          >
            Temizle
          </button>
        </div>

        <!-- Size Info -->
        <div v-if="itemType" class="p-4 bg-blue-50 rounded-lg">
          <div class="flex">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <p class="text-sm font-medium text-blue-900">
                Önerilen boyutlar:
              </p>
              <p class="text-xs text-blue-800">
                {{ itemType === 'box' ? '400x300 piksel (Box Items)' : '1200x600 piksel (Carousel Items)' }}
              </p>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3 pt-6 border-t">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            İptal
          </button>
          <button
            type="submit"
            :disabled="!selectedFile || loading"
            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <span v-if="loading" class="flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Yükleniyor...
            </span>
            <span v-else>
              Yükle
            </span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import axios from 'axios';

const props = defineProps({
  item: {
    type: Object,
    required: true
  },
  itemType: {
    type: String,
    required: true,
    validator: (value) => ['box', 'carousel'].includes(value)
  }
});

const emit = defineEmits(['close', 'uploaded']);

// Form state
const selectedFile = ref(null);
const preview = ref(null);
const errors = ref({});
const loading = ref(false);
const fileInput = ref(null);

// File handling
const handleFileSelect = (event) => {
  const file = event.target.files[0];
  if (!file) return;

  // Validate file
  const maxSize = 2 * 1024 * 1024; // 2MB
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];

  errors.value = {};

  if (!allowedTypes.includes(file.type)) {
    errors.value.image = 'Geçersiz dosya türü. Sadece JPEG, JPG, PNG, GIF, WEBP, AVIF dosyaları kabul edilir.';
    return;
  }

  if (file.size > maxSize) {
    errors.value.image = 'Dosya boyutu 2MB\'dan büyük olamaz.';
    return;
  }

  selectedFile.value = file;

  // Create preview
  const reader = new FileReader();
  reader.onload = (e) => {
    preview.value = e.target.result;
  };
  reader.readAsDataURL(file);
};

const clearPreview = () => {
  selectedFile.value = null;
  preview.value = null;
  errors.value = {};
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

// Submit handler
const handleSubmit = async () => {
  if (!selectedFile.value) {
    errors.value.image = 'Lütfen bir resim seçin.';
    return;
  }

  loading.value = true;
  errors.value = {};

  try {
    const formData = new FormData();
    formData.append('image', selectedFile.value);

    const endpoint = props.itemType === 'box' 
      ? `/admin/anasayfa-yonetimi/box-items/${props.item.id}/image`
      : `/admin/anasayfa-yonetimi/carousel-items/${props.item.id}/image`;

    const response = await axios.post(endpoint, formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });

    emit('uploaded', response.data.data);
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    } else if (error.response?.data?.error) {
      errors.value.image = error.response.data.error;
    } else {
      errors.value.image = 'Resim yüklenirken bir hata oluştu.';
    }
    console.error('Error uploading image:', error);
  } finally {
    loading.value = false;
  }
};
</script>
