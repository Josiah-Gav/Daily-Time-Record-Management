import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'clsu-green': '#009639',
                'clsu-yellow': '#FFD700',
                'green-cobra': '#1E6031',
                'clsu-gold': '#E0A70D',
                'dark-brown': '#663300',
                'burnt-orange': '#E06B0D',
                'golden-ochre': '#E08E0D',
                'olive-green': '#567F13',
                'chartreuse-yellow': '#E0DA0D',
                'slate-gray': '#6A6A6A',
            },
        },
    },

    plugins: [forms],
};
