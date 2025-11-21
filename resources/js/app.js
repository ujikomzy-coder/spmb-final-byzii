import './bootstrap';

// Modern JavaScript for SPMB Application
class SPMBApp {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initAnimations();
        this.setupScrollEffects();
        this.initInteractiveElements();
        this.setupFormValidation();
        this.initProgressBars();
        this.setupTooltips();
    }

    setupEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            this.handleFileUploads();
            this.handleFormSubmissions();
            this.handleUserMenu();
            this.handleAlerts();
            this.setupSmoothScrolling();
        });

        // Resize handler
        window.addEventListener('resize', this.debounce(() => {
            this.handleResize();
        }, 250));

        // Scroll handler
        window.addEventListener('scroll', this.throttle(() => {
            this.handleScroll();
        }, 16));
    }

    initAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    
                    // Add animation classes based on data attributes
                    if (element.dataset.animation) {
                        element.classList.add(element.dataset.animation);
                    } else {
                        element.classList.add('animate-fade-in-up');
                    }
                    
                    observer.unobserve(element);
                }
            });
        }, observerOptions);

        // Observe all elements with animation data attribute
        document.querySelectorAll('[data-animate]').forEach(el => {
            observer.observe(el);
        });

        // Auto-observe cards and sections
        document.querySelectorAll('.card, .section, .feature-item').forEach(el => {
            observer.observe(el);
        });
    }

    setupScrollEffects() {
        // Parallax effect for hero sections
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(element => {
                const rate = scrolled * -0.5;
                element.style.transform = `translateY(${rate}px)`;
            });
        });

        // Navbar background on scroll
        const navbar = document.querySelector('nav');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-white/95', 'backdrop-blur-sm', 'shadow-lg');
                } else {
                    navbar.classList.remove('bg-white/95', 'backdrop-blur-sm', 'shadow-lg');
                }
            });
        }
    }

    initInteractiveElements() {
        // Interactive cards
        document.querySelectorAll('.interactive-card').forEach(card => {
            card.addEventListener('mouseenter', (e) => {
                this.addRippleEffect(e);
            });
        });

        // Interactive buttons
        document.querySelectorAll('.interactive-button').forEach(button => {
            button.addEventListener('click', (e) => {
                this.addRippleEffect(e);
            });
        });

        // Hover effects for images
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('mouseenter', () => {
                img.style.transform = 'scale(1.05)';
                img.style.transition = 'transform 0.3s ease';
            });

            img.addEventListener('mouseleave', () => {
                img.style.transform = 'scale(1)';
            });
        });
    }

    addRippleEffect(e) {
        const button = e.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');

        button.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    setupFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                // Real-time validation
                input.addEventListener('blur', () => {
                    this.validateField(input);
                });

                input.addEventListener('input', () => {
                    this.clearFieldError(input);
                });
            });

            // Form submission
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                    return false;
                }
                
                this.showFormLoading(form);
            });
        });
    }

    validateField(field) {
        const value = field.value.trim();
        const type = field.type;
        const required = field.hasAttribute('required');
        
        let isValid = true;
        let message = '';

        // Required validation
        if (required && !value) {
            isValid = false;
            message = 'Field ini wajib diisi';
        }

        // Email validation
        if (type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Format email tidak valid';
            }
        }

        // Phone validation
        if (field.name && field.name.includes('hp') && value) {
            const phoneRegex = /^[0-9+\-\s()]+$/;
            if (!phoneRegex.test(value)) {
                isValid = false;
                message = 'Format nomor HP tidak valid';
            }
        }

        // NIK validation
        if (field.name && field.name.includes('nik') && value) {
            if (value.length !== 16 || !/^\d+$/.test(value)) {
                isValid = false;
                message = 'NIK harus 16 digit angka';
            }
        }

        if (!isValid) {
            this.showFieldError(field, message);
        } else {
            this.clearFieldError(field);
        }

        return isValid;
    }

    validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        field.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'text-red-500 text-sm mt-1 field-error';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(field) {
        field.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    showFormLoading(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner mr-2"></span>Memproses...';
            
            // Store original text for restoration
            submitBtn.dataset.originalText = originalText;
        }
    }

    hideFormLoading(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn && submitBtn.dataset.originalText) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.originalText;
        }
    }

    handleFileUploads() {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    this.showFilePreview(input, file);
                    this.validateFile(file);
                }
            });

            // Drag and drop
            const wrapper = input.closest('.file-upload-wrapper') || input.parentNode;
            
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                wrapper.addEventListener(eventName, this.preventDefaults, false);
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                wrapper.addEventListener(eventName, () => {
                    wrapper.classList.add('drag-over');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                wrapper.addEventListener(eventName, () => {
                    wrapper.classList.remove('drag-over');
                }, false);
            });

            wrapper.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    this.showFilePreview(input, files[0]);
                }
            }, false);
        });
    }

    preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    showFilePreview(input, file) {
        const previewContainer = input.parentNode.querySelector('.file-preview') || 
                               this.createFilePreviewContainer(input);
        
        previewContainer.innerHTML = '';
        
        const fileInfo = document.createElement('div');
        fileInfo.className = 'flex items-center space-x-2 p-2 bg-gray-50 rounded';
        
        const fileIcon = this.getFileIcon(file.type);
        const fileName = document.createElement('span');
        fileName.textContent = file.name;
        fileName.className = 'text-sm text-gray-700 truncate';
        
        const fileSize = document.createElement('span');
        fileSize.textContent = this.formatFileSize(file.size);
        fileSize.className = 'text-xs text-gray-500';
        
        fileInfo.appendChild(fileIcon);
        fileInfo.appendChild(fileName);
        fileInfo.appendChild(fileSize);
        
        previewContainer.appendChild(fileInfo);
    }

    createFilePreviewContainer(input) {
        const container = document.createElement('div');
        container.className = 'file-preview mt-2';
        input.parentNode.appendChild(container);
        return container;
    }

    getFileIcon(mimeType) {
        const icon = document.createElement('div');
        icon.className = 'w-8 h-8 flex items-center justify-center rounded bg-blue-100 text-blue-600';
        
        if (mimeType.startsWith('image/')) {
            icon.innerHTML = '🖼️';
        } else if (mimeType === 'application/pdf') {
            icon.innerHTML = '📄';
        } else {
            icon.innerHTML = '📎';
        }
        
        return icon;
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    validateFile(file) {
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        
        if (file.size > maxSize) {
            this.showToast('Ukuran file terlalu besar. Maksimal 10MB.', 'error');
            return false;
        }
        
        if (!allowedTypes.includes(file.type)) {
            this.showToast('Tipe file tidak didukung. Gunakan JPG, PNG, atau PDF.', 'error');
            return false;
        }
        
        return true;
    }

    initProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');
        
        progressBars.forEach(bar => {
            const targetWidth = bar.dataset.width || bar.style.width;
            bar.style.width = '0%';
            
            setTimeout(() => {
                bar.style.width = targetWidth;
            }, 100);
        });
    }

    setupTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            element.classList.add('tooltip');
        });
    }

    handleFormSubmissions() {
        // Handle AJAX form submissions
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.dataset.ajax === 'true') {
                e.preventDefault();
                this.submitFormAjax(form);
            }
        });
    }

    async submitFormAjax(form) {
        this.showFormLoading(form);
        
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast(result.message || 'Berhasil!', 'success');
                if (result.redirect) {
                    window.location.href = result.redirect;
                }
            } else {
                this.showToast(result.message || 'Terjadi kesalahan!', 'error');
            }
        } catch (error) {
            this.showToast('Terjadi kesalahan jaringan!', 'error');
        } finally {
            this.hideFormLoading(form);
        }
    }

    handleUserMenu() {
        const userMenu = document.getElementById('user-menu');
        const userMenuDropdown = document.getElementById('user-menu-dropdown');
        
        if (userMenu && userMenuDropdown) {
            userMenu.addEventListener('click', (e) => {
                e.preventDefault();
                userMenuDropdown.classList.toggle('hidden');
            });
            
            document.addEventListener('click', (e) => {
                if (!userMenu.contains(e.target) && !userMenuDropdown.contains(e.target)) {
                    userMenuDropdown.classList.add('hidden');
                }
            });
        }
    }

    handleAlerts() {
        const alerts = document.querySelectorAll('.alert');
        
        alerts.forEach(alert => {
            // Auto-hide after 5 seconds
            setTimeout(() => {
                this.hideAlert(alert);
            }, 5000);
            
            // Add close button
            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '×';
            closeBtn.className = 'ml-auto text-lg font-bold opacity-70 hover:opacity-100';
            closeBtn.addEventListener('click', () => {
                this.hideAlert(alert);
            });
            
            alert.appendChild(closeBtn);
        });
    }

    hideAlert(alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }

    setupSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    handleScroll() {
        // Add scroll-based animations here
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        
        // Update any scroll-dependent elements
        document.querySelectorAll('[data-scroll-speed]').forEach(element => {
            const speed = element.dataset.scrollSpeed;
            element.style.transform = `translateY(${scrolled * speed}px)`;
        });
    }

    handleResize() {
        // Handle responsive adjustments
        console.log('Window resized');
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} fixed top-4 right-4 z-50 max-w-md animate-slide-down`;
        toast.innerHTML = message;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 5000);
    }

    // Utility functions
    debounce(func, wait) {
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

    throttle(func, limit) {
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

    formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    }
}

// Initialize the application
const app = new SPMBApp();

// Export for global access
window.SPMB = {
    app: app,
    showToast: (message, type) => app.showToast(message, type),
    showLoading: (element) => app.showFormLoading(element.closest('form')),
    hideLoading: (element) => app.hideFormLoading(element.closest('form')),
    formatCurrency: (amount) => app.formatCurrency(amount)
};

// Add ripple effect CSS
const rippleCSS = `
.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-animation 0.6s linear;
    pointer-events: none;
}

@keyframes ripple-animation {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

.drag-over {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
}
`;

// Inject CSS
const style = document.createElement('style');
style.textContent = rippleCSS;
document.head.appendChild(style);