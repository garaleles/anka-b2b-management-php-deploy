<template>
  <AdminLayout>
    <div class="w-full py-8 px-4 lg:px-12">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Anasayfa Yönetimi</h1>
        <p class="mt-2 text-gray-600">Anasayfa içeriklerini yönetin ve düzenleyin</p>
      </div>

      <!-- Stats Cards -->
      <StatsCards :stats="stats" />

      <!-- Tab Navigation -->
      <div class="mb-6">
        <div class="border-b border-gray-200">
          <h2 class="text-xl font-semibold text-gray-900 pb-2">Carousel Items</h2>
        </div>
      </div>

      <!-- Tab Content -->
      <div class="space-y-6">
        <!-- Carousel Items Tab -->
        <div>
          <CarouselItemsManager
            :items="carouselItems"
            @created="handleCarouselItemCreated"
            @updated="handleCarouselItemUpdated"
            @deleted="handleCarouselItemDeleted"
            @toggled="handleCarouselItemToggled"
            @reordered="handleCarouselItemsReordered"
          />
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatsCards from './Components/StatsCards.vue';
import CarouselItemsManager from './Components/CarouselItemsManager.vue';
import Toaster from '@/Components/Toaster.vue';

// Props
const props = defineProps({
  carouselItems: {
    type: Array,
    default: () => []
  },
  stats: {
    type: Object,
    default: () => ({})
  }
});

// Reactive data
const toaster = ref(null);

// Reactive collections
const carouselItems = ref([...props.carouselItems]);
const stats = reactive({ ...props.stats });

// Carousel Items Event Handlers
const handleCarouselItemCreated = (newItem) => {
  carouselItems.value.push(newItem);
  stats.total_carousel_items++;
  if (newItem.is_active) {
    stats.active_carousel_items++;
  }
  toaster.value?.success('Carousel item başarıyla oluşturuldu');
};

const handleCarouselItemUpdated = (updatedItem) => {
  const index = carouselItems.value.findIndex(item => item.id === updatedItem.id);
  if (index !== -1) {
    carouselItems.value[index] = updatedItem;
  }
  toaster.value?.success('Carousel item başarıyla güncellendi');
};

const handleCarouselItemDeleted = (deletedItemId) => {
  const index = carouselItems.value.findIndex(item => item.id === deletedItemId);
  if (index !== -1) {
    const deletedItem = carouselItems.value[index];
    carouselItems.value.splice(index, 1);
    stats.total_carousel_items--;
    if (deletedItem.is_active) {
      stats.active_carousel_items--;
    }
  }
  toaster.value?.success('Carousel item başarıyla silindi');
};

const handleCarouselItemToggled = (toggledItem) => {
  const index = carouselItems.value.findIndex(item => item.id === toggledItem.id);
  if (index !== -1) {
    const wasActive = carouselItems.value[index].is_active;
    carouselItems.value[index] = toggledItem;
    
    if (wasActive && !toggledItem.is_active) {
      stats.active_carousel_items--;
    } else if (!wasActive && toggledItem.is_active) {
      stats.active_carousel_items++;
    }
  }
  toaster.value?.success('Carousel item durumu başarıyla değiştirildi');
};

const handleCarouselItemsReordered = (reorderedItems) => {
  carouselItems.value = reorderedItems;
  toaster.value?.success('Carousel item sıralaması başarıyla güncellendi');
};
</script>
