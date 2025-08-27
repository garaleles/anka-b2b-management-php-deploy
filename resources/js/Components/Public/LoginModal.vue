<template>
  <Modal :show="show" @close="closeModal" max-width="md">
    <div class="p-6">
      <!-- Logo -->
      <div class="flex justify-center mb-6">
        <img 
          :src="companyInfo.logo || '/assets/images/noImage.png'" 
          :alt="companyInfo.name || 'Logo'"
          class="h-16 w-16 object-contain"
        />
      </div>

      <!-- Başlık -->
      <h2 class="text-2xl font-bold text-center text-gray-900 mb-6">
        GİRİŞ YAP
      </h2>

      <!-- Login Form -->
      <form @submit.prevent="submit" class="space-y-4">
        <!-- E-posta -->
        <div>
          <InputLabel for="email" value="E-posta Adresi" />
          <TextInput
            id="email"
            v-model="form.email"
            type="email"
            class="mt-1 block w-full"
            required
            autofocus
            autocomplete="username"
          />
          <InputError class="mt-2" :message="form.errors.email" />
        </div>

        <!-- Şifre -->
        <div>
          <InputLabel for="password" value="Şifre" />
          <div class="relative">
            <TextInput
              id="password"
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              class="mt-1 block w-full pr-10"
              required
              autocomplete="current-password"
            />
            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute inset-y-0 right-0 pr-3 flex items-center"
            >
              <svg 
                class="h-5 w-5 text-gray-400 hover:text-gray-600" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path 
                  v-if="!showPassword"
                  stroke-linecap="round" 
                  stroke-linejoin="round" 
                  stroke-width="2" 
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" 
                />
                <path 
                  v-else
                  stroke-linecap="round" 
                  stroke-linejoin="round" 
                  stroke-width="2" 
                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" 
                />
              </svg>
            </button>
          </div>
          <InputError class="mt-2" :message="form.errors.password" />
        </div>

        <!-- Giriş Butonu -->
        <div class="flex justify-center pt-4">
          <PrimaryButton 
            class="w-full justify-center bg-primary-blue hover:bg-blue-700" 
            :class="{ 'opacity-25': form.processing }" 
            :disabled="form.processing"
          >
            Giriş Yap
          </PrimaryButton>
        </div>
      </form>

      <!-- Alt Link -->
      <div class="mt-6 text-center">
        <Link 
          :href="route('public.work-with-us')"
          class="text-sm text-primary-blue hover:text-blue-700 underline"
          @click="closeModal"
        >
          Bizimle çalışmıyor musunuz?
        </Link>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  companyInfo: {
    type: Object,
    default: () => ({})
  }
});

const emit = defineEmits(['update:show']);

const showPassword = ref(false);

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = async () => {
  // Inertia form kullan - en basit çözüm
  form.post(route('login'), {
    onSuccess: () => {
      form.reset();
      closeModal();
    },
    onError: () => {
      form.reset('password');
    }
  });
};

const closeModal = () => {
  emit('update:show', false);
  form.reset();
  form.clearErrors();
};
</script>
