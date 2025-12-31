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
                // Tema PT. Lintang Ocean Nusantara (Biru - Merah - Putih)
                'lintang': {
                    dark: '#0B2447',   // Biru Gelap (Navbar/Footer)
                    primary: '#19376D', // Biru Utama (Tombol/Header)
                    accent: '#A5D7E8',  // Biru Muda (Backgrounds)
                    red: '#D32F2F',     // Merah (Tombol Aksi/Danger)
                }
            }
        },
    },

    plugins: [forms],
};