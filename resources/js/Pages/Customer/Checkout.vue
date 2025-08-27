<template>
  <CustomerLayout>
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Sipariş Tamamla</h1>
              <p class="mt-1 text-sm text-gray-600">Siparişinizi tamamlamak için gerekli bilgileri doldurun</p>
            </div>
            <div class="flex items-center space-x-4">
              <Link
                :href="route('customer.sepetim')"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Sepete Dön
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
      <div class="max-w-4xl mx-auto">
        <!-- Progress Steps -->
        <div class="mb-8">
          <div class="flex items-center justify-center">
            <div class="flex items-center space-x-4">
              <div class="flex items-center">
                <div :class="currentStep >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600'" class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium">
                  1
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Teslimat Adresi</span>
              </div>
              <div class="w-16 h-0.5 bg-gray-300"></div>
              <div class="flex items-center">
                <div :class="currentStep >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600'" class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium">
                  2
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Ödeme Yöntemi</span>
              </div>
              <div class="w-16 h-0.5 bg-gray-300"></div>
              <div class="flex items-center">
                <div :class="currentStep >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600'" class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium">
                  3
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Sipariş Onayı</span>
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Main Content -->
          <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
              <!-- Step 1: Shipping Address -->
              <div v-if="currentStep === 1" class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-6">Teslimat Adresi</h2>
                
                <!-- Address Selection Dropdown -->
                <div v-if="addresses.length > 0" class="mb-6">
                  <label class="block text-sm font-medium text-gray-700 mb-3">Teslimat Adresi Seçin</label>
                  <select
                    v-model="selectedAddressId"
                    @change="onAddressChange"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  >
                    <option value="">Adres seçiniz...</option>
                    <option 
                      v-for="address in addresses" 
                      :key="address.id" 
                      :value="address.id"
                    >
                      {{ address.address_name }} - {{ address.name }} {{ address.lastname }}
                      {{ address.is_default ? ' (Varsayılan)' : '' }}
                    </option>
                  </select>
                  
                  <!-- Selected Address Display -->
                  <div v-if="selectedAddress" class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center space-x-2 mb-2">
                      <h4 class="font-medium text-gray-900">{{ selectedAddress.address_name }}</h4>
                      <span v-if="selectedAddress.is_default" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                        Varsayılan
                      </span>
                    </div>
                    <p class="text-sm text-gray-600">{{ selectedAddress.name }} {{ selectedAddress.lastname }}</p>
                    <p class="text-sm text-gray-600">{{ selectedAddress.address }}</p>
                    <p class="text-sm text-gray-600">{{ selectedAddress.district }}, {{ selectedAddress.city }} {{ selectedAddress.postal_code }}</p>
                    <p class="text-sm text-gray-600">{{ selectedAddress.phone }}</p>
                  </div>
                </div>

                <!-- New Address Button -->
                <div class="mb-6">
                  <button
                    @click="showAddressForm = !showAddressForm"
                    type="button"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ addresses.length > 0 ? 'Farklı Adres Oluştur' : 'Yeni Adres Oluştur' }}
                  </button>
                </div>

                <!-- Address Form -->
                <div v-if="showAddressForm || addresses.length === 0" class="border-t pt-6">
                  <h3 class="text-md font-medium text-gray-900 mb-4">{{ addresses.length > 0 ? 'Yeni Adres' : 'Adres Bilgileri' }}</h3>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Adres Adı</label>
                      <input
                        v-model="newAddress.address_name"
                        type="text"
                        placeholder="Ev, İş, vb."
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Ad</label>
                      <input
                        v-model="newAddress.name"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Soyad</label>
                      <input
                        v-model="newAddress.lastname"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Telefon</label>
                      <input
                        v-model="newAddress.phone"
                        type="tel"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-gray-700 mb-1">Adres</label>
                      <textarea
                        v-model="newAddress.address"
                        rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      ></textarea>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">İlçe</label>
                      <input
                        v-model="newAddress.district"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">İl</label>
                      <input
                        v-model="newAddress.city"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Posta Kodu</label>
                      <input
                        v-model="newAddress.postal_code"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                  </div>
                  <div class="mt-4 flex items-center">
                    <input
                      v-model="newAddress.is_default"
                      type="checkbox"
                      class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    />
                    <label class="ml-2 block text-sm text-gray-900">Bu adresi varsayılan adresim yap</label>
                  </div>
                  
                  <!-- Save Address Button -->
                  <div class="mt-6 flex justify-end space-x-3">
                    <button
                      @click="showAddressForm = false"
                      type="button"
                      class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                    >
                      İptal
                    </button>
                    <button
                      @click="saveNewAddress"
                      :disabled="!isNewAddressValid || savingAddress"
                      type="button"
                      class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      <svg v-if="savingAddress" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      {{ savingAddress ? 'Kaydediliyor...' : 'Adresi Kaydet' }}
                    </button>
                  </div>
                </div>

                <!-- Step 1 Actions -->
                <div class="flex justify-end mt-6 pt-6 border-t">
                  <button
                    @click="nextStep"
                    :disabled="!canProceedFromStep1"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    Devam Et
                  </button>
                </div>
              </div>

              <!-- Step 2: Payment Method -->
              <div v-if="currentStep === 2" class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-6">Ödeme Yöntemi</h2>
                
                <div class="space-y-4">
                  <div
                    v-for="(label, method) in paymentMethods"
                    :key="method"
                    @click="selectedPaymentMethod = method"
                    class="border rounded-lg p-4 cursor-pointer transition-colors"
                    :class="selectedPaymentMethod === method ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'"
                  >
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-3">
                        <input
                          type="radio"
                          :checked="selectedPaymentMethod === method"
                          class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                        />
                        <div>
                          <h3 class="font-medium text-gray-900">{{ label }}</h3>
                          <p class="text-sm text-gray-600 mt-1">
                            <span v-if="method === 'cari_hesap'">Açık cari hesaba istinaden, daha sonra ödenebilecek şekilde</span>
                            <span v-else-if="method === 'havale'">Sipariş numarası eklenerek havale/EFT ile ödeme</span>
                            <span v-else-if="method === 'kredi_karti'">Kredi kartı ile anında ödeme</span>
                          </p>
                        </div>
                      </div>
                      <div class="flex-shrink-0">
                        <svg v-if="method === 'cari_hesap'" class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <svg v-else-if="method === 'bank_transfer'" class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <svg v-else-if="method === 'kredi_karti'" class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Credit Card Form -->
                <div v-if="selectedPaymentMethod === 'kredi_karti'" class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                  <h3 class="font-medium text-gray-900 mb-4">Kredi Kartı Bilgileri</h3>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-gray-700 mb-1">Kart Üzerindeki İsim</label>
                      <input
                        v-model="creditCard.cardHolderName"
                        type="text"
                        placeholder="Ad Soyad"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-gray-700 mb-1">Kart Numarası</label>
                      <input
                        v-model="creditCard.cardNumber"
                        type="text"
                        placeholder="1234 5678 9012 3456"
                        maxlength="19"
                        @input="formatCardNumber"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Son Kullanma Tarihi</label>
                      <div class="grid grid-cols-2 gap-2">
                        <select
                          v-model="creditCard.expireMonth"
                          class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                          <option value="">Ay</option>
                          <option v-for="month in 12" :key="month" :value="month.toString().padStart(2, '0')">
                            {{ month.toString().padStart(2, '0') }}
                          </option>
                        </select>
                        <select
                          v-model="creditCard.expireYear"
                          class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                          <option value="">Yıl</option>
                          <option v-for="year in 10" :key="year" :value="(new Date().getFullYear() + year - 1).toString()">
                            {{ new Date().getFullYear() + year - 1 }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">CVC</label>
                      <input
                        v-model="creditCard.cvc"
                        type="text"
                        placeholder="123"
                        maxlength="4"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      />
                    </div>
                  </div>
                </div>

                <!-- Step 2 Actions -->
                <div class="flex justify-between mt-6 pt-6 border-t">
                  <button
                    @click="prevStep"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    Geri
                  </button>
                  <button
                    @click="nextStep"
                    :disabled="!selectedPaymentMethod"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    Devam Et
                  </button>
                </div>
              </div>

              <!-- Step 3: Order Confirmation -->
              <div v-if="currentStep === 3" class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-6">Sipariş Onayı</h2>
                
                <!-- Order Summary -->
                <div class="space-y-6">
                  <!-- Shipping Address Summary -->
                  <div class="border-b pb-4">
                    <h3 class="font-medium text-gray-900 mb-2">Teslimat Adresi</h3>
                    <div class="text-sm text-gray-600">
                      <p class="font-medium">{{ finalShippingAddress.address_name }}</p>
                      <p>{{ finalShippingAddress.name }} {{ finalShippingAddress.lastname }}</p>
                      <p>{{ finalShippingAddress.address }}</p>
                      <p>{{ finalShippingAddress.district }}, {{ finalShippingAddress.city }} {{ finalShippingAddress.postal_code }}</p>
                      <p>{{ finalShippingAddress.phone }}</p>
                    </div>
                  </div>

                  <!-- Payment Method Summary -->
                  <div class="border-b pb-4">
                    <h3 class="font-medium text-gray-900 mb-2">Ödeme Yöntemi</h3>
                    <p class="text-sm text-gray-600">{{ paymentMethods[selectedPaymentMethod] }}</p>
                    
                    <!-- Credit Card Summary -->
                    <div v-if="selectedPaymentMethod === 'kredi_karti'" class="mt-3 p-3 bg-gray-50 rounded-lg">
                      <h4 class="text-sm font-medium text-gray-900 mb-2">Kredi Kartı Bilgileri</h4>
                      <div class="text-sm text-gray-600 space-y-1">
                        <p><span class="font-medium">Kart Sahibi:</span> {{ creditCard.cardHolderName }}</p>
                        <p><span class="font-medium">Kart Numarası:</span> **** **** **** {{ creditCard.cardNumber.slice(-4) }}</p>
                        <p><span class="font-medium">Son Kullanma:</span> {{ creditCard.expireMonth }}/{{ creditCard.expireYear }}</p>
                      </div>
                    </div>
                  </div>

                  <!-- Notes -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sipariş Notu (Opsiyonel)</label>
                    <textarea
                      v-model="orderNotes"
                      rows="3"
                      placeholder="Siparişiniz hakkında özel bir notunuz varsa buraya yazabilirsiniz..."
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    ></textarea>
                  </div>
                </div>

                <!-- Step 3 Actions -->
                <div class="flex justify-between mt-6 pt-6 border-t">
                  <button
                    @click="prevStep"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    Geri
                  </button>
                  <button
                    @click="submitOrder"
                    :disabled="submitting"
                    class="px-6 py-2 bg-green-600 text-white rounded-md font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center"
                  >
                    <svg v-if="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ submitting ? 'İşleniyor...' : 'Siparişi Onayla' }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Summary Sidebar -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 sticky top-6">
              <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Sipariş Özeti</h2>
              </div>
              
              <div class="p-6 space-y-4">

                
                <!-- Cart Items -->
                <div class="space-y-3">
                  <div
                    v-for="item in cartItems"
                    :key="item.id"
                    class="flex items-center space-x-3"
                  >
                    <div class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-lg overflow-hidden">
                      <img
                        v-if="item.product?.main_image"
                        :src="item.product.main_image"
                        :alt="item.product.name"
                        class="w-full h-full object-cover"
                      />
                      <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                      </div>
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-medium text-gray-900 truncate">{{ item.product?.name }}</p>
                      <p class="text-xs text-gray-500">{{ item.quantity }} adet</p>
                    </div>
                    <div class="flex-shrink-0">
                      <p class="text-sm font-medium text-gray-900">{{ formatPrice(item.unit_price * item.quantity) }}</p>
                    </div>
                  </div>
                </div>

                <div class="border-t pt-4 space-y-2">
                  <!-- Ara Toplam -->
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Ara Toplam:</span>
                    <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.subtotal) }}</span>
                  </div>

                  <!-- İskontolar Toplamı -->
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">İskontolar:</span>
                    <span class="font-medium text-red-600">-{{ formatPrice(cartSummary.total_discounts || 0) }}</span>
                  </div>

                  <!-- Net Toplam -->
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Net Toplam:</span>
                    <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.net_total || 0) }}</span>
                  </div>

                  <!-- KDV Toplam (sadece KDV hariç durumda göster) -->
                  <div v-if="!companyInfo.vat_included" class="flex justify-between text-sm">
                    <span class="text-gray-600">KDV:</span>
                    <span class="font-medium text-gray-900">{{ formatPrice(cartSummary.vat_total || 0) }}</span>
                  </div>

                  <!-- Kargo -->
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Kargo:</span>
                    <span class="font-medium" :class="(cartSummary.shipping_cost || 0) > 0 ? 'text-gray-900' : 'text-green-600'">
                      {{ (cartSummary.shipping_cost || 0) > 0 ? formatPrice(cartSummary.shipping_cost) : 'Ücretsiz' }}
                    </span>
                  </div>

                  <div class="border-t pt-2">
                    <!-- Genel Toplam -->
                    <div class="flex justify-between text-lg font-bold">
                      <span class="text-gray-900">Toplam:</span>
                      <span class="text-green-600">{{ formatPrice(cartSummary.grand_total || 0) }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toaster -->
    <Toaster ref="toaster" />
  </CustomerLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import CustomerLayout from '@/Layouts/CustomerLayout.vue'
import Toaster from '@/Components/Toaster.vue'

// Props
const props = defineProps({
  cartItems: Array,
  cartSummary: Object,
  addresses: Array,
  defaultAddress: Object,
  companyInfo: Object,
  currentUser: Object,
  paymentMethods: Object,
})

// Reactive state
const currentStep = ref(1)
const selectedAddress = ref(null)
const selectedAddressId = ref('')
const selectedPaymentMethod = ref('')
const showAddressForm = ref(false)
const submitting = ref(false)
const savingAddress = ref(false)
const orderNotes = ref('')

// Credit card form
const creditCard = reactive({
  cardHolderName: '',
  cardNumber: '',
  expireMonth: '',
  expireYear: '',
  cvc: ''
})

// Toast reference
const toaster = ref(null)

// New address form
const newAddress = reactive({
  address_name: '',
  name: props.currentUser?.name || '',
  lastname: props.currentUser?.lastname || '',
  phone: '',
  address: '',
  district: '',
  city: '',
  postal_code: '',
  is_default: false
})

// Computed
const canProceedFromStep1 = computed(() => {
  if (showAddressForm.value || props.addresses.length === 0) {
    // Yeni adres formu doldurulmalı
    return newAddress.address_name && 
           newAddress.name && 
           newAddress.lastname && 
           newAddress.phone && 
           newAddress.address && 
           newAddress.district && 
           newAddress.city
  } else {
    // Mevcut adreslerden biri seçilmeli
    return selectedAddress.value !== null
  }
})

const finalShippingAddress = computed(() => {
  if (showAddressForm.value || props.addresses.length === 0) {
    return newAddress
  } else {
    return selectedAddress.value
  }
})

const isNewAddressValid = computed(() => {
  return newAddress.address_name && 
         newAddress.name && 
         newAddress.lastname && 
         newAddress.phone && 
         newAddress.address && 
         newAddress.district && 
         newAddress.city
})

const isCreditCardValid = computed(() => {
  if (selectedPaymentMethod.value !== 'kredi_karti') return true
  
  return creditCard.cardHolderName && 
         creditCard.cardNumber && 
         creditCard.expireMonth && 
         creditCard.expireYear && 
         creditCard.cvc &&
         creditCard.cardNumber.replace(/\s/g, '').length >= 16 &&
         creditCard.cvc.length >= 3
})

// Methods
const selectAddress = (address) => {
  selectedAddress.value = address
  selectedAddressId.value = address.id
  showAddressForm.value = false
}

const onAddressChange = () => {
  if (selectedAddressId.value) {
    const address = props.addresses.find(addr => addr.id === selectedAddressId.value)
    if (address) {
      selectedAddress.value = address
      showAddressForm.value = false
    }
  } else {
    selectedAddress.value = null
  }
}

const formatCardNumber = (event) => {
  let value = event.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '')
  let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value
  if (formattedValue.length > 19) formattedValue = formattedValue.substring(0, 19)
  creditCard.cardNumber = formattedValue
}

const saveNewAddress = async () => {
  if (!isNewAddressValid.value) return

  savingAddress.value = true
  
  try {
    const response = await fetch(route('addresses.store'), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify({
        ...newAddress,
        user_id: props.currentUser.id
      })
    })

    const data = await response.json()

    if (data.success) {
      // Yeni adresi listeye ekle
      props.addresses.push(data.data)
      
      // Yeni adresi seç
      selectedAddress.value = data.data
      selectedAddressId.value = data.data.id
      
      // Formu temizle ve kapat
      Object.keys(newAddress).forEach(key => {
        if (key === 'name') {
          newAddress[key] = props.currentUser?.name || ''
        } else if (key === 'lastname') {
          newAddress[key] = props.currentUser?.lastname || ''
        } else if (key === 'is_default') {
          newAddress[key] = false
        } else {
          newAddress[key] = ''
        }
      })
      showAddressForm.value = false
      
      toaster.value?.success('Adres başarıyla kaydedildi')
    } else {
      throw new Error(data.message || 'Adres kaydedilirken hata oluştu')
    }
  } catch (error) {
    console.error('Error saving address:', error)
    toaster.value?.error(error.message || 'Adres kaydedilirken hata oluştu')
  } finally {
    savingAddress.value = false
  }
}

const nextStep = () => {
  if (currentStep.value === 2 && selectedPaymentMethod.value === 'kredi_karti') {
    if (!isCreditCardValid.value) {
      toaster.value?.error('Lütfen tüm kredi kartı bilgilerini eksiksiz doldurun')
      return
    }
  }
  
  if (currentStep.value < 3) {
    currentStep.value++
  }
}

const prevStep = () => {
  if (currentStep.value > 1) {
    currentStep.value--
  }
}

const submitOrder = async () => {
  submitting.value = true
  
  try {
    // Kredi kartı bilgilerini kontrol et
    if (selectedPaymentMethod.value === 'kredi_karti' && !isCreditCardValid.value) {
      toaster.value?.error('Lütfen tüm kredi kartı bilgilerini eksiksiz doldurun')
      return
    }
    
    const orderData = {
      shipping_address: finalShippingAddress.value,
      payment_method: selectedPaymentMethod.value,
      notes: orderNotes.value || null
    }
    
    // Kredi kartı bilgilerini ekle
    if (selectedPaymentMethod.value === 'kredi_karti') {
      console.log('Adding credit card data:', creditCard)
      orderData.credit_card = {
        cardHolderName: creditCard.cardHolderName,
        cardNumber: creditCard.cardNumber.replace(/\s/g, ''),
        expireMonth: creditCard.expireMonth,
        expireYear: creditCard.expireYear,
        cvc: creditCard.cvc
      }
      console.log('Final order data with credit card:', orderData)
    }

    const response = await fetch(route('customer.checkout.store'), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify(orderData)
    })

    const data = await response.json()

    if (data.success) {
      // Kredi kartı ödemesi için Iyzipay entegrasyonu
      if (data.use_iyzipay) {
        toaster.value?.success('Kredi kartı ödeme formu açılıyor...')
        
        // Ödeme verilerini session storage'a kaydet (callback için)
        const paymentSessionData = {
          user_id: props.currentUser.id,
          shipping_address: finalShippingAddress.value,
          payment_method: selectedPaymentMethod.value,
          notes: orderNotes.value,
          cart_summary: props.cartSummary,
          order_items: props.cartItems.map(item => ({
            product_id: item.product_id,
            product_name: item.product?.name || 'Ürün',
            quantity: item.quantity,
            unit_price: item.unit_price,
            total_price: item.unit_price * item.quantity
          })),
          credit_card: selectedPaymentMethod.value === 'kredi_karti' ? creditCard : null
        }
        
        sessionStorage.setItem('iyzipay_payment_data', JSON.stringify(paymentSessionData))
        
        // Iyzipay 3D Secure HTML content'ini render et
        const paymentData = data.payment_data
        console.log('Payment data received:', paymentData)
        
        if (paymentData && paymentData.threeds_url) {
          // 3D Secure HTML content'ini aynı pencerede göster
          document.open()
          document.write(paymentData.threeds_url)
          document.close()
        } else {
          console.error('Payment data structure:', data)
          throw new Error('3D Secure verisi alınamadı')
        }
        return
      }
      
      // Diğer ödeme yöntemleri için success sayfasına yönlendir
      toaster.value?.success('Siparişiniz başarıyla oluşturuldu')
      
      // Sepet temizlendiği için navbar'ı güncelle
      window.dispatchEvent(new CustomEvent('cart:changed'))
      
      // Success sayfasına yönlendir
      router.visit(route('customer.checkout.success', { order: data.data.order_id }))
    } else {
      throw new Error(data.message || 'Sipariş oluşturulurken hata oluştu')
    }
  } catch (error) {
    console.error('Error submitting order:', error)
    toaster.value?.error(error.message || 'Sipariş oluşturulurken hata oluştu')
  } finally {
    submitting.value = false
  }
}

// Helper methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('tr-TR', {
    style: 'currency',
    currency: 'TRY'
  }).format(price || 0)
}

// Initialize
onMounted(() => {
  // Varsayılan adresi seç
  if (props.defaultAddress) {
    selectedAddress.value = props.defaultAddress
    selectedAddressId.value = props.defaultAddress.id
  } else if (props.addresses.length > 0) {
    selectedAddress.value = props.addresses[0]
    selectedAddressId.value = props.addresses[0].id
  } else {
    showAddressForm.value = true
  }
})
</script>