import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'aura': '#4646E5',
                'aura-light': '#6365F1'
            },
            fontSize: {
                '7xl': '4.5rem',
            },
            height: {
                'quarter-screen': '25vh',
                'third-screen': '33.333333vh',
                'half-screen': '50vh',
                'screen-150': '150vh',
                'screen-200': '200vh',
                '200': '50rem',
                '100': '25rem',
                '150': '37.5rem',
                '50': '12.5rem',
                '75': '18.75rem',
                '85': '21.25rem',
            },
            space: {
                '100': '25rem',
            },
            padding: {
                '100': '25rem',
                '150': '37.5rem',
                '200': '50rem',
            },
            width: {
                '9xl': '90rem',
                '50': '12.5rem',
                '75': '18.75rem',
                '85': '21.25rem',
                '100': '25rem',
                '150': '37.5rem',
                '200': '50rem',
            },
        },
    },

    plugins: [forms, typography],
};
