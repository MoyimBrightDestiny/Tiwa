// FixIt Depot - Main JavaScript File
// Enhanced interactivity and animations

document.addEventListener('DOMContentLoaded', function() {
    
    // === SCROLL ANIMATIONS ===
    function initScrollAnimations() {
        const scrollElements = document.querySelectorAll('.scroll-reveal');
        
        const elementInView = (el, dividend = 1) => {
            const elementTop = el.getBoundingClientRect().top;
            return (
                elementTop <= (window.innerHeight || document.documentElement.clientHeight) / dividend
            );
        };
        
        const elementOutofView = (el) => {
            const elementTop = el.getBoundingClientRect().top;
            return (
                elementTop > (window.innerHeight || document.documentElement.clientHeight)
            );
        };
        
        const displayScrollElement = (element) => {
            element.classList.add('revealed');
        };
        
        const hideScrollElement = (element) => {
            element.classList.remove('revealed');
        };
        
        const handleScrollAnimation = () => {
            scrollElements.forEach((el) => {
                if (elementInView(el, 1.25)) {
                    displayScrollElement(el);
                } else if (elementOutofView(el)) {
                    hideScrollElement(el);
                }
            });
        };
        
        window.addEventListener('scroll', handleScrollAnimation);
        handleScrollAnimation(); // Initial check
    }
    
    // === SMOOTH SCROLLING ===
    function initSmoothScrolling() {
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
    }
    
    // === NAVBAR SCROLL EFFECT ===
    function initNavbarEffects() {
        const header = document.querySelector('.header');
        if (!header) return;
        
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                header.style.background = 'rgba(5,7,10,0.95)';
                header.style.backdropFilter = 'blur(20px)';
            } else {
                header.style.background = 'rgba(5,7,10,0.9)';
                header.style.backdropFilter = 'blur(16px)';
            }
            
            lastScrollY = currentScrollY;
        });
    }
    
    // === COUNTER ANIMATION ===
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number, .counter');
        
        const animateCounter = (counter) => {
            const target = parseInt(counter.textContent.replace(/[^0-9]/g, ''));
            const increment = target / 100;
            let count = 0;
            
            const updateCounter = () => {
                if (count < target) {
                    count += increment;
                    counter.textContent = Math.ceil(count).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString() + (counter.textContent.includes('+') ? '+' : '');
                }
            };
            
            updateCounter();
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => observer.observe(counter));
    }
    
    // === FAQ FUNCTIONALITY ===
    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const toggle = item.querySelector('.faq-toggle');
            
            if (question && answer) {
                question.addEventListener('click', () => {
                    const isActive = answer.classList.contains('active');
                    
                    // Close all other FAQs
                    faqItems.forEach(otherItem => {
                        const otherAnswer = otherItem.querySelector('.faq-answer');
                        const otherToggle = otherItem.querySelector('.faq-toggle');
                        otherAnswer?.classList.remove('active');
                        otherToggle?.classList.remove('active');
                    });
                    
                    // Toggle current FAQ
                    if (!isActive) {
                        answer.classList.add('active');
                        toggle?.classList.add('active');
                    }
                });
            }
        });
    }
    
    // === FORM ENHANCEMENTS ===
    function enhanceForms() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, textarea, select');
            
            inputs.forEach(input => {
                // Add floating label effect
                if (input.type !== 'hidden' && input.type !== 'submit' && input.type !== 'checkbox' && input.type !== 'radio') {
                    input.addEventListener('focus', () => {
                        input.parentElement?.classList.add('focused');
                    });
                    
                    input.addEventListener('blur', () => {
                        if (!input.value) {
                            input.parentElement?.classList.remove('focused');
                        }
                    });
                    
                    // Check if already has value on page load
                    if (input.value) {
                        input.parentElement?.classList.add('focused');
                    }
                }
            });
            
            // Add form submission loading state
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalText = submitBtn.textContent;
                    submitBtn.innerHTML = '<div class="loading-spinner" style="width:16px;height:16px;margin:0 auto;"></div>';
                    
                    // Re-enable after 5 seconds to prevent permanent lockout
                    setTimeout(() => {
                        if (submitBtn.disabled) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalText;
                        }
                    }, 5000);
                }
            });
        });
    }
    
    // === PRODUCT HOVER EFFECTS ===
    function initProductHovers() {
        const productCards = document.querySelectorAll('.card-product');
        
        productCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0) scale(1)';
            });
        });
    }
    
    // === LOADING STATES ===
    function showLoading(element) {
        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner';
        spinner.style.margin = '20px auto';
        element.innerHTML = '';
        element.appendChild(spinner);
    }
    
    // === NOTIFICATION SYSTEM ===
    function showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'error' ? '#ff8a80' : type === 'success' ? '#7ee0a3' : '#00d1ff'};
            color: #0b1015;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            z-index: 1000;
            font-weight: 600;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        `;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Animate in
        requestAnimationFrame(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        });
        
        // Auto remove
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, duration);
    }
    
    // === SEARCH FUNCTIONALITY ===
    function initSearch() {
        const searchInputs = document.querySelectorAll('input[type="search"], .search-input');
        
        searchInputs.forEach(input => {
            let searchTimeout;
            
            input.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const query = this.value.trim();
                    if (query.length >= 2) {
                        performSearch(query);
                    }
                }, 300);
            });
        });
    }
    
    function performSearch(query) {
        // Basic search implementation - can be enhanced
        console.log('Searching for:', query);
    }
    
    // === IMAGE LAZY LOADING ===
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // === INITIALIZE ALL FEATURES ===
    function initializeWebsite() {
        initScrollAnimations();
        initSmoothScrolling();
        initNavbarEffects();
        animateCounters();
        initFAQ();
        enhanceForms();
        initProductHovers();
        initSearch();
        initLazyLoading();
        
        // Add global error handler
        window.addEventListener('error', function(e) {
            console.error('JavaScript Error:', e.error);
        });
        
        // Performance monitoring
        if ('performance' in window) {
            window.addEventListener('load', () => {
                setTimeout(() => {
                    const perfData = performance.timing;
                    const loadTime = perfData.loadEventEnd - perfData.navigationStart;
                    console.log(`Page loaded in ${loadTime}ms`);
                }, 0);
            });
        }
    }
    
    // Start the website
    initializeWebsite();
    
    // Expose useful functions globally
    window.FixItDepot = {
        showNotification,
        showLoading,
        performSearch
    };
});
