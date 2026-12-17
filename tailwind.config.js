import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Heading: Poppins
                heading: ['Poppins', ...defaultTheme.fontFamily.sans],
                // Body: Inter
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                village: {
                    primary:   '#174B3A', // Hijau tua  — Header, navigasi, tombol primer
                    secondary: '#2E7658', // Hijau sedang — Aksen hover, sub-header
                    accent:    '#D6A84B', // Emas hangat — Highlight, lencana, badge
                    light:     '#D8E6DF', // Hijau pucat — Teks lembut di atas bg gelap
                    bg:        '#F7F8F5', // Putih gading — Background utama halaman
                    dark:      '#26332D', // Abu gelap — Teks utama / body
                    muted:     '#66736C', // Abu sedang — Teks sekunder / metadata
                    border:    '#E5EAE6', // Abu terang — Border kartu & garis pemisah
                },
            },

            boxShadow: {
                'card':     '0 4px 16px rgba(23,75,58,0.08)',
                'card-hover': '0 14px 28px rgba(23,75,58,0.14)',
                'nav':      '0 2px 12px rgba(23,75,58,0.10)',
            },

            borderRadius: {
                'xl': '0.75rem',
                '2xl': '1rem',
            },

            transitionDuration: {
                '180': '180ms',
                '250': '250ms',
                '350': '350ms',
                '450': '450ms',
                '600': '600ms',
            },
        },
    },

    plugins: [forms],
};
