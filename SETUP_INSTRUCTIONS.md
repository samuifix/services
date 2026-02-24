# Setup Instructions - Modern Website

## Quick Start

### 1. Install Node Dependencies
```bash
cd @core
npm install
```

This will install:
- Tailwind CSS
- PostCSS
- Autoprefixer
- Other build tools

### 2. Build Assets
For production (optimized, minified):
```bash
npm run production
```

For development (with watch mode):
```bash
npm run watch
```

### 3. Clear Cache (if needed)
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

## What's Been Modernized

### ✅ Tailwind CSS Integration
- Modern utility-first CSS framework
- Responsive design system
- Custom color scheme (primary colors)
- Component classes for common elements

### ✅ Performance Optimizations
- Deferred JavaScript loading
- Lazy loading for images
- Optimized CSS (only used classes are included)
- Minimal asset footprint

### ✅ SEO Enhancements
- Structured data (JSON-LD) for LocalBusiness
- Open Graph meta tags for social sharing
- Twitter Card support
- Canonical URLs
- Optimized meta descriptions

### ✅ Modern Components
- Responsive navigation with mobile menu (Alpine.js)
- Modern user menu dropdown
- Clean footer design
- Back-to-top button
- Modern preloader

## File Locations

### Configuration Files
- `@core/tailwind.config.js` - Tailwind configuration
- `@core/postcss.config.js` - PostCSS configuration
- `@core/webpack.mix.js` - Laravel Mix configuration
- `@core/package.json` - NPM dependencies

### Source Files
- `@core/resources/css/tailwind.css` - Tailwind source file
- `@core/resources/js/lazy-load.js` - Lazy loading script
- `@core/resources/views/frontend/partials/header-modern.blade.php` - Modern header
- `@core/resources/views/frontend/partials/footer-modern.blade.php` - Modern footer
- `@core/resources/views/frontend/partials/pages-portion/navbars/navbar-modern.blade.php` - Modern navbar
- `@core/resources/views/frontend/partials/pages-portion/footers/footer-modern.blade.php` - Modern footer component

### Output Files (after build)
- `@core/public/css/tailwind.css` - Compiled Tailwind CSS
- `@core/public/js/lazy-load.js` - Compiled lazy loading script

## Customization

### Changing Colors
Edit `@core/tailwind.config.js`:
```javascript
theme: {
  extend: {
    colors: {
      primary: {
        500: '#your-color',
        // ... other shades
      }
    }
  }
}
```

### Adding Custom Styles
Edit `@core/resources/css/tailwind.css` and add to the `@layer components` section.

### Modifying Components
- Navbar: `@core/resources/views/frontend/partials/pages-portion/navbars/navbar-modern.blade.php`
- Footer: `@core/resources/views/frontend/partials/pages-portion/footers/footer-modern.blade.php`
- Header: `@core/resources/views/frontend/partials/header-modern.blade.php`

## Browser Support
- Chrome (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Edge (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Tips

1. **Always build for production before deploying:**
   ```bash
   npm run production
   ```

2. **Enable Gzip compression** on your server for CSS/JS files

3. **Use a CDN** for static assets if possible

4. **Optimize images** before uploading (use WebP format when possible)

5. **Enable browser caching** for CSS/JS files

## Troubleshooting

### Styles not loading?
1. Make sure you ran `npm run production`
2. Clear browser cache
3. Check that `public/css/tailwind.css` exists

### JavaScript not working?
1. Check browser console for errors
2. Make sure Alpine.js is loading (check Network tab)
3. Verify jQuery is loaded if needed for existing functionality

### Build errors?
1. Make sure all dependencies are installed: `npm install`
2. Check Node.js version (should be 14+)
3. Try deleting `node_modules` and `package-lock.json`, then `npm install` again

## Notes

- The modern theme is set as default but old themes (01, 02) are still available
- Alpine.js is loaded via CDN for interactive components
- jQuery is still available for backward compatibility with existing code
- All existing functionality is preserved



