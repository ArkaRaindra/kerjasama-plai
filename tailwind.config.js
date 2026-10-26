/** @type {import('tailwindcss').Config} */
module.exports = {
    darkMode: 'class',
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./public/**/*.html",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Exo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                heading: ['"Exo 2"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                body: ['"Exo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                subHeading: ['"Exo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                'gold': '#e2c765',
                'gold-light': '#F4E4A6',
                'dark-card': '#202020',
                'border-card': '#6B6B6B',
                'gold-dark': '#D4AC0D',
                'dark-section': '#121212',
            },
            zIndex: {
                '1040': '1040',
            },
            animation: {
                'float': 'float 3s ease-in-out infinite',
                'pulse-slow': 'pulse 3s infinite',
                'bounce-slow': 'bounce 2s infinite'
            },
            backgroundImage: {
                'none': 'none',
                'gold-stripes': 'linear-gradient(92.89deg, #DBC86C 2.63%, #B58D1F 31.47%, #DBC86C 57.95%, #B58D1F 81.94%)',
                'gold-stripes-light': 'linear-gradient(92.89deg, #F4E4A6 2.63%, #D4AF37 31.47%, #F4E4A6 57.95%, #D4AF37 81.94%)',
            },
            letterSpacing: {
                tightest: '-.075em',
                tighter: '-.05em',
                tight: '-.025em',
                normal: '0',
                wide: '.025em',
                wider: '.06em',
                widest: '.25em',
            },
            minHeight: {
                '90': '90vh',
                '55': '550px',
            }
        },
    },
    plugins: [],
}
