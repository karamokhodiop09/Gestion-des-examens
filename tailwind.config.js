/** @type {import('tailwindcss').Config} */
module.exports = {

  corePlugins: {
    preflight: false, // Empêche Tailwind de détruire les styles de boutons/listes Bootstrap
  },
  content: [
    "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [],

}

