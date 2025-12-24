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
        // Flowbite Design System Colors
        'neutral-primary-soft': '#ffffff',
        'neutral-primary-medium': '#f9fafb',
        'neutral-secondary-medium': '#f3f4f6',
        'neutral-tertiary': '#e5e7eb',
        'neutral-tertiary-medium': '#d1d5db',
        'heading': '#111827',
        'body': '#4b5563',
        'body-subtle': '#6b7280',
        'brand': '#1d4ed8',
        'brand-strong': '#1e40af',
        'brand-medium': '#93c5fd',
        'default': '#e5e7eb',
        'default-medium': '#d1d5db',
        'fg-danger': '#dc2626',
      },
      borderRadius: {
        'base': '0.5rem',
      },
    },
  },
  plugins: [
    require('flowbite/plugin'),
    require('flowbite-qr')(),
  ],
};
