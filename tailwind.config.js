import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    darkMode: 'class',

    theme: {
        extend: {

            /* =========================
               🎨 COLOR SYSTEM (RUDAL STYLE)
            ========================= */
            colors: {
                background: '#121414',
                surface: '#1a1c1c',
                'surface-2': '#282a2b',
                'surface-3': '#333535',

                primary: '#d4af37', // gold utama
                'primary-dark': '#b8860b',

                'text-primary': '#e2e2e2',
                'text-secondary': '#b0b0b0',

                border: 'rgba(255,255,255,0.08)',
            },

            /* =========================
               ✍️ TYPOGRAPHY SYSTEM
            ========================= */
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Montserrat', 'Inter', 'sans-serif'],
            },

            fontSize: {
                display: ['64px', { lineHeight: '72px', fontWeight: '700' }],
                h1: ['48px', { lineHeight: '56px', fontWeight: '700' }],
                h2: ['32px', { lineHeight: '40px', fontWeight: '600' }],
                h3: ['24px', { lineHeight: '32px', fontWeight: '600' }],
                body: ['16px', { lineHeight: '24px' }],
                small: ['14px', { lineHeight: '20px' }],
            },

            /* =========================
               📐 SPACING SYSTEM
            ========================= */
            spacing: {
                container: '1280px',
                section: '96px',
            },

            /* =========================
               🧱 BORDER RADIUS
            ========================= */
            borderRadius: {
                xl: '12px',
                '2xl': '16px',
            },

            /* =========================
               🌫️ SHADOW + EFFECT
            ========================= */
            boxShadow: {
                gold: '0 0 20px rgba(212, 175, 55, 0.3)',
                soft: '0 10px 30px rgba(0,0,0,0.3)',
            },

            /* =========================
               📦 CONTAINER
            ========================= */
            container: {
                center: true,
                padding: '1.5rem',
            },
        },
    },

    plugins: [],
};