// Forms Module - Handle form interactions and AJAX submissions
export class FormsModule {
    constructor() {
        this.init();
    }

    init() {
        this.setupAjaxForms();
        this.setupFormValidation();
        this.setupFileUploads();
    }

    setupAjaxForms() {
        const ajaxForms = document.querySelectorAll('.ajax-form, [data-ajax-form]');
        
        ajaxForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleAjaxSubmission(form);
            });
        });
    }

    async handleAjaxSubmission(form) {
        const submitButton = form.querySelector('[type="submit"]');
        const messageContainer = form.querySelector('.form-message, [data-form-message]');
        
        // Show loading state
        this.setLoadingState(form, true);
        
        try {
            const formData = new FormData(form);
            const action = form.dataset.action || form.getAttribute('data-action');
            
            if (action) {
                formData.append('action', action);
            }
            
            if (window.themeAjax?.nonce) {
                formData.append('nonce', window.themeAjax.nonce);
            }

            const response = await fetch(window.themeAjax?.ajaxurl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();
            
            if (result.success) {
                this.showMessage(messageContainer, result.data?.message || 'Success!', 'success');
                
                // Reset form if successful
                if (form.dataset.resetOnSuccess !== 'false') {
                    form.reset();
                }
                
                // Trigger custom event
                form.dispatchEvent(new CustomEvent('form-success', {
                    detail: { result, form }
                }));
            } else {
                this.showMessage(messageContainer, result.data?.message || 'An error occurred', 'error');
                
                form.dispatchEvent(new CustomEvent('form-error', {
                    detail: { result, form }
                }));
            }
            
        } catch (error) {
            console.error('Form submission error:', error);
            this.showMessage(messageContainer, 'Network error. Please try again.', 'error');
        } finally {
            this.setLoadingState(form, false);
        }
    }

    setLoadingState(form, isLoading) {
        const submitButton = form.querySelector('[type="submit"]');
        const spinner = form.querySelector('.form-spinner');
        
        if (submitButton) {
            submitButton.disabled = isLoading;
            submitButton.classList.toggle('loading', isLoading);
            
            // Store original text
            if (isLoading) {
                submitButton.dataset.originalText = submitButton.textContent;
                submitButton.textContent = submitButton.dataset.loadingText || 'Loading...';
            } else {
                submitButton.textContent = submitButton.dataset.originalText || submitButton.textContent;
            }
        }
        
        if (spinner) {
            spinner.style.display = isLoading ? 'block' : 'none';
        }
    }

    showMessage(container, message, type = 'info') {
        if (!container) return;
        
        container.innerHTML = `<div class="form-message-item ${type}">${message}</div>`;
        container.style.display = 'block';
        
        // Auto-hide success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                container.style.display = 'none';
            }, 5000);
        }
    }

    setupFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', () => this.validateField(input));
                input.addEventListener('input', () => this.clearFieldError(input));
            });
            
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            });
        });
    }

    validateField(field) {
        const value = field.value.trim();
        const type = field.type;
        let isValid = true;
        let message = '';

        // Required validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'This field is required';
        }
        
        // Email validation
        else if (type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Please enter a valid email address';
            }
        }
        
        // URL validation
        else if (type === 'url' && value) {
            try {
                new URL(value);
            } catch {
                isValid = false;
                message = 'Please enter a valid URL';
            }
        }

        this.setFieldValidation(field, isValid, message);
        return isValid;
    }

    validateForm(form) {
        const requiredFields = form.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    setFieldValidation(field, isValid, message) {
        const container = field.closest('.form-field') || field.parentElement;
        const errorElement = container.querySelector('.field-error') || this.createErrorElement();
        
        field.classList.toggle('error', !isValid);
        
        if (!isValid) {
            errorElement.textContent = message;
            if (!container.contains(errorElement)) {
                container.appendChild(errorElement);
            }
        } else {
            errorElement.textContent = '';
        }
    }

    clearFieldError(field) {
        field.classList.remove('error');
        const container = field.closest('.form-field') || field.parentElement;
        const errorElement = container.querySelector('.field-error');
        if (errorElement) {
            errorElement.textContent = '';
        }
    }

    createErrorElement() {
        const element = document.createElement('div');
        element.className = 'field-error';
        return element;
    }

    setupFileUploads() {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.handleFileUpload(e.target);
            });
        });
    }

    handleFileUpload(input) {
        const files = Array.from(input.files);
        const preview = input.parentElement.querySelector('.file-preview');
        
        if (preview && files.length > 0) {
            const fileList = files.map(file => 
                `<div class="file-item">${file.name} (${this.formatFileSize(file.size)})</div>`
            ).join('');
            
            preview.innerHTML = fileList;
        }
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}
