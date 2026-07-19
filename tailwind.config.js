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
                sans: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    light: '#FFF5F0',
                    orange: '#F99C70',
                    orangeHover: '#F78A58',
                    dark: '#333333',
                    gray: '#8C8C8C',
                    bg: '#F9FAFB',
                }
            }
        },
    },

    plugins: [forms],
};
