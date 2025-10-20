// tailwind.config.js
const colors = require('tailwindcss/colors');

module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        sarastya: {
          light: '#F8F0FA',
          primary: '#813051',
          secondary: '#D94292',
          accent: '#AF4C9C',
          dark: '#3B0A3E',
        },
      },
    },
  },
  safelist: [
    'bg-sarastya-primary', 'text-sarastya-secondary',
    'hover:bg-sarastya-dark', 'bg-sarastya-light',
    {
      pattern: /bg-\[#f6edff\]/,
    },
  ],
  plugins: [],
}
