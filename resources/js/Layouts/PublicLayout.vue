<template>
  <div class="min-h-screen bg-hero-gradient">
    <!-- Navbar -->
    <PublicNavbar :company-info="$page.props.companyInfo" :user="$page.props.auth.user" />
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <slot />
    </main>
    
    <!-- Footer -->
    <PublicFooter 
      :company-info="$page.props.companyInfo" 
      :corporate-pages="$page.props.corporatePages" 
    />

    <!-- Global Toaster -->
    <Toaster ref="toaster" />
  </div>
</template>

<script setup>
import PublicNavbar from '@/Components/Public/PublicNavbar.vue';
import PublicFooter from '@/Components/Public/PublicFooter.vue';
import Toaster from '@/Components/Toaster.vue';
import { ref, provide, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

// Global toaster reference
const toaster = ref(null);

// Provide toaster to all child components
provide('toaster', toaster);

// Watch for flash messages
const page = usePage();
watch(() => page.props.flash, (flash) => {
  if (flash) {
    console.log('Flash messages detected:', flash);
    if (flash.success) {
      console.log('Showing success:', flash.success);
      toaster.value?.success(flash.success);
    }
    if (flash.error) {
      console.log('Showing error:', flash.error);
      toaster.value?.error(flash.error);
    }
    if (flash.message) {
      console.log('Showing info:', flash.message);
      toaster.value?.info(flash.message);
    }
  }
}, { immediate: true, deep: true });
</script>
