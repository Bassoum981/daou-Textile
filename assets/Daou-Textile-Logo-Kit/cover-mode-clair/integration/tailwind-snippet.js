// Daou Textile — à fusionner dans tailwind.config.js (Tailwind v3)
// Tailwind v4 : voir l'équivalent @theme dans README.md
export default {
  theme: {
    extend: {
      colors: {
        daou: {
          red: '#EE3338',
          'red-dark': '#C9252A',
          black: '#111111',
          sable: '#E2DCCE',
          'sable-dark': '#CFC6B2',
        },
      },
      fontFamily: {
        display: ['Cinzel', '"Trajan Pro"', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
      },
    },
  },
};
