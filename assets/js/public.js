/**
 * Public Site JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize public functionality
    initMobileMenu();
    initSearchForm();
    initCouponCards();
    initScrollEffects();
    initLazyLoading();
});

/**
 * Mobile menu functionality
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const siteNav = document.querySelector('.site-nav');
    
    if (menuToggle && siteNav) {
        menuToggle.addEventListener('click', function() {
            siteNav.classList.toggle('active');
            this.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuToggle.contains(e.target) && !siteNav.contains(e.target)) {
                siteNav.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
    }
}

/**
 * Search form functionality
 */
function initSearchForm() {
    const searchForm = document.querySelector('.search-form');
    const searchInput = document.querySelector('.search-input');
    const searchSelect = document.querySelector('.search-select');
    
    if (searchForm) {
        // Auto-submit on select change
        if (searchSelect) {
            searchSelect.addEventListener('change', function() {
                searchForm.submit();
            });
        }
        
        // Search input enhancements
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function() {
                // Could implement live search here
            }, 300));
            
            // Clear search button
            const clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.className = 'search-clear';
            clearBtn.innerHTML = '&times;';
            clearBtn.title = 'Clear search';
            
            if (searchInput.value) {
                searchInput.parentNode.appendChild(clearBtn);
            }
            
            searchInput.addEventListener('input', function() {
                if (this.value) {
                    if (!this.parentNode.querySelector('.search-clear')) {
                        this.parentNode.appendChild(clearBtn);
                    }
                } else {
                    const existingClear = this.parentNode.querySelector('.search-clear');
                    if (existingClear) {
                        existingClear.remove();
                    }
                }
            });
            
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                this.remove();
                searchInput.focus();
            });
        }
    }
}

/**
 * Coupon cards functionality
 */
function initCouponCards() {
    const couponCards = document.querySelectorAll('.coupon-card');
    
    couponCards.forEach(card => {
        // Add hover effects
        card.addEventListener('mouseenter', function() {
            this.classList.add('hover');
        });
        
        card.addEventListener('mouseleave', function() {
            this.classList.remove('hover');
        });
        
        // Initialize countdown for this card
        const countdown = card.querySelector('.countdown');
        if (countdown) {
            const expiryDate = countdown.getAttribute('data-expiry');
            updateCountdown(countdown, expiryDate);
            
            // Update every minute
            setInterval(() => {
                updateCountdown(countdown, expiryDate);
            }, 60000);
        }
        
        // Add click-to-copy functionality for mobile
        const codeElement = card.querySelector('.coupon-code');
        if (codeElement && 'ontouchstart' in window) {
            codeElement.addEventListener('click', function() {
                const code = this.textContent;
                copyCouponCode(code, this);
            });
        }
    });
}

/**
 * Update countdown timer
 */
function updateCountdown(element, expiryDate) {
    const now = new Date().getTime();
    const expiry = new Date(expiryDate + ' 23:59:59').getTime();
    const timeLeft = expiry - now;
    
    const countdownText = element.querySelector('.countdown-text');
    if (!countdownText) return;
    
    if (timeLeft > 0) {
        const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        
        let text = '';
        if (days > 0) {
            text = `${days}d ${hours}h ${minutes}m`;
        } else if (hours > 0) {
            text = `${hours}h ${minutes}m`;
        } else {
            text = `${minutes}m`;
        }
        
        countdownText.textContent = text;
        element.style.display = 'block';
        
        // Add urgency class for last few hours
        if (timeLeft < 3 * 60 * 60 * 1000) { // Less than 3 hours
            element.classList.add('urgent');
        }
    } else {
        element.style.display = 'none';
        // Mark card as expired
        const card = element.closest('.coupon-card');
        if (card) {
            card.classList.add('expired');
        }
    }
}

/**
 * Copy coupon code to clipboard
 */
function copyCouponCode(code, element) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code).then(function() {
            showCopySuccess(element, code);
        }).catch(function() {
            fallbackCopyToClipboard(code, element);
        });
    } else {
        fallbackCopyToClipboard(code, element);
    }
}

/**
 * Fallback copy method for older browsers
 */
function fallbackCopyToClipboard(text, element) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        showCopySuccess(element, text);
    } catch (err) {
        console.error('Failed to copy text: ', err);
        showToast('Failed to copy coupon code', 'error');
    }
    
    document.body.removeChild(textArea);
}

/**
 * Show copy success feedback
 */
function showCopySuccess(element, code) {
    // Visual feedback on button
    if (element.tagName === 'BUTTON') {
        const originalText = element.textContent;
        element.textContent = '✓';
        element.style.color = '#28a745';
        
        setTimeout(() => {
            element.textContent = originalText;
            element.style.color = '';
        }, 2000);
    }
    
    // Show toast notification
    showToast(`Coupon code "${code}" copied to clipboard!`, 'success');
    
    // Add visual effect to the coupon card
    const card = element.closest('.coupon-card');
    if (card) {
        card.classList.add('copied');
        setTimeout(() => {
            card.classList.remove('copied');
        }, 1000);
    }
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.toast');
    existingToasts.forEach(toast => toast.remove());
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-content">
            <span class="toast-message">${message}</span>
            <button class="toast-close">&times;</button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Show toast
    setTimeout(() => {
        toast.classList.add('show');
    }, 100);
    
    // Auto-hide after 3 seconds
    setTimeout(() => {
        hideToast(toast);
    }, 3000);
    
    // Close button functionality
    toast.querySelector('.toast-close').addEventListener('click', () => {
        hideToast(toast);
    });
}

/**
 * Hide toast notification
 */
function hideToast(toast) {
    toast.classList.remove('show');
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

/**
 * Scroll effects
 */
function initScrollEffects() {
    const header = document.querySelector('.site-header');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Add/remove scrolled class
        if (scrollTop > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        // Hide/show header on scroll
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            header.classList.add('hidden');
        } else {
            header.classList.remove('hidden');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Smooth scroll for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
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
}

/**
 * Lazy loading for images
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove('lazy');
        });
    }
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function
 */
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

/**
 * Format date
 */
function formatDate(date) {
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(new Date(date));
}

/**
 * Check if element is in viewport
 */
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

/**
 * Animate elements on scroll
 */
function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    
    elements.forEach(element => {
        if (isInViewport(element)) {
            element.classList.add('animated');
        }
    });
}

// Initialize scroll animations
window.addEventListener('scroll', throttle(animateOnScroll, 100));
window.addEventListener('load', animateOnScroll);

