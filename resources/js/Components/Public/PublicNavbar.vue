<template>
  <nav class="bg-navbar-footer text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center h-16">
        <!-- Logo ve Firma Adı -->
        <Link href="/" class="flex items-center space-x-2 sm:space-x-3 hover:opacity-80 transition-opacity">
          <img 
            v-if="companyInfo?.logo_url" 
            :src="companyInfo.logo_url" 
            :alt="companyInfo?.name || 'Logo'" 
            class="h-10 sm:h-12 w-auto flex-shrink-0"
          >
          <div v-else class="h-10 sm:h-12 w-10 sm:w-12 bg-gray-300 rounded flex items-center justify-center flex-shrink-0">
            <svg class="h-5 sm:h-7 w-5 sm:w-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
          </div>
          <span class="text-lg sm:text-xl font-bold text-white truncate">{{ companyInfo?.name || 'Anka B2B Management' }}</span>
        </Link>

        <!-- Desktop Menü -->
        <div class="hidden lg:flex items-center space-x-6 xl:space-x-8 flex-1 justify-center">
          <Link href="/" :class="navClass(isActive('public.home'))">Anasayfa</Link>
          <Link href="/spot-urunler" :class="navClass(isActive('public.spot-products'))" class="relative">
            <span class="flex items-center">
              <svg class="w-4 h-4 mr-1 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
              Spot Ürünler
            </span>
          </Link>
          <Link href="/hakkimizda" :class="navClass(isActive('public.about'))">Hakkımızda</Link>
          <Link href="/iletisim" :class="navClass(isActive('public.contact'))">İletişim</Link>
          <Link href="/bizimle-calisin" :class="navClass(isActive('public.work-with-us'))">Bizimle Çalışın</Link>
        </div>

        <!-- Kullanıcı / Menü Sağ Alan -->
        <div class="flex items-center space-x-2 sm:space-x-4">
          <!-- Authenticated: User Dropdown -->
          <div v-if="user" class="relative">
            <button
              @click="toggleDropdown('user')"
              class="flex items-center space-x-3 px-3 py-2 rounded-md hover:bg-gray-700 transition-colors"
            >
              <div class="text-right hidden sm:block">
                <div class="text-sm font-medium text-white">{{ user?.name }}</div>
                <div class="text-xs text-gray-300 truncate max-w-[180px]">{{ user?.email }}</div>
              </div>
              <div class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0">
                <img
                  v-if="avatarOverrideUrl || user?.profile_pic?.url"
                  :src="avatarOverrideUrl || user.profile_pic.url"
                  :alt="user.name + ' profil fotoğrafı'"
                  class="h-8 w-8 object-cover"
                />
                <div
                  v-else
                  class="h-8 w-8 bg-primary-blue rounded-full flex items-center justify-center"
                >
                  <span class="text-sm font-medium text-white">{{ (user?.name || 'K').charAt(0).toUpperCase() }}</span>
                </div>
              </div>
              <svg class="h-4 w-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>

            <div
              v-show="activeDropdown === 'user'"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <Link :href="panelLink" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Panelim</Link>
              <Link href="/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Anasayfa</Link>
              <hr class="my-1" />
              <button @click="logout" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Çıkış Yap</button>
            </div>
          </div>

          <!-- Guest: Login Icon -->
          <Link 
            v-else
            :href="route('login')"
            class="text-white hover:text-gray-300 transition-colors duration-200"
            title="Giriş Yap"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </Link>

          <!-- Mobil Menü Butonu -->
          <button 
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="lg:hidden p-2 rounded-md hover:bg-gray-700 transition-colors"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobil Menü -->
      <div v-show="mobileMenuOpen" class="lg:hidden border-t border-gray-600 pt-4 pb-3">
        <div class="flex flex-col space-y-3">
          <Link 
            href="/" 
            @click="closeMobile"
            :class="mobileClass(isActive('public.home'))"
          >
            Anasayfa
          </Link>
          <Link 
            href="/spot-urunler" 
            @click="closeMobile"
            :class="mobileClass(isActive('public.spot-products'))"
          >
            <span class="flex items-center">
              <svg class="w-4 h-4 mr-2 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
              Spot Ürünler
            </span>
          </Link>
          <Link 
            href="/hakkimizda" 
            @click="closeMobile"
            :class="mobileClass(isActive('public.about'))"
          >
            Hakkımızda
          </Link>
          <Link 
            href="/iletisim" 
            @click="closeMobile"
            :class="mobileClass(isActive('public.contact'))"
          >
            İletişim
          </Link>
          <Link 
            href="/bizimle-calisin" 
            @click="closeMobile"
            :class="mobileClass(isActive('public.work-with-us'))"
          >
            Bizimle Çalışın
          </Link>
        </div>
      </div>
    </div>

    <!-- Login Modal -->
    <LoginModal v-model:show="showLoginModal" :company-info="companyInfo" />
  </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import LoginModal from './LoginModal.vue';

const props = defineProps({
  companyInfo: {
    type: Object,
    default: () => ({})
  },
  user: {
    type: Object,
    default: null,
  }
});

const showLoginModal = ref(false);
const mobileMenuOpen = ref(false);
const activeDropdown = ref(null);
const avatarOverrideUrl = ref(null);

const toggleDropdown = (name) => {
  activeDropdown.value = activeDropdown.value === name ? null : name;
};

const closeDropdowns = (event) => {
  if (!event.target.closest('.relative')) {
    activeDropdown.value = null;
  }
};

const logout = () => {
  window.location.href = '/logout';
};

// Helpers for active link styling
const isActive = (name) => {
  try { 
    return route().current(name); 
  } catch (e) { 
    // Fallback: check URL path
    const currentPath = window.location.pathname;
    const routeMap = {
      'public.home': '/',
      'public.about': '/hakkimizda',
      'public.contact': '/iletisim',
      'public.work-with-us': '/bizimle-calisin'
    };
    return currentPath === routeMap[name];
  }
};

const navClass = (active) => `transition-colors whitespace-nowrap px-3 py-2 rounded-md ${active ? 'text-yellow-300 bg-gray-800 shadow-inner border border-yellow-400' : 'text-white hover:text-gray-200 hover:bg-gray-700'}`;

const mobileClass = (active) => `block px-3 py-2 rounded-md transition-colors ${active ? 'text-yellow-300 bg-gray-800 border-l-4 border-yellow-400' : 'text-white hover:bg-gray-700'}`;

const closeMobile = () => { mobileMenuOpen.value = false; };

// Admin detection and panel link
const isAdmin = computed(() => {
  if (!props.user) return false;
  const u = props.user;
  return !!(u.is_admin === true || u.isAdmin === true || u.role === 'admin' || (Array.isArray(u.roles) && u.roles.includes('admin')));
});
const panelLink = computed(() => {
  try {
    return isAdmin.value ? route('admin.dashboard') : route('customer.dashboard');
  } catch (e) {
    return isAdmin.value ? '/admin/dashboard' : '/customer/dashboard';
  }
});

const onAvatarPreview = (e) => {
  const url = e?.detail?.url || null;
  avatarOverrideUrl.value = url;
};

onMounted(() => {
  document.addEventListener('click', closeDropdowns);
  window.addEventListener('avatar:preview', onAvatarPreview);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdowns);
  window.removeEventListener('avatar:preview', onAvatarPreview);
});
</script>
