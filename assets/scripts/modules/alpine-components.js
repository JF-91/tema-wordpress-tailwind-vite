// Alpine.js Components - Reusable Alpine components
export class AlpineComponents {
    static register(Alpine) {
        // Navigation component
        Alpine.data('navigation', () => ({
            isOpen: false,
            
            toggle() {
                this.isOpen = !this.isOpen;
                document.body.style.overflow = this.isOpen ? 'hidden' : '';
            },
            
            close() {
                this.isOpen = false;
                document.body.style.overflow = '';
            }
        }));

        // Modal component
        Alpine.data('modal', (initialOpen = false) => ({
            isOpen: initialOpen,
            
            open() {
                this.isOpen = true;
                document.body.classList.add('modal-open');
            },
            
            close() {
                this.isOpen = false;
                document.body.classList.remove('modal-open');
            },
            
            init() {
                // Close on escape key
                this.$watch('isOpen', (value) => {
                    if (value) {
                        const closeOnEscape = (e) => {
                            if (e.key === 'Escape') {
                                this.close();
                                document.removeEventListener('keydown', closeOnEscape);
                            }
                        };
                        document.addEventListener('keydown', closeOnEscape);
                    }
                });
            }
        }));

        // Dropdown component
        Alpine.data('dropdown', () => ({
            isOpen: false,
            
            toggle() {
                this.isOpen = !this.isOpen;
            },
            
            close() {
                this.isOpen = false;
            },
            
            init() {
                // Close when clicking outside
                const handleClickOutside = (e) => {
                    if (!this.$el.contains(e.target)) {
                        this.close();
                    }
                };
                
                this.$watch('isOpen', (value) => {
                    if (value) {
                        setTimeout(() => {
                            document.addEventListener('click', handleClickOutside);
                        }, 1);
                    } else {
                        document.removeEventListener('click', handleClickOutside);
                    }
                });
            }
        }));

        // Tabs component
        Alpine.data('tabs', (defaultTab = 0) => ({
            activeTab: defaultTab,
            
            setActiveTab(index) {
                this.activeTab = index;
            },
            
            isActiveTab(index) {
                return this.activeTab === index;
            }
        }));

        // Accordion component
        Alpine.data('accordion', (multiOpen = false) => ({
            openItems: [],
            
            toggle(index) {
                if (this.openItems.includes(index)) {
                    this.openItems = this.openItems.filter(i => i !== index);
                } else {
                    if (multiOpen) {
                        this.openItems.push(index);
                    } else {
                        this.openItems = [index];
                    }
                }
            },
            
            isOpen(index) {
                return this.openItems.includes(index);
            }
        }));

        // Counter component
        Alpine.data('counter', (initialValue = 0, min = null, max = null) => ({
            count: initialValue,
            
            increment() {
                if (max === null || this.count < max) {
                    this.count++;
                }
            },
            
            decrement() {
                if (min === null || this.count > min) {
                    this.count--;
                }
            },
            
            reset() {
                this.count = initialValue;
            }
        }));

        // Form component
        Alpine.data('form', () => ({
            isSubmitting: false,
            message: '',
            messageType: 'info',
            
            async submit(formData, action) {
                this.isSubmitting = true;
                this.clearMessage();
                
                try {
                    const data = new FormData();
                    Object.entries(formData).forEach(([key, value]) => {
                        data.append(key, value);
                    });
                    data.append('action', action);
                    
                    if (window.themeAjax?.nonce) {
                        data.append('nonce', window.themeAjax.nonce);
                    }
                    
                    const response = await fetch(window.themeAjax?.ajaxurl || '/wp-admin/admin-ajax.php', {
                        method: 'POST',
                        body: data
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showMessage(result.data?.message || 'Success!', 'success');
                        return result;
                    } else {
                        this.showMessage(result.data?.message || 'An error occurred', 'error');
                        throw new Error(result.data?.message || 'Form submission failed');
                    }
                } catch (error) {
                    this.showMessage('Network error. Please try again.', 'error');
                    throw error;
                } finally {
                    this.isSubmitting = false;
                }
            },
            
            showMessage(text, type = 'info') {
                this.message = text;
                this.messageType = type;
                
                if (type === 'success') {
                    setTimeout(() => this.clearMessage(), 5000);
                }
            },
            
            clearMessage() {
                this.message = '';
                this.messageType = 'info';
            }
        }));

        // Search component
        Alpine.data('search', () => ({
            query: '',
            results: [],
            isLoading: false,
            isOpen: false,
            
            async search() {
                if (this.query.length < 2) {
                    this.results = [];
                    this.isOpen = false;
                    return;
                }
                
                this.isLoading = true;
                
                try {
                    const response = await fetch(`/wp-json/wp/v2/search?search=${encodeURIComponent(this.query)}`);
                    const results = await response.json();
                    
                    this.results = results;
                    this.isOpen = results.length > 0;
                } catch (error) {
                    console.error('Search error:', error);
                    this.results = [];
                    this.isOpen = false;
                } finally {
                    this.isLoading = false;
                }
            },
            
            selectResult(result) {
                window.location.href = result.url;
            },
            
            clear() {
                this.query = '';
                this.results = [];
                this.isOpen = false;
            }
        }));

        // Filter component
        Alpine.data('filter', (items = []) => ({
            items: items,
            filteredItems: items,
            filters: {},
            sortBy: '',
            sortOrder: 'asc',
            
            applyFilters() {
                let filtered = [...this.items];
                
                // Apply filters
                Object.entries(this.filters).forEach(([key, value]) => {
                    if (value && value !== 'all') {
                        filtered = filtered.filter(item => {
                            if (Array.isArray(item[key])) {
                                return item[key].includes(value);
                            }
                            return item[key] === value;
                        });
                    }
                });
                
                // Apply sorting
                if (this.sortBy) {
                    filtered.sort((a, b) => {
                        let aVal = a[this.sortBy];
                        let bVal = b[this.sortBy];
                        
                        // Handle different data types
                        if (typeof aVal === 'string') {
                            aVal = aVal.toLowerCase();
                            bVal = bVal.toLowerCase();
                        }
                        
                        if (this.sortOrder === 'desc') {
                            return bVal > aVal ? 1 : -1;
                        }
                        return aVal > bVal ? 1 : -1;
                    });
                }
                
                this.filteredItems = filtered;
            },
            
            setFilter(key, value) {
                this.filters[key] = value;
                this.applyFilters();
            },
            
            setSorting(field, order = 'asc') {
                this.sortBy = field;
                this.sortOrder = order;
                this.applyFilters();
            },
            
            clearFilters() {
                this.filters = {};
                this.sortBy = '';
                this.filteredItems = [...this.items];
            }
        }));

        console.log('✅ Alpine.js components registered');
    }
}
