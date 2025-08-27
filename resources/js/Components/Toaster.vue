<template>
  <div v-if="visible" class="fixed top-6 right-6 z-50">
    <div :class="toastClass" class="px-4 py-3 rounded shadow-lg flex items-center gap-2">
      <span v-if="icon" class="text-xl">{{ icon }}</span>
      <span>{{ message }}</span>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, getCurrentInstance, computed } from 'vue';

const visible = ref(false);
const message = ref('');
const type = ref('success');
const icon = ref('');
let timeoutId = null;

const toastClass = computed(() => {
  return type.value === 'error'
    ? 'bg-red-600 text-white'
    : 'bg-green-600 text-white';
});

function show(msg, toastType = 'success') {
  message.value = msg;
  type.value = toastType;
  icon.value = toastType === 'error' ? '❌' : '✅';
  visible.value = true;
  clearTimeout(timeoutId);
  timeoutId = setTimeout(() => {
    visible.value = false;
  }, 3000);
}

function success(msg) {
  show(msg, 'success');
}
function error(msg) {
  show(msg, 'error');
}

// Sadece defineExpose ile success ve error fonksiyonları dışa aktarılıyor
defineExpose({ success, error });
</script>

<style scoped>
</style>
