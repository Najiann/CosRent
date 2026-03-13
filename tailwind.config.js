import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    safelist: [
        'bg-green-500',
        'bg-red-500',
        'bg-orange-500',
        'bg-indigo-200',
        'text-white',
        'text-indigo-600'
    ],
    
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
    ],

    theme: {
        extend: {
            colors: {
                rented: '#ef4444',      // red
                cleaning: '#f97316',    // orange
                selected: '#22c55e',    // green
                available: '#c7d2fe',   // indigo-200
            },

            borderRadius: {
                'xl': '1rem',
                '2xl': '1.5rem',
                '3xl': '2rem',
            }
        },
    },

    plugins: [forms],
};