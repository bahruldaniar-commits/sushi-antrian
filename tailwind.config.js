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
            colors: {
                sumi: { DEFAULT: '#1c1a17', soft: '#2b2824', line: '#3a3631' }, // arang / tinta
                washi: { DEFAULT: '#f5efe4', deep: '#ebe2d2' },                  // kertas washi
                shu: { DEFAULT: '#b8322a', dark: '#962620' },                     // merah vermilion
                kin: '#b08d57',                                                   // emas
            },
            fontFamily: {
                sans: ['"Zen Kaku Gothic New"', ...defaultTheme.fontFamily.sans],
                serif: ['"Shippori Mincho"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
