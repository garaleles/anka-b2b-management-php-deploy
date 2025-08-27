<template>
  <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
    <div class="lg:flex">
      <!-- Image Section -->
      <div class="lg:w-1/3">
        <div class="aspect-video bg-gray-100 relative overflow-hidden rounded-t-lg lg:rounded-t-none lg:rounded-l-lg">
          <img
            v-if="item.image_url"
            :src="item.image_url"
            :alt="item.title"
            class="w-full h-full object-contain bg-gray-50"
            @error="console.log('Image load error:', item.image_url)"
          />
          <div v-else class="w-full h-full flex items-center justify-center">
            <div v-if="item.image" class="text-xs text-red-500 p-2 text-center">
              Debug: image exists but no image_url<br>
              {{ JSON.stringify(item.image) }}
            </div>
            <svg v-else class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          
          <!-- Status Badge -->
          <div class="absolute top-2 right-2">
            <span
              :class="[
                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                item.is_active
                  ? 'bg-green-100 text-green-800'
                  : 'bg-red-100 text-red-800'
              ]"
            >
              {{ item.is_active ? 'Aktif' : 'Pasif' }}
            </span>
          </div>

          <!-- Order Badge -->
          <div class="absolute top-2 left-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
              #{{ item.order }}
            </span>
          </div>
        </div>
      </div>

      <!-- Content Section -->
      <div class="lg:w-2/3 p-4">
        <!-- Background Color Preview -->
        <div v-if="item.bg_color" class="mb-3">
          <div class="flex items-center space-x-2">
            <span class="text-xs text-gray-500">Arkaplan:</span>
            <div
              class="w-6 h-6 border border-gray-300 rounded"
              :style="{ backgroundColor: item.bg_color }"
            ></div>
            <span class="text-xs text-gray-600">{{ item.bg_color }}</span>
          </div>
        </div>

        <!-- Title -->
        <h4 class="text-lg font-medium text-gray-900 mb-2 line-clamp-2">
          {{ item.title }}
        </h4>

        <!-- Description -->
        <p v-if="item.description" class="text-sm text-gray-600 mb-3 line-clamp-2">
          {{ item.description }}
        </p>

        <!-- Button Info -->
        <div v-if="item.button_text || item.button_url" class="mb-3 p-2 bg-gray-50 rounded">
          <div class="text-xs text-gray-500 mb-1">Buton:</div>
          <div v-if="item.button_text" class="text-sm font-medium text-gray-900">
            {{ item.button_text }}
          </div>
          <div v-if="item.button_url" class="text-xs text-blue-600 truncate">
            {{ item.button_url }}
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
          <div class="flex space-x-2">
            <!-- Upload Image Button -->
            <button
              @click="$emit('upload-image', item)"
              class="inline-flex items-center px-2 py-1 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50"
              title="Resim Yükle"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </button>

            <!-- Edit Button -->
            <button
              @click="$emit('edit', item)"
              class="inline-flex items-center px-2 py-1 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50"
              title="Düzenle"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>

            <!-- Toggle Status Button -->
            <button
              @click="$emit('toggle', item)"
              :class="[
                'inline-flex items-center px-2 py-1 border text-xs font-medium rounded',
                item.is_active
                  ? 'border-red-300 text-red-700 bg-red-50 hover:bg-red-100'
                  : 'border-green-300 text-green-700 bg-green-50 hover:bg-green-100'
              ]"
              :title="item.is_active ? 'Pasifleştir' : 'Aktifleştir'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path 
                  v-if="item.is_active"
                  stroke-linecap="round" 
                  stroke-linejoin="round" 
                  stroke-width="2" 
                  d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636" 
                />
                <path 
                  v-else
                  stroke-linecap="round" 
                  stroke-linejoin="round" 
                  stroke-width="2" 
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" 
                />
              </svg>
            </button>
          </div>

          <!-- Delete Button -->
          <button
            @click="$emit('delete', item)"
            class="inline-flex items-center px-2 py-1 border border-red-300 text-xs font-medium rounded text-red-700 bg-red-50 hover:bg-red-100"
            title="Sil"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  item: {
    type: Object,
    required: true
  }
});

defineEmits(['edit', 'delete', 'toggle', 'upload-image']);
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
