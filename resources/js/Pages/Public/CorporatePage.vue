<template>
  <PublicLayout>
    <Head :title="page.title" />
    
    <div class="min-h-screen py-16">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Başlık -->
        <div class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">
            {{ page.title }}
          </h1>
          <div class="w-24 h-1 bg-primary-green mx-auto"></div>
        </div>

        <!-- İçerik Kartı -->
        <div class="bg-white rounded-lg shadow-xl p-8 md:p-12">
          <div v-if="page.content" class="prose prose-lg max-w-none corporate-content">
            <div v-html="page.content"></div>
          </div>
          
          <!-- Varsayılan İçerik -->
          <div v-else class="text-center py-12">
            <div class="text-6xl mb-6">📄</div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
              {{ page.title }}
            </h2>
            <p class="text-gray-600 text-lg mb-8">
              Bu sayfa içeriği henüz eklenmemiş. Detaylı bilgi için bizimle iletişime geçebilirsiniz.
            </p>
            <Link 
              :href="route('public.contact')"
              class="inline-block bg-primary-blue hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
            >
              İletişime Geçin
            </Link>
          </div>

          <!-- Geri Dönüş -->
          <div class="border-t border-gray-200 pt-8 mt-8 text-center">
            <Link 
              :href="route('public.home')"
              class="inline-flex items-center text-primary-blue hover:text-blue-700 font-medium transition-colors duration-200"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Anasayfaya Dön
            </Link>
          </div>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
  page: {
    type: Object,
    required: true
  }
});
</script>

<style scoped>
/* Corporate page özel stilleri */
.corporate-content {
  @apply text-gray-800 leading-relaxed;
}

.corporate-content h1 {
  @apply text-3xl font-bold text-gray-900 mb-6 mt-8 first:mt-0;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 0.5rem;
}

.corporate-content h2 {
  @apply text-2xl font-semibold text-gray-800 mb-4 mt-6;
  color: #1e40af;
}

.corporate-content h3 {
  @apply text-xl font-medium text-gray-700 mb-3 mt-5;
  color: #374151;
}

.corporate-content p {
  @apply mb-4 text-gray-700 leading-7;
}

.corporate-content ul, .corporate-content ol {
  @apply mb-4 ml-6;
}

.corporate-content li {
  @apply mb-2 text-gray-700;
}

.corporate-content strong {
  @apply font-semibold text-gray-900;
}

.corporate-content a {
  @apply text-blue-600 hover:text-blue-800 underline;
}

.corporate-content blockquote {
  @apply border-l-4 border-blue-500 pl-4 py-2 bg-blue-50 text-gray-700 italic my-4;
}

.corporate-content table {
  @apply w-full border-collapse border border-gray-300 my-4;
}

.corporate-content th {
  @apply border border-gray-300 px-4 py-2 bg-gray-100 font-semibold text-left;
}

.corporate-content td {
  @apply border border-gray-300 px-4 py-2;
}

.corporate-content code {
  @apply bg-gray-100 px-2 py-1 rounded text-sm font-mono;
}

.corporate-content pre {
  @apply bg-gray-800 text-white p-4 rounded overflow-x-auto my-4;
}
</style>
