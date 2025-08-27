import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => {
        const companyName = window.companyInfo?.name || appName;
        return `${title} - ${companyName}`;
    },
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        // CompanyInfo'yu global olarak window'a ekle
        window.companyInfo = props?.initialPage?.props?.companyInfo;
        
        // Setup CSRF token for Inertia - her sayfa yüklendiğinde yenile
        const setupCsrfToken = () => {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token && window.axios) {
                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            }
        };
        
        setupCsrfToken();
        
        // Sayfa değiştiğinde CSRF token'i yenile
        document.addEventListener('inertia:finish', setupCsrfToken);

        // Favicon'u dinamik olarak ayarla
        const setupFavicon = () => {
            const companyInfo = props?.initialPage?.props?.companyInfo;
            if (companyInfo?.favicon_url) {
                let link = document.querySelector("link[rel~='icon']");
                if (!link) {
                    link = document.createElement('link');
                    link.rel = 'icon';
                    document.getElementsByTagName('head')[0].appendChild(link);
                }
                link.href = companyInfo.favicon_url;
            }
        };
        
        // İlk yüklemede favicon'u ayarla
        setupFavicon();
        
        // Sayfa değiştiğinde favicon'u güncelle
        document.addEventListener('inertia:finish', setupFavicon);

        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(Toast, {
                transition: "Vue-Toastification__bounce",
                maxToasts: 20,
                newestOnTop: true,
                position: "top-right",
                timeout: 5000,
                closeOnClick: true,
                pauseOnFocusLoss: true,
                pauseOnHover: true,
                draggable: true,
                draggablePercent: 0.6,
                showCloseButtonOnHover: false,
                hideProgressBar: false,
                closeButton: "button",
                icon: true,
                rtl: false
            })
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
