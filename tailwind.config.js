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
            animation: {
                'shadow-pulse': 'shadow-pulse 2s ease-in-out infinite',
            },
            keyframes: {
                'shadow-pulse': {
                    '0%, 100%': {
                        'box-shadow': '0 0 10px rgba(128, 0, 128, 0.5)'
                    },
                    '50%': {
                        'box-shadow': '0 0 25px rgba(128, 0, 128, 0.9)'
                    }
                }
            }
        },
    },

    plugins: [forms],
};