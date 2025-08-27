<template>
  <PublicLayout>
    <Head title="Anasayfa" />
    
    <!-- Login Modal - Remove this -->
    <!-- <LoginModal 
      :show="showLoginModal" 
      @update:show="showLoginModal = $event"
      :company-info="companyInfo"
    /> -->
      
        <!-- Slider Bölümü -->
    <div v-if="carouselItems.length > 0" class="relative h-64 sm:h-80 md:h-96 lg:h-[500px] overflow-hidden rounded-lg mb-8 sm:mb-12">
      <div class="relative w-full h-full">
        <div 
          v-for="(item, index) in carouselItems" 
          :key="item.id"
          class="absolute inset-0 transition-opacity duration-500"
          :class="{ 'opacity-100': index === currentSlide, 'opacity-0': index !== currentSlide }"
        >
          <img 
            :src="item.image_url" 
            :alt="item.title"
            class="w-full h-full object-cover"
          >
          <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
            <div class="text-center text-white px-4 max-w-4xl mx-auto">
              <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-6xl font-bold mb-2 sm:mb-4">{{ item.title }}</h2>
              <p v-if="item.description" class="text-sm sm:text-lg md:text-xl lg:text-2xl mb-4 sm:mb-6">{{ item.description }}</p>
              <Link 
                v-if="item.button_text && item.button_url"
                :href="item.button_url"
                class="inline-block bg-primary-blue hover:bg-blue-600 text-white px-4 sm:px-6 md:px-8 py-2 sm:py-3 rounded-lg text-sm sm:text-base md:text-lg font-semibold transition-colors"
              >
                {{ item.button_text }}
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Slider Kontrolleri -->
      <div class="absolute bottom-2 sm:bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
        <button 
          v-for="(item, index) in carouselItems" 
          :key="index"
          @click="currentSlide = index"
          :class="['w-2 h-2 sm:w-3 sm:h-3 rounded-full transition-colors', currentSlide === index ? 'bg-white' : 'bg-white bg-opacity-50']"
        ></button>
      </div>
    </div>



    <!-- Çağrı Butonları -->
    <div class="text-center space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center py-8">
      <Link 
        href="/bizimle-calisin"
        class="inline-block bg-primary-green hover:bg-green-600 text-white px-6 sm:px-8 py-3 rounded-lg text-base sm:text-lg font-semibold transition-colors w-full sm:w-auto"
      >
        Bizimle Çalışın
      </Link>
      <Link 
        href="/spot-urunler"
        class="inline-block bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-6 sm:px-8 py-3 rounded-lg text-base sm:text-lg font-semibold transition-all transform hover:scale-105 shadow-lg w-full sm:w-auto"
      >
        <svg class="w-5 h-5 sm:w-6 sm:h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>
        Spot Ürünlere Git
      </Link>
      <Link 
        href="/iletisim"
        class="inline-block bg-white hover:bg-gray-100 text-primary-blue px-6 sm:px-8 py-3 rounded-lg text-base sm:text-lg font-semibold transition-colors border border-primary-blue w-full sm:w-auto"
      >
        İletişime Geçin
      </Link>
    </div>
  </PublicLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
  companyInfo: {
    type: Object,
    default: () => ({})
  },
  carouselItems: {
    type: Array,
    default: () => []
  }
});

// Slider logic
const currentSlide = ref(0);
let slideInterval = null;

const nextSlide = () => {
  if (props.carouselItems.length > 0) {
    currentSlide.value = (currentSlide.value + 1) % props.carouselItems.length;
  }
};

const previousSlide = () => {
  if (props.carouselItems.length > 0) {
    currentSlide.value = currentSlide.value === 0 
      ? props.carouselItems.length - 1 
      : currentSlide.value - 1;
  }
};

const goToSlide = (index) => {
  currentSlide.value = index;
};

const startSlideShow = () => {
  if (props.carouselItems.length > 1) {
    slideInterval = setInterval(nextSlide, 5000);
  }
};

const stopSlideShow = () => {
  if (slideInterval) {
    clearInterval(slideInterval);
    slideInterval = null;
  }
};

onMounted(() => {
  startSlideShow();
});

onUnmounted(() => {
  stopSlideShow();
});
</script>

<style scoped>
.line-clamp {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
