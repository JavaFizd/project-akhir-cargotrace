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
            colors: {
                ocean: {
                    950: '#040B17',
                    900: '#071226',
                    850: '#0A1933',
                    800: '#0E2346',
                    700: '#153262',
                },
                electric: {
                    400: '#38BDF8',
                    500: '#2563EB',
                    600: '#1D4ED8',
                },
            },
            fontFamily: {
                sans: ['Inter', 'Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
        },
    },
    plugins: [],
};
