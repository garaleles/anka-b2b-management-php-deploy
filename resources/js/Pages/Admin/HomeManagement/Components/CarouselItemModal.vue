<template>
  <Modal :show="true" @close="$emit('close')">
    <div class="p-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-medium text-gray-900">
          {{ isEditing ? 'Carousel Item Düzenle' : 'Yeni Carousel Item' }}
        </h3>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Title -->
        <div>
          <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
            Başlık *
          </label>
          <input
            id="title"
            v-model="form.title"
            type="text"
            required
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
            placeholder="Carousel item başlığı"
          />
          <p v-if="errors.title" class="mt-1 text-sm text-red-600">{{ errors.title }}</p>
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
            Açıklama
          </label>
          <textarea
            id="description"
            v-model="form.description"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
            placeholder="Carousel item açıklaması"
          ></textarea>
          <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
        </div>

        <!-- Button Settings -->
        <div class="space-y-4">
          <h4 class="text-md font-medium text-gray-900">Buton Ayarları</h4>
          
          <!-- Button Text -->
          <div>
            <label for="button_text" class="block text-sm font-medium text-gray-700 mb-2">
              Buton Metni
            </label>
            <input
              id="button_text"
              v-model="form.button_text"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
              placeholder="Örn: Daha Fazla Bilgi"
            />
            <p v-if="errors.button_text" class="mt-1 text-sm text-red-600">{{ errors.button_text }}</p>
          </div>

          <!-- Button URL -->
          <div>
            <label for="button_url" class="block text-sm font-medium text-gray-700 mb-2">
              Buton URL
            </label>
            <input
              id="button_url"
              v-model="form.button_url"
              type="url"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
              placeholder="https://example.com"
            />
            <p v-if="errors.button_url" class="mt-1 text-sm text-red-600">{{ errors.button_url }}</p>
          </div>
        </div>

        <!-- Background Color -->
        <div>
          <label for="bg_color" class="block text-sm font-medium text-gray-700 mb-2">
            Arkaplan Rengi
          </label>
          <div class="flex items-center space-x-3">
            <input
              id="bg_color"
              v-model="form.bg_color"
              type="color"
              class="h-10 w-20 border border-gray-300 rounded-md"
            />
            <input
              v-model="form.bg_color"
              type="text"
              pattern="^#[0-9A-Fa-f]{6}$"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
              placeholder="#ffffff"
            />
          </div>
          <p v-if="errors.bg_color" class="mt-1 text-sm text-red-600">{{ errors.bg_color }}</p>
        </div>

        <!-- Settings Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Order -->
          <div>
            <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
              Sıra
            </label>
            <input
              id="order"
              v-model.number="form.order"
              type="number"
              min="1"
              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
              placeholder="1"
            />
            <p v-if="errors.order" class="mt-1 text-sm text-red-600">{{ errors.order }}</p>
          </div>

          <!-- Active Status -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Durum
            </label>
            <div class="flex items-center">
              <input
                id="is_active"
                v-model="form.is_active"
                type="checkbox"
                class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded"
              />
              <label for="is_active" class="ml-2 block text-sm text-gray-900">
                Aktif
              </label>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3 pt-6 border-t">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500"
          >
            İptal
          </button>
          <button
            type="submit"
            :disabled="loading"
            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50"
          >
            <span v-if="loading" class="flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isEditing ? 'Güncelleniyor...' : 'Oluşturuluyor...' }}
            </span>
            <span v-else>
              {{ isEditing ? 'Güncelle' : 'Oluştur' }}
            </span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
  item: {
    type: Object,
    default: null
  },
  isEditing: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['close', 'save']);

// Form data
const form = reactive({
  title: '',
  description: '',
  button_text: '',
  button_url: '',
  bg_color: '#ffffff',
  order: 1,
  is_active: true
});

const errors = ref({});
const loading = ref(false);

// Initialize form
onMounted(() => {
  if (props.isEditing && props.item) {
    Object.assign(form, {
      title: props.item.title || '',
      description: props.item.description || '',
      button_text: props.item.button_text || '',
      button_url: props.item.button_url || '',
      bg_color: props.item.bg_color || '#ffffff',
      order: props.item.order || 1,
      is_active: props.item.is_active ?? true
    });
  }
});

// Submit handler
const handleSubmit = async () => {
  loading.value = true;
  errors.value = {};

  try {
    await emit('save', { ...form });
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    } else {
      console.error('Error saving item:', error);
    }
  } finally {
    loading.value = false;
  }
};
</script>
