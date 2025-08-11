// UI Module - Handle general UI interactions
export class UIModule {
    constructor() {
        this.init();
    }

    init() {
        this.setupModals();
        this.setupTabs();
        this.setupAccordions();
        this.setupTooltips();
        this.setupLazyLoading();
        this.setupScrollAnimations();
    }

    setupModals() {
        const modalTriggers = document.querySelectorAll('[data-modal-trigger]');
        const modals = document.querySelectorAll('.modal');
        
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                const modalId = trigger.getAttribute('data-modal-trigger');
                this.openModal(modalId);
            });
        });

        modals.forEach(modal => {
            // Close on backdrop click
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal(modal);
                }
            });

            // Close on close button click
            const closeButtons = modal.querySelectorAll('[data-modal-close]');
            closeButtons.forEach(button => {
                button.addEventListener('click', () => this.closeModal(modal));
            });
        });

        // Close modals on escape
        document.addEventListener('escape-pressed', () => {
            const openModal = document.querySelector('.modal.active');
            if (openModal) {
                this.closeModal(openModal);
            }
        });
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.classList.add('modal-open');
            
            // Focus management
            const focusableElement = modal.querySelector('input, button, [tabindex]');
            if (focusableElement) {
                focusableElement.focus();
            }
        }
    }

    closeModal(modal) {
        if (typeof modal === 'string') {
            modal = document.getElementById(modal);
        }
        
        if (modal) {
            modal.classList.remove('active');
            document.body.classList.remove('modal-open');
        }
    }

    setupTabs() {
        const tabContainers = document.querySelectorAll('.tabs');
        
        tabContainers.forEach(container => {
            const tabButtons = container.querySelectorAll('.tab-button');
            const tabPanels = container.querySelectorAll('.tab-panel');
            
            tabButtons.forEach((button, index) => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    // Remove active class from all tabs and panels
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanels.forEach(panel => panel.classList.remove('active'));
                    
                    // Add active class to clicked tab and corresponding panel
                    button.classList.add('active');
                    if (tabPanels[index]) {
                        tabPanels[index].classList.add('active');
                    }
                });
            });
        });
    }

    setupAccordions() {
        const accordions = document.querySelectorAll('.accordion-item');
        
        accordions.forEach(item => {
            const trigger = item.querySelector('.accordion-trigger');
            const content = item.querySelector('.accordion-content');
            
            if (trigger && content) {
                trigger.addEventListener('click', () => {
                    const isOpen = item.classList.contains('active');
                    
                    // Close all other accordions (if not multi-open)
                    const container = item.closest('.accordion');
                    if (container && !container.classList.contains('multi-open')) {
                        container.querySelectorAll('.accordion-item.active').forEach(openItem => {
                            if (openItem !== item) {
                                openItem.classList.remove('active');
                            }
                        });
                    }
                    
                    // Toggle current item
                    item.classList.toggle('active', !isOpen);
                    trigger.setAttribute('aria-expanded', !isOpen);
                });
            }
        });
    }

    setupTooltips() {
        const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
        
        tooltipTriggers.forEach(trigger => {
            const tooltipText = trigger.getAttribute('data-tooltip');
            let tooltip = null;
            
            trigger.addEventListener('mouseenter', () => {
                tooltip = this.createTooltip(tooltipText);
                document.body.appendChild(tooltip);
                this.positionTooltip(trigger, tooltip);
            });
            
            trigger.addEventListener('mouseleave', () => {
                if (tooltip) {
                    tooltip.remove();
                    tooltip = null;
                }
            });
        });
    }

    createTooltip(text) {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = text;
        return tooltip;
    }

    positionTooltip(trigger, tooltip) {
        const triggerRect = trigger.getBoundingClientRect();
        const tooltipRect = tooltip.getBoundingClientRect();
        
        tooltip.style.position = 'absolute';
        tooltip.style.left = `${triggerRect.left + (triggerRect.width / 2) - (tooltipRect.width / 2)}px`;
        tooltip.style.top = `${triggerRect.top - tooltipRect.height - 10}px`;
    }

    setupLazyLoading() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            lazyImages.forEach(img => imageObserver.observe(img));
        } else {
            // Fallback for older browsers
            lazyImages.forEach(img => {
                img.src = img.dataset.src;
                img.classList.remove('lazy');
            });
        }
    }

    setupScrollAnimations() {
        const animatedElements = document.querySelectorAll('[data-animate]');
        
        if ('IntersectionObserver' in window && animatedElements.length > 0) {
            const animationObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const element = entry.target;
                        const animation = element.getAttribute('data-animate');
                        element.classList.add('animate', `animate-${animation}`);
                        animationObserver.unobserve(element);
                    }
                });
            }, {
                threshold: 0.1
            });
            
            animatedElements.forEach(el => animationObserver.observe(el));
        }
    }

    // Utility methods
    fadeIn(element, duration = 300) {
        element.style.opacity = '0';
        element.style.display = 'block';
        
        const start = performance.now();
        
        const animate = (currentTime) => {
            const elapsed = currentTime - start;
            const progress = Math.min(elapsed / duration, 1);
            
            element.style.opacity = progress;
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        };
        
        requestAnimationFrame(animate);
    }

    fadeOut(element, duration = 300) {
        const start = performance.now();
        
        const animate = (currentTime) => {
            const elapsed = currentTime - start;
            const progress = Math.min(elapsed / duration, 1);
            
            element.style.opacity = 1 - progress;
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                element.style.display = 'none';
            }
        };
        
        requestAnimationFrame(animate);
    }
}
