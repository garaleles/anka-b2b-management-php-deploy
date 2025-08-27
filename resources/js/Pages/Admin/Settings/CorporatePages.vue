<template>
  <AdminLayout>
    <div class="w-full py-8 px-4 lg:px-12">
      <div class="bg-white shadow rounded-lg w-full">
        <div class="flex justify-between items-center p-6 border-b">
          <h2 class="text-2xl font-bold">Kurumsal Sayfalar</h2>
          <div class="flex gap-2">
            <button @click="createDefaultPages" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
              Varsayılan Sayfaları Oluştur
            </button>
            <button @click="openCreateModal" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Yeni Sayfa Ekle</button>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Başlık</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Oluşturulma</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlemler</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="page in corporatePages" :key="page.id">
                <td class="px-6 py-4 whitespace-nowrap">{{ page.title }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ page.type_display }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="page.is_active ? 'text-green-600' : 'text-red-600'">
                    {{ page.is_active ? 'Aktif' : 'Pasif' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(page.created_at) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <button @click="openEditModal(page)" class="text-blue-600 hover:underline mr-2">Düzenle</button>
                  <button @click="confirmDelete(page)" class="text-red-600 hover:underline">Sil</button>
                </td>
              </tr>
              <tr v-if="corporatePages.length === 0">
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Kayıt bulunamadı.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- Modals ve Toaster burada olacak -->
      <EditCorporatePageModal v-if="showEditModal" :page="selectedPage" @close="closeEditModal" @updated="handleUpdate" />
      <CreateCorporatePageModal v-if="showCreateModal" @close="closeCreateModal" @created="handleCreate" />
      <ConfirmModal v-if="showConfirmModal" :title="'Silme Onayı'" :message="'Bu sayfayı silmek istediğinize emin misiniz?'" @confirm="deletePage" @cancel="closeConfirmModal" />

      <!-- Toaster - Brands sayfası gibi ref ile -->
      <Toaster ref="toaster" />
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import EditCorporatePageModal from '@/Components/EditCorporatePageModal.vue';
import CreateCorporatePageModal from '@/Components/CreateCorporatePageModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import Toaster from '@/Components/Toaster.vue';
import axios from 'axios';

const corporatePages = ref([]);
const showEditModal = ref(false);
const showCreateModal = ref(false);
const showConfirmModal = ref(false);
const selectedPage = ref(null);

// Toast reference - Brands sayfası gibi
const toaster = ref(null);

const fetchCorporatePages = async () => {
  try {
    const res = await axios.get('/corporate-pages');
    corporatePages.value = res.data.map(page => ({
      ...page,
      type_display: page.type_display || page.type
    }));
  } catch (err) {
    toaster.value?.error('Kurumsal sayfalar yüklenemedi.');
  }
};

onMounted(fetchCorporatePages);

const openEditModal = (page) => {
  selectedPage.value = page;
  showEditModal.value = true;
};
const closeEditModal = () => {
  showEditModal.value = false;
  selectedPage.value = null;
};
const handleUpdate = () => {
  toaster.value?.success('Sayfa başarıyla güncellendi.');
  fetchCorporatePages();
  closeEditModal();
};

const openCreateModal = () => {
  showCreateModal.value = true;
};
const closeCreateModal = () => {
  showCreateModal.value = false;
};
const handleCreate = () => {
  toaster.value?.success('Sayfa başarıyla oluşturuldu.');
  fetchCorporatePages();
  closeCreateModal();
};

const confirmDelete = (page) => {
  selectedPage.value = page;
  showConfirmModal.value = true;
};
const closeConfirmModal = () => {
  showConfirmModal.value = false;
  selectedPage.value = null;
};
const deletePage = async () => {
  try {
    await axios.delete(`/corporate-pages/${selectedPage.value.id}`);
    toaster.value?.success('Sayfa başarıyla silindi.');
    fetchCorporatePages();
  } catch (err) {
    toaster.value?.error('Sayfa silinemedi.');
  }
  closeConfirmModal();
};

const createDefaultPages = async () => {
  try {
    const res = await axios.post('/corporate-pages/initialize-defaults');
    toaster.value?.success(res.data.message || 'Varsayılan sayfalar oluşturuldu.');
    fetchCorporatePages();
  } catch (err) {
    toaster.value?.error(err.response?.data?.error || 'Varsayılan sayfalar oluşturulurken hata oluştu.');
  }
};

const formatDate = (dateStr) => {
  const d = new Date(dateStr);
  return d.toLocaleDateString('tr-TR', { year: 'numeric', month: 'short', day: 'numeric' });
};
</script>

<style scoped>
/* Responsive ve tam genişlik için ek stiller */
</style>
