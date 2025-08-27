<template>
  <nav class="shadow-lg border-b border-gray-200" style="background-color: #69d7bf;">
    <div class="w-full px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo -->
        <div class="flex items-center space-x-3">
          <Link :href="route('customer.dashboard')" class="flex items-center space-x-2 hover:opacity-80 transition-opacity">
            <img 
              v-if="companyInfo?.logo_url" 
              :src="companyInfo.logo_url" 
              :alt="companyInfo?.name || 'Logo'" 
              class="h-8 w-auto flex-shrink-0"
            >
            <div v-else class="h-8 w-8 bg-emerald-600 rounded flex items-center justify-center">
              <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
            </div>
            <div class="flex flex-col">
              <span class="text-sm font-bold text-gray-900">{{ companyInfo?.name || 'Anka B2B Management' }}</span>
              <span class="text-xs text-gray-500">Müşteri Paneli</span>
            </div>
          </Link>
        </div>

        <!-- Desktop Nav -->
        <div class="hidden lg:flex items-center space-x-8">
          <Link :href="route('customer.dashboard')" :class="navClass(isActive('customer.dashboard'))">Dashboard</Link>
          <Link :href="route('customer.urunler')" :class="navClass(isActive('customer.urunler'))">Ürünler</Link>
          <Link :href="route('customer.siparislerim')" :class="navClass(isActive('customer.siparislerim'))">Siparişlerim</Link>
          <Link :href="route('customer.favorilerim')" :class="navClass(isActive('customer.favorilerim'))" class="relative inline-flex items-center">
            <span>Favorilerim</span>
            <span v-if="favoritesCount > 0" class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700 border border-red-200 shadow-sm">
              {{ favoritesCount }}
            </span>
          </Link>
          <Link :href="route('customer.sepetim')" :class="navClass(isActive('customer.sepetim'))" class="relative inline-flex items-center">
            <span>Sepetim</span>
            <span v-if="cartCount > 0" class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 border border-blue-200 shadow-sm">
              {{ cartCount }}
            </span>
          </Link>
          <Link :href="route('customer.destek-taleplerim')" :class="navClass(isActive('customer.destek-taleplerim'))">Destek Taleplerim</Link>
          <Link :href="route('addresses.index')" :class="navClass(isActive('addresses.index'))">Adreslerim</Link>
          <Link :href="route('customer.profilim')" :class="navClass(isActive('customer.profilim'))">Profilim</Link>
        </div>

        <!-- Right: Search + User -->
        <div class="flex items-center space-x-3">
          <!-- Search Icon -->
          <Link 
            :href="route('customer.arama')" 
            :class="navClass(isActive('customer.arama'))"
            class="!p-2 rounded-full hover:bg-emerald-50 transition-colors"
            title="Arama"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </Link>

          <div v-if="user" class="relative">
            <button @click="toggleDropdown('user')" class="flex items-center space-x-3 hover:bg-gray-100 px-3 py-2 rounded-md">
              <div class="text-right hidden sm:block">
                <div class="text-sm font-medium text-gray-900">{{ user?.name }}</div>
                <div class="text-xs text-gray-500 truncate max-w-[160px]">{{ user?.email }}</div>
              </div>
              <div class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0">
                <img
                  v-if="avatarOverrideUrl || user?.profile_pic?.url"
                  :src="avatarOverrideUrl || user?.profile_pic?.url"
                  :alt="user.name + ' profil fotoğrafı'"
                  class="h-8 w-8 object-cover"
                />
                <div
                  v-else
                  class="h-8 w-8 bg-emerald-600 rounded-full flex items-center justify-center"
                >
                  <span class="text-sm font-medium text-white">{{ (user?.name || 'M').charAt(0).toUpperCase() }}</span>
                </div>
              </div>
              <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div v-show="activeDropdown === 'user'" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
              <Link :href="panelLink" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Panelim</Link>
              <Link href="/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Anasayfa</Link>
              <Link :href="route('addresses.index')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Adreslerim</Link>
              <hr class="my-1" />
              <button @click="logout" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Çıkış Yap</button>
            </div>
          </div>
          <Link v-else :href="route('login')" class="text-gray-700 hover:text-emerald-600" title="Giriş Yap">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </Link>

          <!-- Mobile hamburger -->
          <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-md text-gray-700 hover:text-emerald-600 hover:bg-gray-100">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile menu -->
      <div v-show="mobileOpen" class="lg:hidden border-t border-gray-200 py-4">
        <div class="space-y-1">
          <Link :href="route('customer.dashboard')" @click="closeMobile" :class="mobileClass(isActive('customer.dashboard'))">Dashboard</Link>
          <Link :href="route('customer.arama')" @click="closeMobile" :class="mobileClass(isActive('customer.arama'))" class="flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span>Arama</span>
          </Link>
          <Link :href="route('customer.urunler')" @click="closeMobile" :class="mobileClass(isActive('customer.urunler'))">Ürünler</Link>
          <Link :href="route('customer.siparislerim')" @click="closeMobile" :class="mobileClass(isActive('customer.siparislerim'))">Siparişlerim</Link>
          <Link :href="route('customer.favorilerim')" @click="closeMobile" :class="mobileClass(isActive('customer.favorilerim'))" class="flex items-center justify-between">
            <span>Favorilerim</span>
            <span v-if="favoritesCount > 0" class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700 border border-red-200">
              {{ favoritesCount }}
            </span>
          </Link>
          <Link :href="route('customer.sepetim')" @click="closeMobile" :class="mobileClass(isActive('customer.sepetim'))" class="flex items-center justify-between">
            <span>Sepetim</span>
            <span v-if="cartCount > 0" class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 border border-blue-200">
              {{ cartCount }}
            </span>
          </Link>
          <Link :href="route('customer.destek-taleplerim')" @click="closeMobile" :class="mobileClass(isActive('customer.destek-taleplerim'))">Destek Taleplerim</Link>
          <Link :href="route('addresses.index')" @click="closeMobile" :class="mobileClass(isActive('addresses.index'))">Adreslerim</Link>
          <Link :href="route('customer.profilim')" @click="closeMobile" :class="mobileClass(isActive('customer.profilim'))">Profilim</Link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  user: { type: Object, default: null },
  companyInfo: { type: Object, default: () => ({}) },
});

const mobileOpen = ref(false);
const activeDropdown = ref(null);
const favoritesCount = ref(0);
const cartCount = ref(0);
const avatarOverrideUrl = ref(null);

const toggleDropdown = (name) => {
  activeDropdown.value = activeDropdown.value === name ? null : name;
};

// Helpers
const isActive = (name) => {
  try { return route().current(name); } catch (e) { return false; }
};
const navClass = (active) => `text-sm font-medium px-3 py-2 rounded-md transition-colors ${active ? 'text-emerald-700 bg-emerald-50' : 'text-gray-700 hover:text-emerald-600 hover:bg-emerald-50'}`;
const mobileClass = (active) => `block px-3 py-2 text-base font-medium rounded-md ${active ? 'text-emerald-700 bg-emerald-50' : 'text-gray-700 hover:text-emerald-600 hover:bg-gray-50'}`;
const closeMobile = () => { mobileOpen.value = false; };

const closeDropdowns = (event) => {
  if (!event.target.closest('.relative')) {
    activeDropdown.value = null;
  }
};

const logout = () => { window.location.href = '/logout'; };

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

// Favorites count logic
const parseFavoritesTotal = (payload) => {
  // Controller returns { success, data: paginator }
  // Laravel paginator JSON usually has total at data.total
  if (!payload) return 0;
  if (typeof payload?.data?.total === 'number') return payload.data.total;
  if (typeof payload?.data?.meta?.total === 'number') return payload.data.meta.total; // fallback in case wrapped
  if (typeof payload?.meta?.total === 'number') return payload.meta.total;
  if (Array.isArray(payload?.data)) return payload.data.length;
  return 0;
};

const loadFavoritesCount = async () => {
  try {
    const resp = await fetch('/favorites/my-favorites?limit=1', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      }
    });
    if (!resp.ok) return;
    const json = await resp.json();
    if (json?.success) {
      favoritesCount.value = parseFavoritesTotal(json);
    }
  } catch (_) { /* ignore */ }
};

const onFavoritesChanged = (e) => {
  // If delta provided, adjust locally; else reload count
  const delta = e?.detail?.delta;
  if (typeof delta === 'number') {
    favoritesCount.value = Math.max(0, (favoritesCount.value || 0) + delta);
  } else {
    loadFavoritesCount();
  }
};

// Cart count logic
const loadCartCount = async () => {
  try {
    const resp = await fetch('/cart/count', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      }
    });
    if (!resp.ok) return;
    const json = await resp.json();
    if (json?.success && typeof json?.data?.count === 'number') {
      cartCount.value = json.data.count;
    }
  } catch (_) { /* ignore */ }
};

const onCartChanged = (e) => {
  // If delta provided, adjust locally; else reload count
  const delta = e?.detail?.delta;
  if (typeof delta === 'number') {
    cartCount.value = Math.max(0, (cartCount.value || 0) + delta);
  } else {
    loadCartCount();
  }
};

onMounted(() => {
  loadFavoritesCount();
  loadCartCount();
  window.addEventListener('favorites:changed', onFavoritesChanged);
  window.addEventListener('cart:changed', onCartChanged);
});

onUnmounted(() => {
  window.removeEventListener('favorites:changed', onFavoritesChanged);
  window.removeEventListener('cart:changed', onCartChanged);
});
</script>
