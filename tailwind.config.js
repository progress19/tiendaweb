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
        'poppins': ['Poppins', 'sans-serif'],
        'fredoka': ['Fredoka One', 'cursive'],
      },
      colors: {
        'adventure': {
          50: '#fff7ed',
          100: '#ffedd5',
          200: '#fed7aa',
          300: '#fdba74',
          400: '#fb923c',
          500: '#ff7e29', // Color principal
          600: '#ff6b1a',
          700: '#c2410c',
          800: '#9a3412',
          900: '#7c2d12',
        }
      },
      animation: {
        'shimmer': 'shimmer 2s infinite',
        'float': 'float 3s ease-in-out infinite',
        'slide-in-up': 'slideInUp 0.6s ease-out forwards',
        'slide-in-right': 'slideInRight 0.3s ease-out',
        'slide-in-bottom': 'slideInBottom 0.4s ease-out',
        'fade-out-down': 'fadeOutDown 0.3s ease-in forwards',
        'price-pulse': 'pricePulse 0.6s ease-out',
        'total-pulse': 'totalPulse 0.4s ease-out',
        'ripple': 'ripple 0.6s linear',
        'glow': 'glow 3s ease infinite',
      },
      keyframes: {
        shimmer: {
          '0%': { left: '-100%' },
          '100%': { left: '100%' }
        },
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-5px)' }
        },
        slideInUp: {
          'to': {
            opacity: '1',
            transform: 'translateY(0)'
          }
        },
        slideInRight: {
          '0%': { transform: 'translateX(100%)' },
          '100%': { transform: 'translateX(0)' }
        },
        slideInBottom: {
          '0%': { transform: 'translateY(100%)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' }
        },
        fadeOutDown: {
          '0%': { transform: 'translateY(0)', opacity: '1' },
          '100%': { transform: 'translateY(100%)', opacity: '0' }
        },
        pricePulse: {
          '0%, 100%': { transform: 'scale(1)' },
          '50%': { transform: 'scale(1.05)' }
        },
        totalPulse: {
          '0%': { transform: 'scale(1)', 'text-shadow': '0 0 0px rgba(255, 126, 41, 0)' },
          '50%': { transform: 'scale(1.08)', 'text-shadow': '0 0 20px rgba(255, 126, 41, 0.8)' },
          '100%': { transform: 'scale(1)', 'text-shadow': '0 0 0px rgba(255, 126, 41, 0)' }
        },
        ripple: {
          'to': { transform: 'scale(4)', opacity: '0' }
        },
        glow: {
          '0%, 100%': { 'background-position': '0% 50%' },
          '50%': { 'background-position': '100% 50%' }
        }
      }
    },
  },
  plugins: [],
}