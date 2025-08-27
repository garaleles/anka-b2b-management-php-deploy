<template>
  <transition name="modal" appear>
    <div
      v-if="show && unit"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="$emit('close')"
    >
      <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <transition name="modal-backdrop" appear>
          <div
            v-if="show"
            class="fixed inset-0 bg-black opacity-50"
            @click="$emit('close')"
          ></div>
        </transition>

        <transition name="modal-content" appear>
          <div
            v-if="show"
            class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
              <div class="flex items-center space-x-3">
                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                  <span class="text-lg font-bold text-blue-600">{{ unit.abbreviation }}</span>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">{{ unit.name }}</h3>
                  <p class="text-sm text-gray-500">Birim Detayları</p>
                </div>
              </div>
              
              <button
                @click="$emit('close')"
                class="text-gray-400 hover:text-gray-600 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>

            <!-- Content -->
            <div class="p-6 space-y-6">
              <!-- Basic Info -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">Temel Bilgiler</h4>
                  <dl class="space-y-2">
                    <div>
                      <dt class="text-sm text-gray-500">Birim Adı</dt>
                      <dd class="text-sm font-medium text-gray-900">{{ unit.name }}</dd>
                    </div>
                    <div>
                      <dt class="text-sm text-gray-500">Kısaltma</dt>
                      <dd class="text-sm font-medium text-gray-900">{{ unit.abbreviation }}</dd>
                    </div>
                    <div v-if="unit.description">
                      <dt class="text-sm text-gray-500">Açıklama</dt>
                      <dd class="text-sm text-gray-900">{{ unit.description }}</dd>
                    </div>
                    <div v-if="unit.type">
                      <dt class="text-sm text-gray-500">Tür</dt>
                      <dd>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                          {{ getUnitTypeLabel(unit.type) }}
                        </span>
                      </dd>
                    </div>
                  </dl>
                </div>

                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-3">Durum Bilgileri</h4>
                  <dl class="space-y-2">
                    <div>
                      <dt class="text-sm text-gray-500">Durum</dt>
                      <dd>
                        <span
                          :class="[
                            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                            unit.is_active
                              ? 'bg-green-100 text-green-800'
                              : 'bg-red-100 text-red-800'
                          ]"
                        >
                          {{ unit.is_active ? 'Aktif' : 'Pasif' }}
                        </span>
                      </dd>
                    </div>
                    <div>
                      <dt class="text-sm text-gray-500">Sıra Numarası</dt>
                      <dd class="text-sm font-medium text-gray-900">{{ unit.order || 0 }}</dd>
                    </div>
                    <div v-if="unit.icon">
                      <dt class="text-sm text-gray-500">İkon</dt>
                      <dd class="text-sm text-gray-900">{{ unit.icon }}</dd>
                    </div>
                  </dl>
                </div>
              </div>

              <!-- Unit Relationships -->
              <div>
                <h4 class="text-sm font-medium text-gray-900 mb-3">Birim İlişkileri</h4>
                
                <!-- Base Unit Info -->
                <div v-if="unit.base_unit" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                  <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                      <span class="text-sm font-bold text-blue-600">{{ unit.base_unit.abbreviation }}</span>
                    </div>
                    <div>
                      <p class="text-sm font-medium text-blue-900">Temel Birim: {{ unit.base_unit.name }}</p>
                      <p v-if="unit.conversion_factor" class="text-sm text-blue-700">
                        1 {{ unit.abbreviation }} = {{ unit.conversion_factor }} {{ unit.base_unit.abbreviation }}
                      </p>
                    </div>
                  </div>
                </div>

                <div v-else class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                  <div class="flex items-center space-x-3">
                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <p class="text-sm font-medium text-green-900">Bu bir temel birimdir</p>
                  </div>
                </div>

                <!-- Derived Units -->
                <div v-if="unit.derived_units && unit.derived_units.length > 0">
                  <h5 class="text-sm font-medium text-gray-700 mb-2">Türetilmiş Birimler</h5>
                  <div class="space-y-2">
                    <div
                      v-for="derivedUnit in unit.derived_units"
                      :key="derivedUnit.id"
                      class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg"
                    >
                      <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                          <span class="text-xs font-bold text-gray-600">{{ derivedUnit.abbreviation }}</span>
                        </div>
                        <div>
                          <p class="text-sm font-medium text-gray-900">{{ derivedUnit.name }}</p>
                          <p v-if="derivedUnit.conversion_factor" class="text-xs text-gray-500">
                            1 {{ derivedUnit.abbreviation }} = {{ derivedUnit.conversion_factor }} {{ unit.abbreviation }}
                          </p>
                        </div>
                      </div>
                      <span
                        :class="[
                          'inline-flex items-center px-2 py-1 rounded-full text-xs font-medium',
                          derivedUnit.is_active
                            ? 'bg-green-100 text-green-800'
                            : 'bg-red-100 text-red-800'
                        ]"
                      >
                        {{ derivedUnit.is_active ? 'Aktif' : 'Pasif' }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Creation Info -->
              <div>
                <h4 class="text-sm font-medium text-gray-900 mb-3">Sistem Bilgileri</h4>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div v-if="unit.created_by">
                    <dt class="text-sm text-gray-500">Oluşturan</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ unit.created_by.name }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm text-gray-500">Oluşturma Tarihi</dt>
                    <dd class="text-sm text-gray-900">{{ formatDate(unit.created_at) }}</dd>
                  </div>
                  <div v-if="unit.updated_by">
                    <dt class="text-sm text-gray-500">Son Güncelleyen</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ unit.updated_by.name }}</dd>
                  </div>
                  <div>
                    <dt class="text-sm text-gray-500">Son Güncelleme</dt>
                    <dd class="text-sm text-gray-900">{{ formatDate(unit.updated_at) }}</dd>
                  </div>
                </dl>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-100 bg-gray-50 rounded-b-lg">
              <button
                @click="$emit('close')"
                type="button"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
              >
                Kapat
              </button>
              <button
                @click="$emit('edit', unit)"
                type="button"
                class="px-4 py-2 text-sm font-medium text-white bg-yellow-600 border border-transparent rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors"
              >
                Düzenle
              </button>
              <button
                @click="$emit('delete', unit)"
                type="button"
                class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
              >
                Sil
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup>
defineProps({
  show: {
    type: Boolean,
    default: false
  },
  unit: {
    type: Object,
    default: null
  }
})

defineEmits(['close', 'edit', 'delete'])

// Unit type labels mapping
const unitTypeLabels = {
  'adet': 'Adet',
  'ağırlık': 'Ağırlık',
  'hacim': 'Hacim',
  'uzunluk': 'Uzunluk',
  'alan': 'Alan',
  'paket': 'Paket',
  'koli': 'Koli',
  'düzine': 'Düzine',
  'kutu': 'Kutu',
  'set': 'Set',
  'diğer': 'Diğer'
}

const getUnitTypeLabel = (type) => {
  return unitTypeLabels[type] || type
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('tr-TR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active,
.modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from,
.modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active,
.modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from,
.modal-content-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(-20px);
}
</style>
