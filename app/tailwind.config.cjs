module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './resources/css/**/*.css',
    './node_modules/flowbite/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        'buu-blue': '#003057',
        'buu-yellow': '#FFD200',
        'buu-green': '#6BCB77',
        'buu-orange': '#FFD93D',
        'buu-red': '#FF6B6B',
      },
    },
  },
  plugins: [
    require('flowbite/plugin')
  ],
};
