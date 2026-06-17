/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        olive: {
          DEFAULT: '#3D4A20',
          mid:    '#5C6E2E',
          soft:   '#8A9E52',
          pale:   '#C8D4A8',
        },
        cream: {
          DEFAULT: '#FAF7F2',
          dark:   '#F0EBE0',
          deep:   '#E3DBD0',
        },
        gold: {
          DEFAULT: '#B8966E',
          light:  '#D4B48C',
        },
        stone: '#C9BFB3',
      },
      fontFamily: {
        'display': ['"Cormorant Garamond"', 'serif'],
        'body':    ['Outfit', 'sans-serif'],
      },
    },
  },
  plugins: [],
}