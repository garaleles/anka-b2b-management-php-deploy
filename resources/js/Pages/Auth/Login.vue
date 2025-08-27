<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// Toggle for showing/hiding password
const showPassword = ref(false);

const getCsrfToken = () => {
    if (typeof window !== 'undefined' && window.document) {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }
    return '';
};

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
        onSuccess: () => {
            // Force leaving the login page regardless of Inertia redirect handling
            window.location.assign('/');
        },
        onError: (errors) => {
            // Errors are handled by form validation
        }
    });
};
</script>

<template>
    <PublicLayout>
        <Head title="Giriş Yap" />

        <!-- Login Container -->
        <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8">
                <!-- Logo -->
                <div class="text-center">
                    <Link :href="route('public.home')" class="inline-block">
                        <img 
                            src="/assets/images/noImage.png" 
                            alt="Logo"
                            class="h-16 w-16 mx-auto object-contain"
                        />
                    </Link>
                    <h2 class="mt-6 text-3xl font-bold text-white">
                        Giriş Yap
                    </h2>
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-4 text-sm font-medium text-green-600 text-center">
                    {{ status }}
                </div>

                <!-- Login Form -->
                <form @submit.prevent="submit" class="mt-8 space-y-6">
                    <div class="space-y-4">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-white">E-posta Adresi</label>
                            <TextInput
                                id="email"
                                type="email"
                                class="mt-1 block w-full"
                                v-model="form.email"
                                required
                                autocomplete="username"
                            />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-white">Şifre</label>
                            <div class="relative">
                                <TextInput
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    class="mt-1 block w-full pr-10"
                                    v-model="form.password"
                                    required
                                    name="password"
                                    autocomplete="current-password"
                                />
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600"
                                    @click="showPassword = !showPassword"
                                    @mousedown.prevent
                                    :aria-label="showPassword ? 'Şifreyi gizle' : 'Şifreyi göster'"
                                    :title="showPassword ? 'Şifreyi gizle' : 'Şifreyi göster'"
                                >
                                    <!-- Eye / Eye-off icons -->
                                    <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                        <path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                        <path d="M3 3l18 18-1.5 1.5L17.7 20.7A13.7 13.7 0 0 1 12 22C5 22 1 15 1 15a24.2 24.2 0 0 1 6.2-6.7L1.5 4.5 3 3Zm7.4 7.4A3 3 0 0 0 9 12a3 3 0 0 0 3 3c.5 0 1-.1 1.4-.3l-3-3ZM12 5c7 0 11 7 11 7a24.2 24.2 0 0 1-5 5l-1.5-1.5A13.7 13.7 0 0 0 23 12s-4-7-11-7c-1.1 0-2.1.2-3 .5L7.6 4.1C8.9 3.7 10.4 3.5 12 3.5v1.5Z"/>
                                    </svg>
                                </button>
                            </div>
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <Checkbox name="remember" v-model:checked="form.remember" />
                            <span class="ml-2 text-sm text-white">Beni Hatırla</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <PrimaryButton
                            class="w-full justify-center bg-primary-blue hover:bg-blue-700"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            Giriş Yap
                        </PrimaryButton>
                    </div>

                    <!-- Links -->
                    <div class="text-center space-y-2">
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-white hover:text-white/80 underline"
                        >
                            Şifrenizi mi unuttunuz?
                        </Link>
                        
                        <div>
                            <Link 
                                :href="route('public.work-with-us')"
                                class="text-sm text-white hover:text-white/80 underline"
                            >
                                Bizimle çalışmıyor musunuz?
                            </Link>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </PublicLayout>
</template>
