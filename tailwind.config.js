export default {
  content: [
    './app/**/*.php',
    './*.php',
    './template-parts/**/*.php',
    './resources/**/*.{php,vue,js,scss}',
  ],

  safelist: [
    'bg-c-white',
    'bg-c-blue-800',
    'bg-c-yellow-400',
    'bg-blue-400',
    'bg-blue-800',
    'bg-yellow-400',
    'hover:bg-blue-600',
    'hover:bg-yellow-500',
    'lg:grid-cols-2',
    'lg:grid-cols-3',
    'lg:grid-cols-4',
    'lg:grid-cols-5',
    'lg:grid-cols-6',
    'md:grid-cols-2',
    'md:grid-cols-3',
    'md:grid-cols-4',
    'md:grid-cols-5',
    'md:grid-cols-6',
    'text-yellow-400',
  ],
  theme: {
    extend: {
      colors: {
        white: '#ffffff',
        black: '#010D19',
        gray: {
          50: '#F8F8F8', // bg default
          100: '#ECECEC',
          200: '#bfbfbf',
          300: '#a6a6a6',
          400: '#8c8c8c',
          500: '#737373',
          600: '#595959',
          700: '#404040',
          800: '#262626',
          900: '#0d0d0d',
        },
        brand: {
          primary: '#708530',
          secondary: '#5a5d3d',
        },
      },
      listStyleType: {
        square: 'disc',
      },
      boxShadow: {
        focusblue: '0 0 12px 3px rgba(26, 136, 255, 0.45)',
      },
    },
  },
  variants: {
    extend: {
      boxShadow: ['peer-checked'],
    },
  },
  plugins: [],
};
