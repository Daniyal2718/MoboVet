<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - MoboVet Professional Veterinary Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/auth-style.css">
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Welcome Section -->
        <div class="auth-welcome-side signup-welcome">
            <div class="welcome-content">
                <div class="welcome-illustration">
                    <div class="floating-element element-1">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="floating-element element-2">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="floating-element element-3">
                        <i class="fas fa-paw"></i>
                    </div>
                    <div class="floating-element element-4">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                </div>

                <div class="welcome-text">
                    <h1>Join Our Pet Care Community</h1>
                    <p>Create your account and give your pet the best veterinary care. Access exclusive features, manage appointments, and connect with our professional team.</p>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Free Account Setup</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Pet Health Records</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Online Appointment Booking</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Signup Form -->
        <div class="auth-form-side">
            <div class="auth-form-wrapper">
                <div class="logo-section">
                    <div class="logo">
                        <i class="fas fa-paw"></i>
                        <span>Mobo<span class="logo-accent">Vet</span></span>
                    </div>
                    <p class="logo-tagline">Professional Veterinary Care</p>
                </div>

                <div class="form-container">
                    <div class="form-header">
                        <h2>Create Account</h2>
                        <p>Join MoboVet family today</p>
                    </div>

                    <form id="signupForm" class="auth-form">
                        <div class="form-row">
                            <div class="form-group half-width">
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" id="first_name" name="first_name" placeholder="First Name" required>
                                </div>
                            </div>
                            <div class="form-group half-width">
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" id="last_name" name="last_name" placeholder="Last Name" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="signup_email" name="email" placeholder="Email Address" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="signup_password" name="password" placeholder="Password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('signup_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar">
                                    <div class="strength-fill"></div>
                                </div>
                                <span class="strength-text">Password strength</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-container">
                                <input type="checkbox" name="terms_agreement" required>
                                <span class="checkmark"></span>
                                I agree to the <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a>
                            </label>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-container">
                                <input type="checkbox" name="newsletter_signup">
                                <span class="checkmark"></span>
                                Subscribe to newsletter for pet care tips and updates
                            </label>
                        </div>

                        <button type="submit" class="auth-btn primary">
                            <span class="btn-text">Create Account</span>
                            <div class="btn-loader">
                                <div class="spinner"></div>
                            </div>
                        </button>

                        <div class="divider">
                            <span>or</span>
                        </div>

                        <button type="button" class="auth-btn google">
                            <i class="fab fa-google"></i>
                            Sign up with Google
                        </button>

                        <div class="auth-switch">
                            <p>Already have an account? <a href="login.php">Sign In</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Modal -->
    <div id="alertModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-icon"></span>
                <h3 class="modal-title"></h3>
            </div>
            <div class="modal-body">
                <p class="modal-message"></p>
            </div>
            <div class="modal-footer">
                <button class="modal-btn" onclick="closeModal()">OK</button>
            </div>
        </div>
    </div>

    <script src="js/auth-script.js"></script>
</body>
</html>