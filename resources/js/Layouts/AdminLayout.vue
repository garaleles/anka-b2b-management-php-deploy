<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Güvenlik Kontrolü -->
    <div v-if="!canAccessAdmin" class="min-h-screen flex items-center justify-center bg-red-50">
      <div class="max-w-md mx-auto text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
          <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L4.316 15.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Yetkisiz Erişim</h3>
        <p class="mt-1 text-sm text-gray-500">Bu sayfaya erişim yetkiniz bulunmuyor.</p>
        <div class="mt-6">
          <button 
            @click="redirectToAppropriateArea"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
          >
            Uygun Alana Git
          </button>
        </div>
      </div>
    </div>

    <!-- Normal Admin Layout -->
    <template v-else>
      <!-- Admin Navbar -->
      <AdminNavbar 
        :user="$page.props.auth.user" 
        :company-info="$page.props.companyInfo" 
      />
      
      <!-- Main Content -->
      <main class="w-full">
        <slot />
      </main>

      <!-- Global Toaster -->
      <Toaster ref="toaster" />
    </template>
  </div>
</template>

<script setup>
import AdminNavbar from '@/Components/Admin/AdminNavbar.vue';
import Toaster from '@/Components/Toaster.vue';
import { ref, provide, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

// Global toaster reference
const toaster = ref(null);

// Provide toaster to all child components
provide('toaster', toaster);

// Güvenlik kontrolleri
const page = usePage();

const canAccessAdmin = computed(() => {
  const user = page.props.auth?.user;
  return user && user.role === 'admin' && user.is_verified;
});

const redirectToAppropriateArea = () => {
  const user = page.props.auth?.user;
  
  if (!user) {
    router.visit(route('login'));
  } else if (user.role === 'user') {
    router.visit(route('customer.dashboard'));
  } else {
    router.visit(route('public.home'));
  }
};
</script>
