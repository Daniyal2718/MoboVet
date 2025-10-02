/**
 * MoboVet Authentication JavaScript
 * Handles login, signup, and form validation
 */

class AuthSystem {
    constructor() {
        this.apiBaseUrl = window.location.origin + '/MoboVet/api';
        this.init();
    }

    init() {
        this.initEventListeners();
        this.initFormValidation();
        this.checkAuthStatus();
    }

    initEventListeners() {
        // Login form
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', this.handleLogin.bind(this));
        }

        // Signup form
        const signupForm = document.getElementById('signupForm');
        if (signupForm) {
            signupForm.addEventListener('submit', this.handleSignup.bind(this));
            
            // Password strength checker
            const passwordInput = document.getElementById('signup_password');
            if (passwordInput) {
                passwordInput.addEventListener('input', this.checkPasswordStrength.bind(this));
            }

            // Confirm password validation
            const confirmPasswordInput = document.getElementById('confirm_password');
            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', this.validatePasswordMatch.bind(this));
            }
        }

        // Google authentication buttons
        const googleBtns = document.querySelectorAll('.auth-btn.google');
        googleBtns.forEach(btn => {
            btn.addEventListener('click', this.handleGoogleAuth.bind(this));
        });
    }

    initFormValidation() {
        // Real-time validation for all inputs
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('blur', this.validateField.bind(this));
            input.addEventListener('input', this.clearFieldError.bind(this));
        });
    }

    async handleLogin(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const loginData = {
            email: formData.get('email'),
            password: formData.get('password'),
            remember_me: formData.get('remember_me') ? true : false
        };

        // Validate form
        if (!this.validateLoginForm(loginData)) {
            return;
        }

        // Show loading state
        this.setButtonLoading(form.querySelector('.auth-btn.primary'), true);

        try {
            console.log('Attempting login to:', `${this.apiBaseUrl}/auth/login.php`);
            
            const response = await fetch(`${this.apiBaseUrl}/auth/login.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(loginData)
            });

            console.log('Response status:', response.status);
            console.log('Response ok:', response.ok);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            console.log('Login result:', result);

            if (result.success) {
                this.showModal('success', 'Login Successful', 'Welcome back! Redirecting to dashboard...');
                
                // Store user data
                localStorage.setItem('user_token', result.token);
                localStorage.setItem('user_data', JSON.stringify(result.user));
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '../index.php';
                }, 2000);
            } else {
                this.showModal('error', 'Login Failed', result.message || 'Invalid credentials. Please try again.');
            }
        } catch (error) {
            console.error('Login error:', error);
            let errorMessage = 'Unable to connect to server. Please try again.';
            
            if (error.message.includes('HTTP error')) {
                errorMessage = `Server error: ${error.message}`;
            } else if (error.message.includes('Failed to fetch')) {
                errorMessage = 'Network error. Please check your connection and try again.';
            }
            
            this.showModal('error', 'Connection Error', errorMessage);
        } finally {
            this.setButtonLoading(form.querySelector('.auth-btn.primary'), false);
        }
    }

    async handleSignup(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const signupData = {
            first_name: formData.get('first_name'),
            last_name: formData.get('last_name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            password: formData.get('password'),
            confirm_password: formData.get('confirm_password'),
            terms_agreement: formData.get('terms_agreement') ? true : false,
            newsletter_signup: formData.get('newsletter_signup') ? true : false
        };

        // Validate form
        if (!this.validateSignupForm(signupData)) {
            return;
        }

        // Show loading state
        this.setButtonLoading(form.querySelector('.auth-btn.primary'), true);

        try {
            console.log('Attempting registration to:', `${this.apiBaseUrl}/auth/register.php`);
            
            const response = await fetch(`${this.apiBaseUrl}/auth/register.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(signupData)
            });

            console.log('Response status:', response.status);
            console.log('Response ok:', response.ok);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            console.log('Registration result:', result);

            if (result.success) {
                this.showModal('success', 'Account Created', 'Your account has been created successfully! Please check your email for verification.');
                
                // Redirect to login after 3 seconds
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 3000);
            } else {
                this.showModal('error', 'Registration Failed', result.message || 'Unable to create account. Please try again.');
            }
        } catch (error) {
            console.error('Signup error:', error);
            let errorMessage = 'Unable to connect to server. Please try again.';
            
            if (error.message.includes('HTTP error')) {
                errorMessage = `Server error: ${error.message}`;
            } else if (error.message.includes('Failed to fetch')) {
                errorMessage = 'Network error. Please check your connection and try again.';
            }
            
            this.showModal('error', 'Connection Error', errorMessage);
        } finally {
            this.setButtonLoading(form.querySelector('.auth-btn.primary'), false);
        }
    }

    validateLoginForm(data) {
        let isValid = true;

        // Email validation
        if (!data.email || !this.isValidEmail(data.email)) {
            this.setFieldError('email', 'Please enter a valid email address');
            isValid = false;
        }

        // Password validation
        if (!data.password || data.password.length < 6) {
            this.setFieldError('password', 'Password must be at least 6 characters');
            isValid = false;
        }

        return isValid;
    }

    validateSignupForm(data) {
        let isValid = true;

        // Name validation
        if (!data.first_name || data.first_name.trim().length < 2) {
            this.setFieldError('first_name', 'First name must be at least 2 characters');
            isValid = false;
        }

        if (!data.last_name || data.last_name.trim().length < 2) {
            this.setFieldError('last_name', 'Last name must be at least 2 characters');
            isValid = false;
        }

        // Email validation
        if (!data.email || !this.isValidEmail(data.email)) {
            this.setFieldError('signup_email', 'Please enter a valid email address');
            isValid = false;
        }

        // Phone validation
        if (!data.phone || !this.isValidPhone(data.phone)) {
            this.setFieldError('phone', 'Please enter a valid phone number');
            isValid = false;
        }

        // Password validation
        if (!data.password || data.password.length < 8) {
            this.setFieldError('signup_password', 'Password must be at least 8 characters');
            isValid = false;
        }

        // Confirm password validation
        if (data.password !== data.confirm_password) {
            this.setFieldError('confirm_password', 'Passwords do not match');
            isValid = false;
        }

        // Terms agreement
        if (!data.terms_agreement) {
            this.showModal('error', 'Terms Required', 'Please accept the Terms of Service and Privacy Policy to continue.');
            isValid = false;
        }

        return isValid;
    }

    validateField(e) {
        const field = e.target;
        const value = field.value.trim();
        
        switch(field.type) {
            case 'email':
                if (value && !this.isValidEmail(value)) {
                    this.setFieldError(field.id, 'Please enter a valid email address');
                } else {
                    this.setFieldSuccess(field.id);
                }
                break;
            
            case 'tel':
                if (value && !this.isValidPhone(value)) {
                    this.setFieldError(field.id, 'Please enter a valid phone number');
                } else {
                    this.setFieldSuccess(field.id);
                }
                break;
            
            case 'password':
                if (field.id === 'confirm_password') {
                    this.validatePasswordMatch();
                } else if (value.length > 0 && value.length < 8) {
                    this.setFieldError(field.id, 'Password must be at least 8 characters');
                } else {
                    this.setFieldSuccess(field.id);
                }
                break;
            
            default:
                if (field.required && !value) {
                    this.setFieldError(field.id, 'This field is required');
                } else {
                    this.setFieldSuccess(field.id);
                }
        }
    }

    clearFieldError(e) {
        const fieldId = e.target.id;
        const formGroup = document.getElementById(fieldId)?.closest('.form-group');
        if (formGroup) {
            formGroup.classList.remove('error');
            const errorMsg = formGroup.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.remove();
            }
        }
    }

    setFieldError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const formGroup = field?.closest('.form-group');
        
        if (formGroup) {
            formGroup.classList.add('error');
            formGroup.classList.remove('success');
            
            // Remove existing error message
            const existingError = formGroup.querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            
            // Add new error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.style.cssText = 'color: var(--error-color); font-size: 0.8rem; margin-top: 0.25rem;';
            errorDiv.textContent = message;
            formGroup.appendChild(errorDiv);
            
            // Focus the field
            field?.focus();
        }
    }

    setFieldSuccess(fieldId) {
        const field = document.getElementById(fieldId);
        const formGroup = field?.closest('.form-group');
        
        if (formGroup) {
            formGroup.classList.remove('error');
            formGroup.classList.add('success');
            
            // Remove error message
            const errorMsg = formGroup.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.remove();
            }
        }
    }

    checkPasswordStrength(e) {
        const password = e.target.value;
        const strengthBar = document.querySelector('.strength-fill');
        const strengthText = document.querySelector('.strength-text');
        
        if (!strengthBar || !strengthText) return;

        let strength = 0;
        let strengthLabel = 'Weak';
        let strengthColor = '#dc3545';

        if (password.length >= 8) strength += 25;
        if (/[a-z]/.test(password)) strength += 25;
        if (/[A-Z]/.test(password)) strength += 25;
        if (/[0-9]/.test(password)) strength += 12.5;
        if (/[^A-Za-z0-9]/.test(password)) strength += 12.5;

        if (strength >= 75) {
            strengthLabel = 'Strong';
            strengthColor = '#28a745';
        } else if (strength >= 50) {
            strengthLabel = 'Good';
            strengthColor = '#ffc107';
        } else if (strength >= 25) {
            strengthLabel = 'Fair';
            strengthColor = '#fd7e14';
        }

        strengthBar.style.width = `${strength}%`;
        strengthBar.style.backgroundColor = strengthColor;
        strengthText.textContent = `Password strength: ${strengthLabel}`;
        strengthText.style.color = strengthColor;
    }

    validatePasswordMatch() {
        const password = document.getElementById('signup_password')?.value;
        const confirmPassword = document.getElementById('confirm_password')?.value;
        
        if (confirmPassword && password !== confirmPassword) {
            this.setFieldError('confirm_password', 'Passwords do not match');
        } else if (confirmPassword) {
            this.setFieldSuccess('confirm_password');
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isValidPhone(phone) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
    }

    setButtonLoading(button, loading) {
        if (!button) return;
        
        if (loading) {
            button.classList.add('loading');
            button.disabled = true;
        } else {
            button.classList.remove('loading');
            button.disabled = false;
        }
    }

    showModal(type, title, message) {
        const modal = document.getElementById('alertModal');
        const modalIcon = modal.querySelector('.modal-icon');
        const modalTitle = modal.querySelector('.modal-title');
        const modalMessage = modal.querySelector('.modal-message');
        
        modalIcon.className = `modal-icon ${type}`;
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        
        modal.style.display = 'block';
        
        // Auto close success modals
        if (type === 'success') {
            setTimeout(() => {
                this.closeModal();
            }, 3000);
        }
    }

    closeModal() {
        const modal = document.getElementById('alertModal');
        modal.style.display = 'none';
    }

    handleGoogleAuth() {
        // Implement Google OAuth
        this.showModal('info', 'Coming Soon', 'Google authentication will be available soon!');
    }

    checkAuthStatus() {
        const token = localStorage.getItem('user_token');
        if (token) {
            // Verify token with server
            this.verifyToken(token);
        }
    }

    async verifyToken(token) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/auth/verify.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            const result = await response.json();
            
            if (result.success) {
                // Token is valid, redirect to dashboard
                window.location.href = '../index.php';
            } else {
                // Token is invalid, clear storage
                localStorage.removeItem('user_token');
                localStorage.removeItem('user_data');
            }
        } catch (error) {
            console.error('Token verification error:', error);
            // Clear invalid tokens
            localStorage.removeItem('user_token');
            localStorage.removeItem('user_data');
        }
    }
}

// Password toggle functionality
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const toggleBtn = field.nextElementSibling;
    const icon = toggleBtn.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Close modal function
function closeModal() {
    const modal = document.getElementById('alertModal');
    modal.style.display = 'none';
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.authSystem = new AuthSystem();
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('alertModal');
        if (event.target === modal) {
            closeModal();
        }
    };
    
    console.log('MoboVet Authentication System initialized');
});