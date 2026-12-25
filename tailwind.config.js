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
                sans: ['"Patrick Hand"', 'Comic Sans MS', ...defaultTheme.fontFamily.sans],
                mono: ['"Special Elite"', ...defaultTheme.fontFamily.mono],
                display: ['Caveat', '"Patrick Hand"', 'Comic Sans MS', ...defaultTheme.fontFamily.sans],
            },
            // Theme-aware palette (CSS variables live in resources/css/app.css,
            // flipped by [data-theme="light"] on <html>).
            colors: {
                ink: {
                    950: 'rgb(var(--c-ink-950) / <alpha-value>)',
                    900: 'rgb(var(--c-ink-900) / <alpha-value>)',
                    850: 'rgb(var(--c-ink-850) / <alpha-value>)',
                    800: 'rgb(var(--c-ink-800) / <alpha-value>)',
                    750: 'rgb(var(--c-ink-750) / <alpha-value>)',
                    700: 'rgb(var(--c-ink-700) / <alpha-value>)',
                },
                gray: {
                    50: 'rgb(var(--c-gray-50) / <alpha-value>)',
                    100: 'rgb(var(--c-gray-100) / <alpha-value>)',
                    200: 'rgb(var(--c-gray-200) / <alpha-value>)',
                    300: 'rgb(var(--c-gray-300) / <alpha-value>)',
                    400: 'rgb(var(--c-gray-400) / <alpha-value>)',
                    500: 'rgb(var(--c-gray-500) / <alpha-value>)',
                    600: 'rgb(var(--c-gray-600) / <alpha-value>)',
                    700: 'rgb(var(--c-gray-700) / <alpha-value>)',
                    800: 'rgb(var(--c-gray-800) / <alpha-value>)',
                    900: 'rgb(var(--c-gray-900) / <alpha-value>)',
                },
                fg: 'rgb(var(--c-fg) / <alpha-value>)',
                cyan: {
                    300: 'rgb(var(--c-cyan-300) / <alpha-value>)',
                    400: 'rgb(var(--c-cyan-400) / <alpha-value>)',
                    500: 'rgb(var(--c-cyan-500) / <alpha-value>)',
                    950: 'rgb(var(--c-cyan-950) / <alpha-value>)',
                },
                amber: {
                    300: 'rgb(var(--c-amber-300) / <alpha-value>)',
                    400: 'rgb(var(--c-amber-400) / <alpha-value>)',
                    500: 'rgb(var(--c-amber-500) / <alpha-value>)',
                },
                red: {
                    200: 'rgb(var(--c-red-200) / <alpha-value>)',
                    400: 'rgb(var(--c-red-400) / <alpha-value>)',
                    500: 'rgb(var(--c-red-500) / <alpha-value>)',
                    600: 'rgb(var(--c-red-600) / <alpha-value>)',
                    700: 'rgb(var(--c-red-700) / <alpha-value>)',
                },
                green: {
                    200: 'rgb(var(--c-green-200) / <alpha-value>)',
                    300: 'rgb(var(--c-green-300) / <alpha-value>)',
                    400: 'rgb(var(--c-green-400) / <alpha-value>)',
                    500: 'rgb(var(--c-green-500) / <alpha-value>)',
                    600: 'rgb(var(--c-green-600) / <alpha-value>)',
                },
            },
        },
    },

    plugins: [forms],
};
