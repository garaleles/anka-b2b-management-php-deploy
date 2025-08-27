<template>
  <PublicLayout>
    <Head title="Hakkımızda" />
    
    <div class="min-h-screen py-16">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Başlık -->
        <div class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Hakkımızda
          </h1>
          <div class="w-24 h-1 bg-primary-green mx-auto"></div>
        </div>

        <!-- İçerik Kartı -->
        <div class="bg-white rounded-lg shadow-xl p-8 md:p-12">
          <!-- Firma Bilgileri -->
          <div v-if="companyInfo.about" class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
              {{ companyInfo.name || 'Firmamız' }}
            </h2>
            <div class="prose prose-lg max-w-none text-gray-700" v-html="companyInfo.about"></div>
          </div>

          <!-- Misyon -->
          <div v-if="companyInfo.mission" class="mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
              <svg class="w-6 h-6 text-primary-blue mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
              </svg>
              Misyonumuz
            </h3>
            <div class="prose prose-lg max-w-none text-gray-700" v-html="companyInfo.mission"></div>
          </div>

          <!-- Vizyon -->
          <div v-if="companyInfo.vision" class="mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
              <svg class="w-6 h-6 text-primary-green mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              Vizyonumuz
            </h3>
            <div class="prose prose-lg max-w-none text-gray-700" v-html="companyInfo.vision"></div>
          </div>

          <!-- Varsayılan İçerik -->
          <div v-if="!companyInfo.about && !companyInfo.mission && !companyInfo.vision" class="text-center py-12">
            <div class="text-6xl mb-6">🏢</div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
              {{ companyInfo.name || 'Firmamız' }}
            </h2>
            <p class="text-gray-600 text-lg mb-8">
              Hakkımızda bilgileri henüz eklenmemiş. Detaylı bilgi için bizimle iletişime geçebilirsiniz.
            </p>
            <Link 
              :href="route('public.contact')"
              class="inline-block bg-primary-blue hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
            >
              İletişime Geçin
            </Link>
          </div>

          <!-- İletişim Çağrısı -->
          <div class="border-t border-gray-200 pt-8 mt-8 text-center">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">
              Daha Fazla Bilgi İçin
            </h3>
            <p class="text-gray-600 mb-6">
              Sorularınız için bizimle iletişime geçmekten çekinmeyin.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
              <Link 
                :href="route('public.contact')"
                class="inline-block bg-primary-blue hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
              >
                İletişim
              </Link>
              <Link 
                :href="route('public.work-with-us')"
                class="inline-block bg-primary-green hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
              >
                Bizimle Çalışın
              </Link>
            </div>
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
  companyInfo: {
    type: Object,
    default: () => ({})
  }
});
</script>
