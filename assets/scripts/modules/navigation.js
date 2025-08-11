// Navigation Module - Handle menu interactions
export class NavigationModule {
    constructor() {
        this.mobileMenuOpen = false;
        this.init();
    }

    init() {
        this.setupMobileMenu();
        this.setupDropdowns();
        this.setupScrollHeader();
    }

    setupMobileMenu() {
        const toggleButtons = document.querySelectorAll('.menu-toggle, [data-toggle="mobile-menu"]');
        const mobileMenu = document.querySelector('.mobile-menu, .nav-menu');

        toggleButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMobileMenu(button, mobileMenu);
            });
        });

        // Close mobile menu on escape
        document.addEventListener('escape-pressed', () => {
            if (this.mobileMenuOpen) {
                this.closeMobileMenu();
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (this.mobileMenuOpen && 
                !e.target.closest('.mobile-menu') && 
                !e.target.closest('.menu-toggle')) {
                this.closeMobileMenu();
            }
        });
    }

    toggleMobileMenu(button, menu) {
        this.mobileMenuOpen = !this.mobileMenuOpen;
        
        button?.classList.toggle('active', this.mobileMenuOpen);
        menu?.classList.toggle('active', this.mobileMenuOpen);
        
        // Update aria attributes
        button?.setAttribute('aria-expanded', this.mobileMenuOpen);
        
        // Prevent body scroll when menu is open
        document.body.style.overflow = this.mobileMenuOpen ? 'hidden' : '';
        
        console.log(`Mobile menu ${this.mobileMenuOpen ? 'opened' : 'closed'}`);
    }

    closeMobileMenu() {
        this.mobileMenuOpen = false;
        
        const button = document.querySelector('.menu-toggle');
        const menu = document.querySelector('.mobile-menu, .nav-menu');
        
        button?.classList.remove('active');
        menu?.classList.remove('active');
        button?.setAttribute('aria-expanded', 'false');
        
        document.body.style.overflow = '';
    }

    setupDropdowns() {
        const dropdownToggles = document.querySelectorAll('[data-dropdown-toggle]');
        
        dropdownToggles.forEach(toggle => {
            const dropdownId = toggle.getAttribute('data-dropdown-toggle');
            const dropdown = document.getElementById(dropdownId);
            
            if (dropdown) {
                toggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleDropdown(dropdown, toggle);
                });
            }
        });
    }

    toggleDropdown(dropdown, toggle) {
        const isOpen = dropdown.classList.contains('active');
        
        // Close all other dropdowns
        document.querySelectorAll('.dropdown.active').forEach(d => {
            if (d !== dropdown) {
                d.classList.remove('active');
            }
        });
        
        dropdown.classList.toggle('active', !isOpen);
        toggle.setAttribute('aria-expanded', !isOpen);
    }

    setupScrollHeader() {
        let lastScrollY = window.scrollY;
        const header = document.querySelector('.site-header, header');
        
        if (!header) return;

        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            // Add/remove scrolled class
            header.classList.toggle('scrolled', currentScrollY > 100);
            
            // Hide/show header on scroll
            if (currentScrollY > lastScrollY && currentScrollY > 200) {
                header.classList.add('header-hidden');
            } else {
                header.classList.remove('header-hidden');
            }
            
            lastScrollY = currentScrollY;
        });
    }
}
