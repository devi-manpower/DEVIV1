// Simple mobile menu functions
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    
    if (mobileMenu && mobileMenuToggle) {
        const isActive = mobileMenu.classList.contains('active');
        
        if (isActive) {
            mobileMenu.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            document.body.style.overflow = '';
            } else {
            mobileMenu.classList.add('active');
            mobileMenuToggle.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        console.log('Mobile menu toggled:', !isActive);
        } else {
        console.error('Mobile menu elements not found');
    }
}

function closeMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    
    if (mobileMenu && mobileMenuToggle) {
        mobileMenu.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
        document.body.style.overflow = '';
        console.log('Mobile menu closed');
    }
}

// Initialize mobile menu
function initMobileMenu() {
    console.log('Initializing mobile menu...');
    
    // Mobile dropdowns
    const mobileDropdowns = document.querySelectorAll('.mobile-dropdown');
    mobileDropdowns.forEach(dropdown => {
        const dropdownBtn = dropdown.querySelector('.mobile-dropdown-btn');
        if (dropdownBtn) {
            dropdownBtn.addEventListener('click', function(e) {
        e.preventDefault();
                dropdown.classList.toggle('active');
            });
        }
    });

    // Close menu when clicking on links
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenu) {
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeMobileMenu();
            });
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        
        if (mobileMenu && mobileMenu.classList.contains('active') && 
            !mobileMenu.contains(event.target) && 
            !mobileMenuToggle.contains(event.target)) {
            closeMobileMenu();
        }
    });
    
    console.log('Mobile menu initialized');
}

// Import LanguageManager
import { LanguageManager } from './js/language.js';

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing mobile menu...');
    initMobileMenu();
    initStatsAnimation();
    
    // Force stats animation to run immediately and after a delay
    function forceStatsAnimation() {
        console.log('Forcing stats animation...');
        const stats = document.querySelectorAll('.stat-number');
        console.log('Found', stats.length, 'stat elements');
        
        stats.forEach((stat, index) => {
            const targetValue = stat.getAttribute('data-target');
            const target = parseInt(targetValue);
            console.log(`Stat ${index + 1}: target=${targetValue}, parsed=${target}`);
            
            if (target && !isNaN(target) && target > 0) {
                console.log('Animating stat:', targetValue, 'to', target);
                animateNumber(stat, target);
            } else {
                console.warn('Invalid target for stat:', targetValue);
            }
        });
    }
    
    // Run immediately
    forceStatsAnimation();
    
    // Also run after a delay to ensure DOM is fully ready
    setTimeout(forceStatsAnimation, 500);
    setTimeout(forceStatsAnimation, 1000);
    
    // Initialize view toggle functionality
    initViewToggle();

    // Initialize LanguageManager
    window.languageManager = new LanguageManager();
    window.languageManager.applyTranslations(); // Apply translations on load
});

// Stats animation function
function initStatsAnimation() {
    const stats = document.querySelectorAll('.stat-number');
    
    if (stats.length === 0) {
        console.log('No stats elements found');
        return;
    }

    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
                const stat = entry.target;
                const targetValue = stat.getAttribute('data-target');
                const target = parseInt(targetValue);
                
                // Validate the target value
                if (!targetValue || isNaN(target) || target <= 0) {
                    console.warn('Invalid target for stat:', targetValue);
                    stat.textContent = '0';
                    observer.unobserve(stat);
            return;
        }
        
                animateNumber(stat, target);
                observer.unobserve(stat);
            }
        });
    }, observerOptions);
    
    stats.forEach(stat => {
        observer.observe(stat);
    });
    
    console.log('Stats animation initialized for', stats.length, 'elements');
}

function animateNumber(element, target) {
    // Validate target value
    if (!target || isNaN(target) || target <= 0) {
        element.textContent = '0';
            return;
        }
        
    let current = 0;
    const increment = target / 50; // 50 steps for smooth animation
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 30); // 30ms per step = 1.5 seconds total
}

// View toggle functionality
function initViewToggle() {
    const viewButtons = document.querySelectorAll('.view-btn');
    const jobsGrid = document.querySelector('.jobs-grid');
    
    if (!viewButtons.length || !jobsGrid) {
        console.log('View toggle elements not found');
            return;
        }
        
    viewButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            viewButtons.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            btn.classList.add('active');
            
            // Update grid class
            const view = btn.dataset.view;
            if (view === 'list') {
                jobsGrid.classList.add('jobs-list-view');
        } else {
                jobsGrid.classList.remove('jobs-list-view');
            }
            
            console.log('View changed to:', view);
        });
    });
    
    console.log('View toggle initialized');
}

// Cookie Consent Management
class CookieConsent {
    constructor() {
        this.cookieName = 'devi_cookie_consent';
        this.cookieExpiry = 365; // days
        this.consent = this.getConsent();
        this.init();
    }

    init() {
        if (!this.consent) {
            this.showConsentBanner();
        }
        this.initSettingsModal();
    }

    getConsent() {
        const cookie = this.getCookie(this.cookieName);
        return cookie ? JSON.parse(cookie) : null;
    }

    setConsent(consent) {
        const expiryDate = new Date();
        expiryDate.setDate(expiryDate.getDate() + this.cookieExpiry);
        
        const cookieValue = JSON.stringify({
            ...consent,
            timestamp: new Date().toISOString()
        });
        
        document.cookie = `${this.cookieName}=${cookieValue}; expires=${expiryDate.toUTCString()}; path=/; SameSite=Lax`;
        this.consent = consent;
    }

    getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    showConsentBanner() {
        const banner = document.getElementById('cookie-consent');
        if (banner) {
            setTimeout(() => {
                banner.classList.add('show');
            }, 1000);
        }
    }

    hideConsentBanner() {
        const banner = document.getElementById('cookie-consent');
        if (banner) {
            banner.classList.remove('show');
        }
    }

    acceptAll() {
        const consent = {
            necessary: true,
            analytics: true,
            marketing: true
        };
        this.setConsent(consent);
        this.hideConsentBanner();
        this.loadAnalytics();
        this.loadMarketing();
    }

    acceptNecessary() {
        const consent = {
            necessary: true,
            analytics: false,
            marketing: false
        };
        this.setConsent(consent);
        this.hideConsentBanner();
    }

    openSettings() {
        const modal = document.getElementById('cookie-settings-modal');
        if (modal) {
            modal.classList.add('show');
            this.updateSettingsToggles();
        }
    }

    closeSettings() {
        const modal = document.getElementById('cookie-settings-modal');
        if (modal) {
            modal.classList.remove('show');
        }
    }

    updateSettingsToggles() {
        if (!this.consent) return;
        
        const toggles = document.querySelectorAll('.cookie-toggle');
        toggles.forEach(toggle => {
            const category = toggle.dataset.category;
            if (this.consent[category]) {
                toggle.classList.add('active');
            } else {
                toggle.classList.remove('active');
            }
        });
    }

    saveSettings() {
        const consent = {
            necessary: true, // Always true
            analytics: document.querySelector('[data-category="analytics"]').classList.contains('active'),
            marketing: document.querySelector('[data-category="marketing"]').classList.contains('active')
        };
        
        this.setConsent(consent);
        this.closeSettings();
        this.hideConsentBanner();
        
        if (consent.analytics) this.loadAnalytics();
        if (consent.marketing) this.loadMarketing();
    }

    initSettingsModal() {
        // Toggle functionality
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('cookie-toggle')) {
                const category = e.target.dataset.category;
                if (category === 'necessary') return; // Cannot disable necessary cookies
                
                e.target.classList.toggle('active');
            }
        });

        // Close modal on backdrop click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('cookie-settings-modal')) {
                this.closeSettings();
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeSettings();
            }
        });
    }

    loadAnalytics() {
        // Load Google Analytics or other analytics scripts
        console.log('Loading analytics...');
        // Example: gtag('consent', 'update', { analytics_storage: 'granted' });
    }

    loadMarketing() {
        // Load marketing scripts
        console.log('Loading marketing scripts...');
        // Example: gtag('consent', 'update', { ad_storage: 'granted' });
    }
}

// Initialize cookie consent when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.cookieConsent = new CookieConsent();
    
    // Event listeners for cookie consent buttons
    document.addEventListener('click', function(e) {
        if (e.target.matches('#accept-all-cookies')) {
            window.cookieConsent.acceptAll();
        } else if (e.target.matches('#accept-necessary-cookies')) {
            window.cookieConsent.acceptNecessary();
        } else if (e.target.matches('#cookie-settings-btn')) {
            window.cookieConsent.openSettings();
        } else if (e.target.matches('#save-cookie-settings')) {
            window.cookieConsent.saveSettings();
        } else if (e.target.matches('#cancel-cookie-settings')) {
            window.cookieConsent.closeSettings();
        } else if (e.target.matches('.cookie-consent-close')) {
            window.cookieConsent.hideConsentBanner();
        } else if (e.target.matches('.cookie-settings-close')) {
            window.cookieConsent.closeSettings();
        }
    });
});