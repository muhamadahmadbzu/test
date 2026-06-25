/**
 * LocalScale Partners Theme - Main JavaScript
 * Handles mobile navigation, scroll effects, form validation, and animations
 */

(function() {
    'use strict';

    // DOM Elements
    const header = document.querySelector('.site-header');
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNavigation = document.querySelector('.main-navigation');
    const leadForm = document.getElementById('lead-form');
    
    // ============================================
    // MOBILE NAVIGATION
    // ============================================
    
    function initMobileNavigation() {
        if (!mobileMenuToggle || !mainNavigation) return;
        
        mobileMenuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            mainNavigation.classList.toggle('active');
            
            // Animate hamburger menu
            const bars = this.querySelectorAll('.bar');
            if (!isExpanded) {
                bars[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                bars[1].style.opacity = '0';
                bars[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                bars[0].style.transform = 'none';
                bars[1].style.opacity = '1';
                bars[2].style.transform = 'none';
            }
        });
        
        // Close menu on outside click
        document.addEventListener('click', function(event) {
            if (!mainNavigation.contains(event.target) && 
                !mobileMenuToggle.contains(event.target) &&
                mainNavigation.classList.contains('active')) {
                mobileMenuToggle.click();
            }
        });
        
        // Close menu on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && mainNavigation.classList.contains('active')) {
                mobileMenuToggle.click();
            }
        });
    }
    
    // ============================================
    // HEADER SCROLL EFFECT
    // ============================================
    
    function initHeaderScroll() {
        if (!header) return;
        
        let lastScroll = 0;
        
        function handleScroll() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        }
        
        // Throttle scroll events for performance
        let ticking = false;
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        });
        
        // Initial check
        handleScroll();
    }
    
    // ============================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if it's just "#" or if the target doesn't exist
                if (href === '#' || !document.querySelector(href)) return;
                
                e.preventDefault();
                
                const target = document.querySelector(href);
                const headerHeight = header ? header.offsetHeight : 0;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Update URL without scrolling
                history.pushState(null, null, href);
                
                // Close mobile menu if open
                if (mainNavigation && mainNavigation.classList.contains('active')) {
                    mobileMenuToggle.click();
                }
            });
        });
    }
    
    // ============================================
    // FORM VALIDATION & SUBMISSION
    // ============================================
    
    function initFormValidation() {
        if (!leadForm) return;
        
        leadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // Client-side validation
            const errors = [];
            
            if (!data.name || data.name.trim().length < 2) {
                errors.push('Please enter your full name.');
            }
            
            if (!data.email || !isValidEmail(data.email)) {
                errors.push('Please enter a valid business email.');
            }
            
            if (!data.phone || data.phone.replace(/\D/g, '').length < 10) {
                errors.push('Please enter a valid phone number.');
            }
            
            if (!data.business || data.business.trim().length < 2) {
                errors.push('Please enter your business name.');
            }
            
            if (!data.service) {
                errors.push('Please select a service.');
            }
            
            if (errors.length > 0) {
                showFormErrors(errors);
                return;
            }
            
            // Show loading state
            const submitButton = this.querySelector('.form-submit');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Submitting...';
            submitButton.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                showFormSuccess();
                submitButton.textContent = originalText;
                submitButton.disabled = false;
                leadForm.reset();
            }, 1500);
        });
        
        // Real-time validation on blur
        leadForm.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function validateField(field) {
        const value = field.value.trim();
        let error = '';
        
        switch(field.id) {
            case 'name':
                if (value.length < 2) {
                    error = 'Name must be at least 2 characters.';
                }
                break;
            case 'email':
                if (!isValidEmail(value)) {
                    error = 'Please enter a valid email address.';
                }
                break;
            case 'phone':
                if (value.replace(/\D/g, '').length < 10) {
                    error = 'Please enter a valid phone number.';
                }
                break;
            case 'business':
                if (value.length < 2) {
                    error = 'Please enter your business name.';
                }
                break;
        }
        
        if (error) {
            showFieldError(field, error);
        }
    }
    
    function showFieldError(field, message) {
        clearFieldError(field);
        
        field.style.borderColor = 'var(--color-error)';
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = 'var(--color-error)';
        errorDiv.style.fontSize = 'var(--font-size-sm)';
        errorDiv.style.marginTop = 'var(--spacing-1)';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }
    
    function clearFieldError(field) {
        field.style.borderColor = '';
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    function showFormErrors(errors) {
        // Remove existing error messages
        const existingError = leadForm.querySelector('.form-errors');
        if (existingError) {
            existingError.remove();
        }
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-errors';
        errorDiv.style.backgroundColor = 'rgba(220, 53, 69, 0.1)';
        errorDiv.style.border = '1px solid var(--color-error)';
        errorDiv.style.borderRadius = 'var(--radius-md)';
        errorDiv.style.padding = 'var(--spacing-4)';
        errorDiv.style.marginBottom = 'var(--spacing-6)';
        
        const errorList = document.createElement('ul');
        errorList.style.margin = '0';
        errorList.style.paddingLeft = 'var(--spacing-6)';
        errorList.style.color = 'var(--color-error)';
        
        errors.forEach(function(error) {
            const li = document.createElement('li');
            li.style.marginBottom = 'var(--spacing-1)';
            li.textContent = error;
            errorList.appendChild(li);
        });
        
        errorDiv.appendChild(errorList);
        leadForm.insertBefore(errorDiv, leadForm.firstChild);
        
        // Scroll to errors
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    
    function showFormSuccess() {
        // Remove existing messages
        const existingMessage = leadForm.querySelector('.form-success');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        const successDiv = document.createElement('div');
        successDiv.className = 'form-success';
        successDiv.style.backgroundColor = 'rgba(40, 167, 69, 0.1)';
        successDiv.style.border = '1px solid var(--color-success)';
        successDiv.style.borderRadius = 'var(--radius-md)';
        successDiv.style.padding = 'var(--spacing-6)';
        successDiv.style.textAlign = 'center';
        
        successDiv.innerHTML = `
            <h3 style="color: var(--color-success); margin-bottom: var(--spacing-2);">Thank You!</h3>
            <p style="margin-bottom: 0;">Your free audit request has been received. We'll contact you within 24 hours.</p>
        `;
        
        leadForm.innerHTML = '';
        leadForm.appendChild(successDiv);
    }
    
    // ============================================
    // INTERSECTION OBSERVER FOR ANIMATIONS
    // ============================================
    
    function initAnimations() {
        if (!('IntersectionObserver' in window)) return;
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe elements for animation
        document.querySelectorAll('.service-card, .case-study-card, .testimonial-card').forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }
    
    // Add animation styles
    function addAnimationStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .animate-in {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
        `;
        document.head.appendChild(style);
    }
    
    // ============================================
    // LAZY LOADING IMAGES
    // ============================================
    
    function initLazyLoading() {
        if ('loading' in HTMLImageElement.prototype) {
            // Native lazy loading supported
            document.querySelectorAll('img').forEach(function(img) {
                img.setAttribute('loading', 'lazy');
            });
        } else {
            // Fallback for browsers without native support
            const imageObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img[data-src]').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
    }
    
    // ============================================
    // STICKY CTA BUTTON (MOBILE)
    // ============================================
    
    function initStickyCTA() {
        // Create sticky CTA for mobile
        if (window.innerWidth <= 768) {
            const stickyCTA = document.createElement('a');
            stickyCTA.href = '#contact';
            stickyCTA.className = 'sticky-cta';
            stickyCTA.textContent = 'Get Free Audit';
            stickyCTA.style.cssText = `
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background-color: var(--color-secondary);
                color: white;
                padding: 12px 32px;
                border-radius: 50px;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                z-index: 1000;
                transition: transform 0.3s ease;
            `;
            
            document.body.appendChild(stickyCTA);
            
            // Hide on scroll up, show on scroll down
            let lastScroll = 0;
            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                if (currentScroll > lastScroll && currentScroll > 200) {
                    stickyCTA.style.transform = 'translateX(-50%) translateY(0)';
                } else {
                    stickyCTA.style.transform = 'translateX(-50%) translateY(100%)';
                }
                lastScroll = currentScroll;
            });
        }
    }
    
    // ============================================
    // INITIALIZE ALL FUNCTIONS
    // ============================================
    
    function init() {
        // Add JS-enabled class to body
        document.body.classList.add('js-enabled');
        
        // Initialize all modules
        initMobileNavigation();
        initHeaderScroll();
        initSmoothScroll();
        initFormValidation();
        initAnimations();
        addAnimationStyles();
        initLazyLoading();
        initStickyCTA();
        
        console.log('LocalScale theme initialized successfully.');
    }
    
    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();
