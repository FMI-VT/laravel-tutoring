import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import flowbitePlugin from 'flowbite/plugin';

// Helper to read from CSS variables with opacity support
const withOpacity = (variable) => ({ opacityValue }) => {
    if (opacityValue !== undefined) {
        return `rgb(var(${variable}) / ${opacityValue})`;
    }
    return `rgb(var(${variable}))`;
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './node_modules/flowbite/**/*.js',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    DEFAULT: withOpacity('--color-primary'),
                    foreground: withOpacity('--color-on-primary'),
                    muted: withOpacity('--color-primary-600'),
                },
                surface: {
                    DEFAULT: withOpacity('--color-surface'),
                    foreground: withOpacity('--color-on-surface'),
                    muted: withOpacity('--color-muted'),
                    ring: withOpacity('--color-ring'),
                    border: withOpacity('--color-border'),
                },
                success: withOpacity('--color-success'),
                warning: withOpacity('--color-warning'),
                danger: withOpacity('--color-danger'),
                info: withOpacity('--color-info'),
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(0 0 0 / 0.05), 0 1px 3px 0 rgb(0 0 0 / 0.1)',
            },
            borderRadius: {
                xl: '0.75rem',
            },
        },
    },

    plugins: [forms, flowbitePlugin],
};
