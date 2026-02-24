const mix = require('laravel-mix');
const fs = require('fs');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

// Note: Tailwind CSS should be built separately using CLI
// Run: npm run build:tailwind
// This avoids webpack configuration issues with Laravel Mix 4
// The compiled CSS will be at: public/css/tailwind.css

// Compile JavaScript files
if (fs.existsSync('resources/js/app.js')) {
    mix.js('resources/js/app.js', 'public/js');
}

if (fs.existsSync('resources/js/lazy-load.js')) {
    mix.js('resources/js/lazy-load.js', 'public/js');
}

if (fs.existsSync('resources/js/modern-enhancements.js')) {
    mix.js('resources/js/modern-enhancements.js', 'public/js');
}

// Compile performance optimizer if exists
if (fs.existsSync('resources/js/performance-optimizer.js')) {
    mix.js('resources/js/performance-optimizer.js', 'public/js');
}

// Compile Sass (only if it exists)
if (fs.existsSync('resources/sass/app.scss')) {
    mix.sass('resources/sass/app.scss', 'public/css');
}

// Version for cache busting
mix.version();

// Source maps for development
if (!mix.inProduction()) {
    mix.sourceMaps();
}
