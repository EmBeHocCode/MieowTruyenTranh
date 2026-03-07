console.log('✅ Script.js loaded successfully!');
console.log('Current URL:', window.location.href);

// ==========================================
// PERFORMANCE OPTIMIZATION UTILITIES
// ==========================================

/**
 * Throttle function - giới hạn số lần function được gọi
 * Tối ưu performance cho scroll events
 */
function throttle(func, delay) {
    let lastCall = 0;
    return function(...args) {
        const now = Date.now();
        if (now - lastCall >= delay) {
            lastCall = now;
            return func.apply(this, args);
        }
    };
}

/**
 * Detect mobile device
 */
const isMobile = window.innerWidth <= 768;

// ==========================================
// STICKY HEADER ON SCROLL (THROTTLED)
// ==========================================

window.addEventListener('scroll', throttle(function() {
    const header = document.querySelector('.header');
    if (header) {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }
}, 100), { passive: true });

// Filter Tabs
const filterTabs = document.querySelectorAll('.tab-btn');
const productCards = document.querySelectorAll('.product-card');
const productCardsAll = document.querySelectorAll('.product-card');

filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        // Remove active class from all tabs
        filterTabs.forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tab.classList.add('active');
        
        // Get filter value
        const filter = tab.getAttribute('data-filter');
        
        // Filter products (this is a basic implementation)
        // You can enhance this with actual filtering logic
        productCards.forEach(card => {
            card.style.animation = 'fadeIn 0.5s';
        });
    });
});

// Search functionality - removed alert popup
const searchInput = document.querySelector('.search-box input');
const searchButton = document.querySelector('.search-box button');

// Removed click event listener to let form submit naturally

searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        // Let form submit naturally
        e.target.form.submit();
    }
});

// Smooth scroll for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Load more products
const loadMoreBtn = document.querySelector('.btn-load-more');
if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
        loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tải...';
        
        // Simulate loading
        setTimeout(() => {
            loadMoreBtn.innerHTML = 'Xem thêm';
            alert('Tính năng đang được phát triển!');
        }, 1000);
    });
}

// Scroll to top button
const scrollToTopBtn = document.createElement('button');
scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
scrollToTopBtn.className = 'scroll-to-top';
scrollToTopBtn.style.cssText = `
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    transition: all 0.3s;
    z-index: 1000;
    box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
`;

document.body.appendChild(scrollToTopBtn);

window.addEventListener('scroll', throttle(() => {
    if (window.scrollY > 300) {
        scrollToTopBtn.style.opacity = '1';
    } else {
        scrollToTopBtn.style.opacity = '0';
    }
}, 150), { passive: true });

scrollToTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Add hover effect to products
productCardsAll.forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Add animation on scroll (optimized for mobile)
const observerOptions = {
    threshold: isMobile ? 0.05 : 0.1,
    rootMargin: isMobile ? '0px 0px -50px 0px' : '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Lighter animation on mobile
            const animDuration = isMobile ? '0.4s' : '0.6s';
            entry.target.style.animation = `fadeInUp ${animDuration} ease forwards`;
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe product cards (skip on mobile if too many elements)
const elementsToObserve = document.querySelectorAll('.product-card, .product-card-small, .category-section');
if (!isMobile || elementsToObserve.length < 20) {
    elementsToObserve.forEach(el => {
        el.style.opacity = '0';
        el.style.willChange = 'opacity, transform'; // GPU acceleration hint
        observer.observe(el);
    });
} else {
    // On mobile with many elements, just show immediately
    elementsToObserve.forEach(el => {
        el.style.opacity = '1';
    });
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);

console.log('MieowShop - Website loaded successfully! 🎉');

function getWishlistBasePath() {
    const path = window.location.pathname;
    if (path.startsWith('/MieowTruyenTranh')) {
        return '/MieowTruyenTranh';
    }
    if (path.includes('/MieowTruyenTranh/')) {
        return '/MieowTruyenTranh';
    }
    return '';
}

function updateWishlistBadge(count) {
    const badge = document.getElementById('wishlistCount');
    if (!badge) return;
    const total = parseInt(count || 0, 10);
    if (total > 0) {
        badge.textContent = total;
        badge.style.display = 'flex';
    } else {
        badge.textContent = '0';
        badge.style.display = 'none';
    }
}

function handleWishlistResponse(data, button, removeOnOff) {
    if (!data || !data.success) {
        const message = (data && data.message) ? data.message : 'Có lỗi khi xử lý yêu thích.';
        if (typeof showNotification === 'function') {
            showNotification('error', message);
        }
        if (data && data.code === 'AUTH' && typeof openLoginModal === 'function') {
            openLoginModal();
        }
        return;
    }

    if (typeof data.count !== 'undefined') {
        updateWishlistBadge(data.count);
    }

    if (button) {
        const isActive = data.active === true || data.added === true;
        button.classList.toggle('active', isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        if (!isActive && removeOnOff) {
            const item = button.closest('[data-wishlist-item]');
            if (item) {
                item.remove();
                if (data.count === 0) {
                    const empty = document.getElementById('wishlistEmpty');
                    if (empty) empty.style.display = 'block';
                }
            }
        }
    }

    if (typeof showNotification === 'function') {
        if (data.active === true || data.added === true) {
            showNotification('success', 'Đã thêm vào mục yêu thích.');
        } else if (data.active === false || data.removed === true) {
            showNotification('success', 'Đã bỏ khỏi mục yêu thích.');
        }
    }
}

function handleWishlistToggle(event, button) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    if (!button) return;
    const productId = button.getAttribute('data-product-id');
    if (!productId) return;
    if (button.dataset.loading === '1') return;
    button.dataset.loading = '1';
    button.disabled = true;
    const basePath = getWishlistBasePath();
    fetch(window.location.origin + basePath + '/api/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=toggle&product_id=${encodeURIComponent(productId)}`
    })
        .then(response => response.json())
        .then(data => handleWishlistResponse(data, button, true))
        .catch(() => {
            if (typeof showNotification === 'function') {
                showNotification('error', 'Có lỗi khi thêm/bỏ yêu thích.');
            }
        })
        .finally(() => {
            button.dataset.loading = '0';
            button.disabled = false;
        });
}

document.addEventListener('click', function(event) {
    const toggleBtn = event.target.closest('.wishlist-toggle');
    if (toggleBtn) {
        event.preventDefault();
        const productId = toggleBtn.getAttribute('data-product-id');
        if (!productId) return;
        if (toggleBtn.dataset.loading === '1') return;
        toggleBtn.dataset.loading = '1';
        toggleBtn.disabled = true;
        const basePath = getWishlistBasePath();
        fetch(window.location.origin + basePath + '/api/wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=toggle&product_id=${encodeURIComponent(productId)}`
        })
            .then(response => response.json())
            .then(data => handleWishlistResponse(data, toggleBtn, true))
            .catch(() => {
                if (typeof showNotification === 'function') {
                    showNotification('error', 'Có lỗi khi thêm/bỏ yêu thích.');
                }
            })
            .finally(() => {
                toggleBtn.dataset.loading = '0';
                toggleBtn.disabled = false;
            });
    }

    const removeBtn = event.target.closest('.wishlist-remove');
    if (removeBtn) {
        event.preventDefault();
        const productId = removeBtn.getAttribute('data-product-id');
        if (!productId) return;
        if (removeBtn.dataset.loading === '1') return;
        removeBtn.dataset.loading = '1';
        removeBtn.disabled = true;
        const basePath = getWishlistBasePath();
        fetch(window.location.origin + basePath + '/api/wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=remove&product_id=${encodeURIComponent(productId)}`
        })
            .then(response => response.json())
            .then(data => handleWishlistResponse(data, removeBtn, true))
            .catch(() => {
                if (typeof showNotification === 'function') {
                    showNotification('error', 'Có lỗi khi xóa khỏi yêu thích.');
                }
            })
            .finally(() => {
                removeBtn.dataset.loading = '0';
                removeBtn.disabled = false;
            });
    }
});

// Load wishlist states khi page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('dYZ_ DOMContentLoaded event fired');

    const badge = document.getElementById('wishlistCount');
    if (badge && badge.dataset.count) {
        updateWishlistBadge(badge.dataset.count);
    }
});

// Show notification helper
window.showNotification = function(type, message) {
    // Check nếu có hệ thống notification sẵn
    if (typeof Toastify !== 'undefined') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6',
        }).showToast();
        return;
    }
    
    // Fallback: Tạo notification đơn giản
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 99999;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
    `;
    notification.innerHTML = `
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove sau 3s
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation CSS
const notificationStyle = document.createElement('style');
notificationStyle.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(notificationStyle);

// ==========================================
// MOBILE MENU FUNCTIONS
// ==========================================
window.toggleMobileMenu = function() {
    const nav = document.querySelector('.main-nav');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;
    
    console.log('Toggle mobile menu clicked', {nav, overlay});
    
    if (nav && overlay) {
        nav.classList.toggle('active');
        overlay.classList.toggle('active');
        body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
        console.log('Menu toggled. Active:', nav.classList.contains('active'));
    } else {
        console.error('Nav or overlay not found', {nav, overlay});
    }
}

window.closeMobileMenu = function() {
    const nav = document.querySelector('.main-nav');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;
    
    console.log('Close mobile menu clicked');
    
    if (nav && overlay) {
        nav.classList.remove('active');
        overlay.classList.remove('active');
        body.style.overflow = '';
        console.log('Menu closed');
    }
}

// Close mobile menu when clicking on a link
document.addEventListener('DOMContentLoaded', function() {
    console.log('Mobile menu JS initialized');
    
    const navLinks = document.querySelectorAll('.nav-menu a:not(.has-dropdown > a)');
    console.log('Found nav links:', navLinks.length);
    
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                window.closeMobileMenu();
            }
        });
    });
    
    // Handle dropdown toggle on mobile
    const dropdownToggles = document.querySelectorAll('.has-dropdown > a');
    console.log('Found dropdown toggles:', dropdownToggles.length);
    
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                const parent = this.parentElement;
                const megaMenu = parent.querySelector('.mega-menu');
                
                if (megaMenu) {
                    const isVisible = megaMenu.style.display === 'block';
                    megaMenu.style.display = isVisible ? 'none' : 'block';
                    megaMenu.classList.toggle('show', !isVisible);
                    console.log('Toggled mega menu:', !isVisible);
                }
            }
        });
    });
});

// Close mobile menu on window resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        window.closeMobileMenu();
        console.log('Menu closed due to resize');
    }
});

console.log('Mobile menu functions loaded:', {
    toggleMobileMenu: typeof window.toggleMobileMenu,
    closeMobileMenu: typeof window.closeMobileMenu
});

// ==========================================
// COLLAPSIBLE SECTIONS (Mobile)
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.category-section-toggle');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const content = this.nextElementSibling;
            
            // Toggle active state
            this.classList.toggle('active');
            content.classList.toggle('active');
            
            console.log('Section toggled:', this.textContent, content.classList.contains('active'));
        });
    });
});
