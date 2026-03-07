/**
 * LAZY LOADING IMAGES - Performance Optimization
 * Tự động lazy load tất cả images không có loading="lazy"
 */

(function() {
    'use strict';
    
    // Check if browser supports IntersectionObserver
    if (!('IntersectionObserver' in window)) {
        console.log('IntersectionObserver not supported, skipping lazy load');
        return;
    }
    
    // Detect mobile
    const isMobile = window.innerWidth <= 768;
    
    // Lazy load configuration
    const config = {
        // Load image when it's 200px away from viewport on desktop, 50px on mobile
        rootMargin: isMobile ? '50px' : '200px',
        threshold: 0.01
    };
    
    // Find all images that don't have loading="lazy" attribute
    const images = document.querySelectorAll('img:not([loading="lazy"])');
    
    if (images.length === 0) {
        return; // No images to lazy load
    }
    
    // Create intersection observer
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                
                // Set loading attribute for browser native lazy loading
                img.setAttribute('loading', 'lazy');
                
                // If image has data-src, swap it
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                }
                
                // Stop observing this image
                observer.unobserve(img);
            }
        });
    }, config);
    
    // Observe all images
    images.forEach(img => {
        // Skip if already loaded or in viewport
        if (img.complete) {
            img.setAttribute('loading', 'lazy');
        } else {
            imageObserver.observe(img);
        }
    });
    
    console.log(`Lazy loading enabled for ${images.length} images`);
})();
