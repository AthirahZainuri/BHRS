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
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Elegant color palette for banquet halls
                elegant: {
                    50: '#fdfcfb',
                    100: '#f9f6f3',
                    200: '#f3ede7',
                    300: '#e8dcd1',
                    400: '#d9c5b3',
                    500: '#c7a98f',
                    600: '#b8946f',
                    700: '#a17a56',
                    800: '#856448',
                    900: '#6f523d',
                },
                gold: {
                    50: '#fefdf9',
                    100: '#fef9e7',
                    200: '#fdf3c3',
                    300: '#fce7a3',
                    400: '#f9d571',
                    500: '#f6c453',
                    600: '#f0a726',
                    700: '#d4891c',
                    800: '#b06d1b',
                    900: '#8f5a1c',
                },
                cream: {
                    50: '#fefefe',
                    100: '#fdfcfb',
                    200: '#faf8f5',
                    300: '#f5f1eb',
                    400: '#ede6dc',
                    500: '#e0d5c7',
                    600: '#d1c1ae',
                    700: '#b8a58c',
                    800: '#9a8a73',
                    900: '#7f7260',
                },
                peach: {
                    50: '#fef7f0',
                    100: '#fdecd8',
                    200: '#fbd5b0',
                    300: '#f8b87d',
                    400: '#f5944a',
                    500: '#f2752a',
                    600: '#e35a1f',
                    700: '#bc431c',
                    800: '#96361e',
                    900: '#7a2f1c',
                }
            },
            backgroundImage: {
                'elegant-gradient': 'linear-gradient(135deg, #fdfcfb 0%, #f9f6f3 100%)',
                'gold-gradient': 'linear-gradient(135deg, #fefdf9 0%, #fef9e7 100%)',
                'subtle-pattern': "url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23f3ede7' fill-opacity='0.4'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")",
            },
            boxShadow: {
                'elegant': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                'elegant-lg': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                'soft': '0 2px 15px 0 rgba(0, 0, 0, 0.05)',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                }
            }
        },
    },

    plugins: [forms],
};
