<template>
  <nav class="shadow-lg border-b border-gray-200" style="background-color: #2f95df;">
    <div class="w-full px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo ve Admin Panel Başlığı -->
        <div class="flex items-center space-x-4">
          <Link href="/admin/dashboard" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
            <img 
              v-if="companyInfo?.logo_url" 
              :src="companyInfo.logo_url" 
              :alt="companyInfo?.name || 'Logo'" 
              class="h-8 w-auto flex-shrink-0"
            >
            <div v-else class="h-8 w-8 bg-blue-600 rounded flex items-center justify-center">
              <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <div class="flex flex-col">
              <span class="text-lg font-bold text-white">{{ companyInfo?.name || 'Anka B2B Management' }}</span>
              <span class="text-xs text-gray-200">Admin Panel</span>
            </div>
          </Link>
        </div>

        <!-- Desktop Navigation Menu -->
        <div class="hidden lg:flex items-center space-x-8">
          <Link href="/admin/dashboard" :class="navClass(isActive('admin.dashboard'))">
            Dashboard
          </Link>
          
          <Link href="/admin/birimler" :class="navClass(isActive('admin.birimler'))">
            Birimler
          </Link>
          
          <Link href="/admin/markalar" :class="navClass(isActive('admin.markalar'))">
            Markalar
          </Link>

          <!-- Kategori Dropdown -->
          <div class="relative">
            <button 
              @click="toggleDropdown('category')"
              :class="navClass(isActive('admin.kategoriler') || isActive('admin.alt-kategoriler') || isActive('admin.alt-alt-kategoriler'))"
              class="flex items-center space-x-1"
            >
              <span>Kategori</span>
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div 
              v-show="activeDropdown === 'category'"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <Link href="/admin/kategoriler" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kategoriler</Link>
              <Link href="/admin/alt-kategoriler" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Alt Kategoriler</Link>
              <Link href="/admin/alt-alt-kategoriler" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Alt-Alt Kategoriler</Link>
            </div>
          </div>

          <Link href="/admin/urunler" :class="navClass(isActive('admin.urunler'))">
            Ürünler
          </Link>
          
          <Link href="/admin/siparisler" :class="navClass(isActive('admin.siparisler'))">
            Siparişler
          </Link>
          
          <Link href="/admin/musteriler" :class="navClass(isActive('admin.musteriler'))">
            Müşteriler
          </Link>
          
          <Link href="/admin/raporlar" :class="navClass(isActive('admin.raporlar'))">
            Raporlar
          </Link>
          
          <Link href="/admin/mesajlar" :class="navClass(isActive('admin.mesajlar'))">
            Mesajlar
          </Link>
          
          <Link href="/admin/destek" :class="navClass(isActive('admin.destek'))">
            Destek
          </Link>

          <!-- Ayarlar Dropdown -->
          <div class="relative" ref="settingsDropdown">
            <button 
              @click="toggleDropdown('settings')"
              :class="navClass(isActive('admin.anasayfa-yonetimi') || isActive('admin.ayarlar.firma') || isActive('admin.ayarlar.eposta') || isActive('admin.ayarlar.iyzipay') || isActive('admin.ayarlar.kurumsal-sayfalar') || isActive('admin.ayarlar.indirilebilir-dosyalar') || isActive('admin.profilim'))"
              class="flex items-center space-x-1"
            >
              <span>Ayarlar</span>
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div 
              v-show="activeDropdown === 'settings'"
              class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <Link href="/admin/anasayfa-yonetimi" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Anasayfa Yönetimi</Link>
              <Link href="/admin/ayarlar/firma" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Firma Ayarları</Link>
              <Link href="/admin/ayarlar/eposta" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">E-posta Ayarları</Link>
              <Link href="/admin/ayarlar/iyzipay" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Iyzipay Ayarları</Link>
              <Link href="/admin/ayarlar/kurumsal-sayfalar" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kurumsal Sayfalar</Link>
              <Link href="/admin/ayarlar/indirilebilir-dosyalar" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">İndirilebilir Dosyalar</Link>
              <div class="border-t border-gray-100 my-1"></div>
              <Link href="/admin/profilim" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profilim</Link>
            </div>
          </div>
        </div>

        <!-- Right side - User Info and Actions -->
        <div class="flex items-center space-x-4">
          <!-- User Dropdown -->
          <div class="relative">
            <button 
              @click="toggleDropdown('user')"
              class="flex items-center space-x-3 hover:bg-blue-500 px-3 py-2 rounded-md transition-colors"
            >
              <div class="text-right">
                <div class="text-sm font-medium text-white">{{ user?.name || 'Admin' }}</div>
                <div class="text-xs text-gray-200">{{ user?.email || 'admin@example.com' }}</div>
              </div>
              <div class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0">
                <img
                  v-if="user?.profile_pic?.url"
                  :src="user.profile_pic.url"
                  :alt="user.name + ' profil fotoğrafı'"
                  class="h-8 w-8 object-cover"
                />
                <div
                  v-else
                  class="h-8 w-8 bg-blue-600 rounded-full flex items-center justify-center"
                >
                  <span class="text-sm font-medium text-white">{{ (user?.name || 'A').charAt(0).toUpperCase() }}</span>
                </div>
              </div>
              <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            
            <div 
              v-show="activeDropdown === 'user'"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <Link href="/admin/dashboard" class="flex items-center space-x-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span>Admin Sayfasına Git</span>
              </Link>
              
              <Link href="/" class="flex items-center space-x-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Anasayfaya Git</span>
              </Link>
              
              <hr class="my-1">
              
              <button 
                @click="logout"
                class="flex items-center space-x-2 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span>Çıkış Yap</span>
              </button>
            </div>
          </div>

          <!-- Mobile menu button -->
          <button 
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="lg:hidden p-2 rounded-md text-white hover:text-gray-200 hover:bg-blue-500 transition-colors"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div v-show="mobileMenuOpen" class="lg:hidden border-t border-gray-200 py-4">
        <div class="space-y-1">
          <Link href="/admin/dashboard" :class="mobileClass(isActive('admin.dashboard'))">Dashboard</Link>
          <Link href="/admin/birimler" :class="mobileClass(isActive('admin.birimler'))">Birimler</Link>
          <Link href="/admin/markalar" :class="mobileClass(isActive('admin.markalar'))">Markalar</Link>
          
          <!-- Mobile Kategori -->
          <div class="px-3 py-2">
            <button 
              @click="toggleMobileSubmenu('category')"
              :class="mobileClass(isActive('admin.kategoriler') || isActive('admin.alt-kategoriler') || isActive('admin.alt-alt-kategoriler'))"
              class="flex items-center justify-between w-full text-left"
            >
              <span>Kategori</span>
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div v-show="activeMobileSubmenu === 'category'" class="mt-2 pl-4 space-y-1">
              <Link href="/admin/kategoriler" :class="mobileClass(isActive('admin.kategoriler'))" class="block py-2 text-sm">Kategoriler</Link>
              <Link href="/admin/alt-kategoriler" :class="mobileClass(isActive('admin.alt-kategoriler'))" class="block py-2 text-sm">Alt Kategoriler</Link>
              <Link href="/admin/alt-alt-kategoriler" :class="mobileClass(isActive('admin.alt-alt-kategoriler'))" class="block py-2 text-sm">Alt-Alt Kategoriler</Link>
            </div>
          </div>

          <Link href="/admin/urunler" :class="mobileClass(isActive('admin.urunler'))">Ürünler</Link>
          <Link href="/admin/siparisler" :class="mobileClass(isActive('admin.siparisler'))">Siparişler</Link>
          <Link href="/admin/musteriler" :class="mobileClass(isActive('admin.musteriler'))">Müşteriler</Link>
          <Link href="/admin/raporlar" :class="mobileClass(isActive('admin.raporlar'))">Raporlar</Link>
          <Link href="/admin/mesajlar" :class="mobileClass(isActive('admin.mesajlar'))">Mesajlar</Link>
          <Link href="/admin/destek" :class="mobileClass(isActive('admin.destek'))">Destek</Link>

          <!-- Mobile Ayarlar -->
          <div class="px-3 py-2">
            <button 
              @click="toggleMobileSubmenu('settings')"
              :class="mobileClass(isActive('admin.anasayfa-yonetimi') || isActive('admin.ayarlar.firma') || isActive('admin.ayarlar.eposta') || isActive('admin.ayarlar.iyzipay') || isActive('admin.ayarlar.kurumsal-sayfalar') || isActive('admin.ayarlar.indirilebilir-dosyalar') || isActive('admin.profilim'))"
              class="flex items-center justify-between w-full text-left"
            >
              <span>Ayarlar</span>
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div v-show="activeMobileSubmenu === 'settings'" class="mt-2 pl-4 space-y-1">
              <Link href="/admin/anasayfa-yonetimi" :class="mobileClass(isActive('admin.anasayfa-yonetimi'))" class="block py-2 text-sm">Anasayfa Yönetimi</Link>
              <Link href="/admin/ayarlar/firma" :class="mobileClass(isActive('admin.ayarlar.firma'))" class="block py-2 text-sm">Firma Ayarları</Link>
              <Link href="/admin/ayarlar/eposta" :class="mobileClass(isActive('admin.ayarlar.eposta'))" class="block py-2 text-sm">E-posta Ayarları</Link>
              <Link href="/admin/ayarlar/iyzipay" :class="mobileClass(isActive('admin.ayarlar.iyzipay'))" class="block py-2 text-sm">Iyzipay Ayarları</Link>
              <Link href="/admin/ayarlar/kurumsal-sayfalar" :class="mobileClass(isActive('admin.ayarlar.kurumsal-sayfalar'))" class="block py-2 text-sm">Kurumsal Sayfalar</Link>
              <Link href="/admin/ayarlar/indirilebilir-dosyalar" :class="mobileClass(isActive('admin.ayarlar.indirilebilir-dosyalar'))" class="block py-2 text-sm">İndirilebilir Dosyalar</Link>
              <Link href="/admin/profilim" :class="mobileClass(isActive('admin.profilim'))" class="block py-2 text-sm">Profilim</Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
  user: {
    type: Object,
    default: () => ({})
  },
  companyInfo: {
    type: Object,
    default: () => ({})
  }
});

const mobileMenuOpen = ref(false);
const activeDropdown = ref(null);
const activeMobileSubmenu = ref(null);

const toggleDropdown = (dropdown) => {
  activeDropdown.value = activeDropdown.value === dropdown ? null : dropdown;
};

const toggleMobileSubmenu = (submenu) => {
  activeMobileSubmenu.value = activeMobileSubmenu.value === submenu ? null : submenu;
};

const closeDropdowns = (event) => {
  if (!event.target.closest('.relative')) {
    activeDropdown.value = null;
  }
};

// Helpers for active link styling
const isActive = (name) => {
  try { 
    return route().current(name); 
  } catch (e) { 
    // Fallback: check URL path
    const currentPath = window.location.pathname;
    const routeMap = {
      'admin.dashboard': '/admin/dashboard',
      'admin.birimler': '/admin/birimler',
      'admin.markalar': '/admin/markalar',
      'admin.kategoriler': '/admin/kategoriler',
      'admin.alt-kategoriler': '/admin/alt-kategoriler',
      'admin.alt-alt-kategoriler': '/admin/alt-alt-kategoriler',
      'admin.urunler': '/admin/urunler',
      'admin.siparisler': '/admin/siparisler',
      'admin.musteriler': '/admin/musteriler',
      'admin.raporlar': '/admin/raporlar',
      'admin.mesajlar': '/admin/mesajlar',
      'admin.destek': '/admin/destek',
      'admin.anasayfa-yonetimi': '/admin/anasayfa-yonetimi',
      'admin.ayarlar.firma': '/admin/ayarlar/firma',
      'admin.ayarlar.eposta': '/admin/ayarlar/eposta',
      'admin.ayarlar.iyzipay': '/admin/ayarlar/iyzipay',
      'admin.ayarlar.kurumsal-sayfalar': '/admin/ayarlar/kurumsal-sayfalar',
      'admin.ayarlar.indirilebilir-dosyalar': '/admin/ayarlar/indirilebilir-dosyalar',
      'admin.profilim': '/admin/profilim'
    };
    return currentPath === routeMap[name] || currentPath.startsWith(routeMap[name] + '/');
  }
};

const navClass = (active) => `px-3 py-2 rounded-md text-sm font-medium transition-colors ${active ? 'text-orange-300 bg-blue-800 shadow-inner border border-orange-400' : 'text-white hover:text-gray-200 hover:bg-blue-500'}`;

const mobileClass = (active) => `block px-3 py-2 text-base font-medium rounded-md ${active ? 'text-orange-500 bg-orange-100 border-l-4 border-orange-500' : 'text-gray-700 hover:text-blue-600 hover:bg-gray-50'}`;

const logout = () => {
  window.location.href = '/logout';
};

onMounted(() => {
  document.addEventListener('click', closeDropdowns);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdowns);
});
</script>
