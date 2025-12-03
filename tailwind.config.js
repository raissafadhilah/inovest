/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
      sans: ['"Zalando Sans"', '"TikTok Sans"', 'sans-serif'],
      },
      colors: {
        alturaBlue: '#1E3A8A',    
        alturaPurple: '#6D28D9',   
        alturaGray: '#F5F5F5'
      },
      borderRadius: {
        'xl2': '32px',   
      },
      dropShadow: {
        'hero': '0 10px 15px rgba(0, 0, 0, 0.5)', 
      }
    },
  },
  plugins: [],
}
