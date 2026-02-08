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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Eco-Thrifting Palette
                primary: '#2D5A27',      // Forest Green
                secondary: '#E2725B',    // Terracotta (Accent/CTA)
                paper: '#FDFCF8',        // Paper White (Background)
                charcoal: '#333333',     // Text

                // Legacy mapping (optional, but good for transition)
                'akses-primary': '#2D5A27',
                'akses-accent': '#E2725B',
                'akses-bg': '#FDFCF8',
            },
            boxShadow: {
                'soft': '0 10px 40px -10px rgba(45, 90, 39, 0.1)', // Green-tinted soft shadow
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
            },
            borderRadius: {
                '2xl': '1rem', // Ensure consistent rounded-2xl
                '3xl': '1.5rem',
            }
        },
    },

    plugins: [forms],
};
