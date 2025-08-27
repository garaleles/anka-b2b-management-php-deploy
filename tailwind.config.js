import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Roboto', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary-blue': '#0989f2',
                'primary-green': '#4bc119',
                'navbar-footer': 'rgba(30, 58, 138, 0.9)',
            },
            backgroundImage: {
                'hero-gradient': 'linear-gradient(135deg, rgba(30, 58, 138, 0.9), #69d7bf)',
            },
        },
    },

    plugins: [forms],
};
