// Theme Main Entry Point - No jQuery, Modern ES6+
import Alpine from 'alpinejs';
import htmx from 'htmx.org';

// Import our modules
import { NavigationModule } from './modules/navigation.js';
import { FormsModule } from './modules/forms.js';
import { UIModule } from './modules/ui.js';
import { AlpineComponents } from './modules/alpine-components.js';

class ThemeSite {
    constructor() {
        this.modules = new Map();
        this.isReady = false;
    }

    init() {
        // Initialize Alpine.js
        this.initAlpine();
        
        // Initialize HTMX
        this.initHTMX();
        
        // Initialize modules
        this.initModules();
        
        // Set up global event listeners
        this.setupGlobalListeners();
        
        this.isReady = true;
        
        // Dispatch custom event
        document.dispatchEvent(new CustomEvent('themeReady', {
            detail: { site: this }
        }));
        
        console.log('🚀 Theme initialized with Alpine.js, HTMX and modern modules');
    }

    initAlpine() {
        // Register Alpine components
        AlpineComponents.register(Alpine);
        
        // Make Alpine globally available
        window.Alpine = Alpine;
        
        // Start Alpine
        Alpine.start();
        
        console.log('✅ Alpine.js initialized');
    }

    initHTMX() {
        // Configure HTMX
        htmx.config.requestClass = 'htmx-request';
        htmx.config.addedClass = 'htmx-added';
        htmx.config.settledClass = 'htmx-settled';
        htmx.config.swappingClass = 'htmx-swapping';
        
        // Make HTMX globally available
        window.htmx = htmx;
        
        // Global HTMX event listeners
        document.addEventListener('htmx:configRequest', (event) => {
            // Add nonce to all HTMX requests
            if (window.themeAjax?.nonce) {
                event.detail.headers['X-WP-Nonce'] = window.themeAjax.nonce;
            }
        });

        document.addEventListener('htmx:responseError', (event) => {
            console.error('HTMX Error:', event.detail);
        });
        
        console.log('✅ HTMX initialized');
    }

    initModules() {
        // Initialize navigation module
        this.modules.set('navigation', new NavigationModule());
        
        // Initialize forms module  
        this.modules.set('forms', new FormsModule());
        
        // Initialize UI module
        this.modules.set('ui', new UIModule());
        
        console.log('✅ Modules initialized:', Array.from(this.modules.keys()));
    }

    setupGlobalListeners() {
        // Handle smooth scrolling for anchor links
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href^="#"]');
            if (link && link.hash) {
                event.preventDefault();
                this.smoothScrollTo(link.hash);
            }
        });

        // Handle external links
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href^="http"]');
            if (link && !link.href.includes(window.location.hostname)) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener noreferrer');
            }
        });

        // Keyboard accessibility
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                // Close any open modals, dropdowns, etc.
                document.dispatchEvent(new CustomEvent('escape-pressed'));
            }
        });
    }

    smoothScrollTo(target, offset = 80) {
        const element = document.querySelector(target);
        if (element) {
            const elementPosition = element.offsetTop - offset;
            window.scrollTo({
                top: elementPosition,
                behavior: 'smooth'
            });
        }
    }

    getModule(name) {
        return this.modules.get(name);
    }

    // Public API for other scripts
    static getInstance() {
        if (!window.themeSite) {
            window.themeSite = new ThemeSite();
        }
        return window.themeSite;
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        ThemeSite.getInstance().init();
    });
} else {
    ThemeSite.getInstance().init();
}

// Hot Module Replacement for development
if (import.meta.hot) {
    import.meta.hot.accept();
}

// Export for external access
export { ThemeSite };