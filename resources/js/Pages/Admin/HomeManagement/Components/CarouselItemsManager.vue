<template>
  <div class="bg-white rounded-lg shadow">
    <!-- Header -->
    <div class="flex justify-between items-center p-6 border-b">
      <div>
        <h3 class="text-lg font-medium text-gray-900">Carousel Items</h3>
        <p class="text-sm text-gray-500">Anasayfa carousel öğelerini yönetin</p>
      </div>
      <button
        @click="openCreateModal"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Yeni Carousel Item
      </button>
    </div>

    <!-- Items List -->
    <div class="p-6">
      <div v-if="items.length === 0" class="text-center py-8">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V3a1 1 0 011 1v12a1 1 0 01-1 1H8a1 1 0 01-1-1V4m0 0H6a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V5a1 1 0 00-1-1h-1" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Hiç carousel item yok</h3>
        <p class="mt-1 text-sm text-gray-500">İlk carousel item'ınızı oluşturarak başlayın.</p>
      </div>

      <div v-else class="space-y-4">
        <CarouselItemCard
          v-for="item in sortedItems"
          :key="item.id"
          :item="item"
          @edit="openEditModal"
          @delete="confirmDelete"
          @toggle="toggleItem"
          @upload-image="openImageUploadModal"
        />
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <CarouselItemModal
      v-if="showModal"
      :item="editingItem"
      :is-editing="isEditing"
      @close="closeModal"
      @save="handleSave"
    />

    <!-- Image Upload Modal -->
    <ImageUploadModal
      v-if="showImageModal"
      :item="uploadingItem"
      item-type="carousel"
      @close="closeImageModal"
      @uploaded="handleImageUploaded"
    />

    <!-- Confirm Delete Modal -->
    <ConfirmModal
      v-if="showConfirmModal"
      :title="'Carousel Item Sil'"
      :message="`${deletingItem?.title} carousel item'ını silmek istediğinizden emin misiniz?`"
      @confirm="handleDelete"
      @cancel="closeConfirmModal"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import CarouselItemCard from './CarouselItemCard.vue';
import CarouselItemModal from './CarouselItemModal.vue';
import ImageUploadModal from './ImageUploadModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import axios from 'axios';

const props = defineProps({
  items: {
    type: Array,
    default: () => []
  }
});

const emit = defineEmits(['created', 'updated', 'deleted', 'toggled', 'reordered']);

// Modal states
const showModal = ref(false);
const showImageModal = ref(false);
const showConfirmModal = ref(false);
const isEditing = ref(false);
const editingItem = ref(null);
const uploadingItem = ref(null);
const deletingItem = ref(null);

// Computed
const sortedItems = computed(() => {
  return [...props.items].sort((a, b) => a.order - b.order);
});

// Modal handlers
const openCreateModal = () => {
  editingItem.value = null;
  isEditing.value = false;
  showModal.value = true;
};

const openEditModal = (item) => {
  editingItem.value = item;
  isEditing.value = true;
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  editingItem.value = null;
  isEditing.value = false;
};

const openImageUploadModal = (item) => {
  uploadingItem.value = item;
  showImageModal.value = true;
};

const closeImageModal = () => {
  showImageModal.value = false;
  uploadingItem.value = null;
};

const confirmDelete = (item) => {
  deletingItem.value = item;
  showConfirmModal.value = true;
};

const closeConfirmModal = () => {
  showConfirmModal.value = false;
  deletingItem.value = null;
};

// API handlers
const handleSave = async (data) => {
  try {
    if (isEditing.value) {
      const response = await axios.put(`/admin/anasayfa-yonetimi/carousel-items/${editingItem.value.id}`, data);
      emit('updated', response.data.data);
    } else {
      const response = await axios.post('/admin/anasayfa-yonetimi/carousel-items', data);
      emit('created', response.data.data);
    }
    closeModal();
  } catch (error) {
    console.error('Error saving carousel item:', error);
    throw error;
  }
};

const handleImageUploaded = (updatedItem) => {
  emit('updated', updatedItem);
  closeImageModal();
};

const toggleItem = async (item) => {
  try {
    const response = await axios.patch(`/admin/anasayfa-yonetimi/carousel-items/${item.id}/toggle`);
    emit('toggled', response.data.data);
  } catch (error) {
    console.error('Error toggling carousel item:', error);
  }
};

const handleDelete = async () => {
  try {
    await axios.delete(`/admin/anasayfa-yonetimi/carousel-items/${deletingItem.value.id}`);
    emit('deleted', deletingItem.value.id);
    closeConfirmModal();
  } catch (error) {
    console.error('Error deleting carousel item:', error);
  }
};
</script>
