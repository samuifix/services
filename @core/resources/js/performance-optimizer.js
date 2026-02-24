/**
 * Performance Optimizer
 * Handles lazy loading, image optimization, and performance enhancements
 */

(function() {
    'use strict';

    // Lazy load images
    function lazyLoadImages() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        if (img.dataset.srcset) {
                            img.srcset = img.dataset.srcset;
                            img.removeAttribute('data-srcset');
                        }
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px'
            });

            document.querySelectorAll('img[data-src], img.lazy').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for older browsers
            document.querySelectorAll('img[data-src]').forEach(img => {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            });
        }
    }

    // Preload critical resources
    function preloadCriticalResources() {
        const criticalLinks = document.querySelectorAll('link[rel="preload"]');
        criticalLinks.forEach(link => {
            const as = link.getAttribute('as');
            if (as === 'font') {
                link.setAttribute('crossorigin', 'anonymous');
            }
        });
    }

    // Optimize font loading
    function optimizeFontLoading() {
        if ('fonts' in document) {
            document.fonts.ready.then(() => {
                document.documentElement.classList.add('fonts-loaded');
            });
        }
    }

    // Defer non-critical CSS
    function deferNonCriticalCSS() {
        const nonCriticalCSS = document.querySelectorAll('link[rel="stylesheet"][media="print"]');
        nonCriticalCSS.forEach(link => {
            link.setAttribute('onload', "this.media='all'");
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            lazyLoadImages();
            preloadCriticalResources();
            optimizeFontLoading();
            deferNonCriticalCSS();
        });
    } else {
        lazyLoadImages();
        preloadCriticalResources();
        optimizeFontLoading();
        deferNonCriticalCSS();
    }

    // Service Worker registration (optional, for PWA)
    if ('serviceWorker' in navigator && window.location.protocol === 'https:') {
        window.addEventListener('load', function() {
            // Uncomment to enable service worker
            // navigator.serviceWorker.register('/sw.js').then(function(registration) {
            //     console.log('ServiceWorker registration successful');
            // }, function(err) {
            //     console.log('ServiceWorker registration failed');
            // });
        });
    }

})();



