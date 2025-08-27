<template>
  <PublicLayout>
    <Head title="Bizimle Çalışın" />
    
    <div class="min-h-screen py-16">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Başlık -->
        <div class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Bizimle Çalışın
          </h1>
          <div class="w-24 h-1 bg-primary-green mx-auto mb-6"></div>
          <p class="text-xl text-white/90 max-w-2xl mx-auto">
            İş ortaklığı fırsatları için bizimle iletişime geçin. Formu doldurun, size en kısa sürede dönüş yapalım.
          </p>
        </div>

        <!-- Form Kartı -->
        <div class="bg-white rounded-lg shadow-xl p-8 md:p-12">
          <form @submit.prevent="submit" class="space-y-6">
            <!-- Firma Adı -->
            <div>
              <InputLabel for="company_name" value="Firma Adı (Opsiyonel)" />
              <TextInput
                id="company_name"
                v-model="form.company_name"
                type="text"
                class="mt-1 block w-full"
                placeholder="Firma adınızı giriniz"
              />
              <InputError class="mt-2" :message="form.errors.company_name" />
            </div>

            <!-- Ad ve Soyad -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <InputLabel for="first_name" value="Adı *" />
                <TextInput
                  id="first_name"
                  v-model="form.first_name"
                  type="text"
                  class="mt-1 block w-full"
                  required
                  placeholder="Adınızı giriniz"
                />
                <InputError class="mt-2" :message="form.errors.first_name" />
              </div>

              <div>
                <InputLabel for="last_name" value="Soyadı *" />
                <TextInput
                  id="last_name"
                  v-model="form.last_name"
                  type="text"
                  class="mt-1 block w-full"
                  required
                  placeholder="Soyadınızı giriniz"
                />
                <InputError class="mt-2" :message="form.errors.last_name" />
              </div>
            </div>

            <!-- E-posta ve Telefon -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <InputLabel for="email" value="E-posta *" />
                <TextInput
                  id="email"
                  v-model="form.email"
                  type="email"
                  class="mt-1 block w-full"
                  required
                  placeholder="ornek@email.com"
                />
                <InputError class="mt-2" :message="form.errors.email" />
              </div>

              <div>
                <InputLabel for="phone" value="Telefon *" />
                <TextInput
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  class="mt-1 block w-full"
                  required
                  placeholder="0555 123 45 67"
                />
                <InputError class="mt-2" :message="form.errors.phone" />
              </div>
            </div>

            <!-- Vergi Dairesi ve Vergi Numarası -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <InputLabel for="tax_office" value="Vergi Dairesi" />
                <TextInput
                  id="tax_office"
                  v-model="form.tax_office"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="Vergi dairenizi giriniz"
                />
                <InputError class="mt-2" :message="form.errors.tax_office" />
              </div>

              <div>
                <InputLabel for="tax_number" value="Vergi Numarası" />
                <TextInput
                  id="tax_number"
                  v-model="form.tax_number"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="Vergi numaranızı giriniz"
                />
                <InputError class="mt-2" :message="form.errors.tax_number" />
              </div>
            </div>

            <!-- Adres -->
            <div>
              <InputLabel for="address" value="Adres" />
              <textarea
                id="address"
                v-model="form.address"
                rows="3"
                class="mt-1 block w-full border-gray-300 focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm"
                placeholder="Adresinizi giriniz"
              ></textarea>
              <InputError class="mt-2" :message="form.errors.address" />
            </div>

            <!-- İlçe, Şehir, Posta Kodu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div>
                <InputLabel for="district" value="İlçe" />
                <TextInput
                  id="district"
                  v-model="form.district"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="İlçenizi giriniz"
                />
                <InputError class="mt-2" :message="form.errors.district" />
              </div>

              <div>
                <InputLabel for="city" value="Şehir" />
                <TextInput
                  id="city"
                  v-model="form.city"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="Şehrinizi giriniz"
                />
                <InputError class="mt-2" :message="form.errors.city" />
              </div>

              <div>
                <InputLabel for="postal_code" value="Posta Kodu" />
                <TextInput
                  id="postal_code"
                  v-model="form.postal_code"
                  type="text"
                  class="mt-1 block w-full"
                  placeholder="34000"
                />
                <InputError class="mt-2" :message="form.errors.postal_code" />
              </div>
            </div>

            <!-- Not -->
            <div>
              <InputLabel for="message" value="Not / Mesajınız" />
              <textarea
                id="message"
                v-model="form.message"
                rows="5"
                class="mt-1 block w-full border-gray-300 focus:border-primary-blue focus:ring-primary-blue rounded-md shadow-sm"
                placeholder="Bizimle çalışmak istediğiniz konular, sorularınız veya özel notlarınızı buraya yazabilirsiniz..."
              ></textarea>
              <InputError class="mt-2" :message="form.errors.message" />
            </div>

            <!-- KVKK Onayı -->
            <div class="flex items-start space-x-3">
              <Checkbox
                id="kvkk_consent"
                v-model:checked="form.kvkk_consent"
                class="mt-1"
              />
              <label for="kvkk_consent" class="text-sm text-gray-700">
                <span class="font-medium">KVKK Aydınlatma Metni</span>'ni okudum, anladım ve kişisel verilerimin işlenmesine onay veriyorum. *
                <Link 
                  :href="route('public.corporate-page', 'kvkk')"
                  target="_blank"
                  class="text-primary-blue hover:text-blue-700 underline ml-1"
                >
                  Metni okumak için tıklayın
                </Link>
              </label>
            </div>
            <InputError class="mt-2" :message="form.errors.kvkk_consent" />

            <!-- Gönder Butonu -->
            <div class="flex justify-center pt-6">
              <PrimaryButton 
                class="bg-primary-green hover:bg-green-600 px-8 py-3 text-lg"
                :class="{ 'opacity-25': form.processing }" 
                :disabled="form.processing"
              >
                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ form.processing ? 'Gönderiliyor...' : 'Mesajı Gönder' }}
              </PrimaryButton>
            </div>
          </form>
        </div>

        <!-- Alt Bilgi -->
        <div class="mt-12 text-center">
          <div class="bg-white/10 rounded-lg p-6">
            <h3 class="text-xl font-semibold text-white mb-3">
              Diğer İletişim Yolları
            </h3>
            <p class="text-white/90 mb-4">
              Formu doldurmak istemiyorsanız, doğrudan bizimle iletişime geçebilirsiniz.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
              <Link 
                :href="route('public.contact')"
                class="inline-block bg-white text-primary-blue hover:bg-gray-100 font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
              >
                İletişim Sayfası
              </Link>
              <a 
                v-if="companyInfo.phone"
                :href="`tel:${companyInfo.phone}`"
                class="inline-block bg-primary-blue hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200"
              >
                {{ companyInfo.phone }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </PublicLayout>
</template>

<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Toaster from '@/Components/Toaster.vue';
import { ref } from 'vue';

defineProps({
  companyInfo: {
    type: Object,
    default: () => ({})
  }
});

const form = useForm({
  company_name: '',
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  tax_office: '',
  tax_number: '',
  address: '',
  district: '',
  city: '',
  postal_code: '',
  message: '',
  kvkk_consent: false,
});

// Kendi toaster ref'imizi oluşturalım
const toaster = ref(null);

const submit = () => {
  form.post(route('public.work-with-us.store'), {
    onSuccess: () => {
      form.reset();
      // Başarı mesajını toaster ile göster
      if (toaster?.value) {
        toaster.value.success('Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.');
      }
    },
    onError: (errors) => {
      // Hata mesajını toaster ile göster
      if (toaster?.value) {
        if (errors.error) {
          toaster.value.error(errors.error);
        } else {
          toaster.value.error('Mesaj gönderilirken bir hata oluştu.');
        }
      }
    },
  });
};
</script>
