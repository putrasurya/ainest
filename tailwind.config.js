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
        './extensions/**/*.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                main: {
                    50: 'rgb(var(--color-main-50) / <alpha-value>)',
                    100: 'rgb(var(--color-main-100) / <alpha-value>)',
                    200: 'rgb(var(--color-main-200) / <alpha-value>)',
                    300: 'rgb(var(--color-main-300) / <alpha-value>)',
                    400: 'rgb(var(--color-main-400) / <alpha-value>)',
                    500: 'rgb(var(--color-main-500) / <alpha-value>)',
                    600: 'rgb(var(--color-main-600) / <alpha-value>)',
                    700: 'rgb(var(--color-main-700) / <alpha-value>)',
                    800: 'rgb(var(--color-main-800) / <alpha-value>)',
                    900: 'rgb(var(--color-main-900) / <alpha-value>)',
                    950: 'rgb(var(--color-main-950) / <alpha-value>)',
                },
                accent: {
                    50: 'rgb(var(--color-accent-50) / <alpha-value>)',
                    100: 'rgb(var(--color-accent-100) / <alpha-value>)',
                    200: 'rgb(var(--color-accent-200) / <alpha-value>)',
                    300: 'rgb(var(--color-accent-300) / <alpha-value>)',
                    400: 'rgb(var(--color-accent-400) / <alpha-value>)',
                    500: 'rgb(var(--color-accent-500) / <alpha-value>)',
                    600: 'rgb(var(--color-accent-600) / <alpha-value>)',
                    700: 'rgb(var(--color-accent-700) / <alpha-value>)',
                    800: 'rgb(var(--color-accent-800) / <alpha-value>)',
                    900: 'rgb(var(--color-accent-900) / <alpha-value>)',
                    950: 'rgb(var(--color-accent-950) / <alpha-value>)',
                },
            },
        },
    },

    plugins: [forms, typography],
};
