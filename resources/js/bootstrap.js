import axios from 'axios';
import { router } from '@inertiajs/vue3';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF token setup - dinamik olarak her istekte al
const getCsrfToken = () => {
    const token = document.head.querySelector('meta[name="csrf-token"]');
    return token ? token.content : null;
};

// Her axios isteğinde CSRF token'i ekle
axios.interceptors.request.use(function (config) {
    const token = getCsrfToken();
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
}, function (error) {
    return Promise.reject(error);
});

// Response interceptor - Güvenlik için
axios.interceptors.response.use(
    function (response) {
        return response;
    },
    function (error) {
        // 401 - Unauthorized (Giriş yapmamış)
        if (error.response?.status === 401) {
            console.warn('Yetkisiz erişim! Giriş sayfasına yönlendiriliyor...');
            router.visit(route('login'), {
                method: 'get',
                data: { 
                    message: 'Oturumunuz sona ermiş. Lütfen tekrar giriş yapın.' 
                }
            });
        }
        
        // 403 - Forbidden (Yetkisiz)
        if (error.response?.status === 403) {
            console.warn('Erişim yasak! Uygun sayfaya yönlendiriliyor...');
            
            // Kullanıcının rolüne göre yönlendir
            const user = window.Laravel?.user;
            if (user?.role === 'admin') {
                router.visit(route('admin.dashboard'), {
                    method: 'get',
                    data: { 
                        error: 'Bu işlem için yetkiniz bulunmuyor.' 
                    }
                });
            } else if (user?.role === 'user') {
                router.visit(route('customer.dashboard'), {
                    method: 'get',
                    data: { 
                        error: 'Bu işlem için yetkiniz bulunmuyor.' 
                    }
                });
            } else {
                router.visit(route('login'));
            }
        }
        
        return Promise.reject(error);
    }
);
