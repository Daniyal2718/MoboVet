<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MoboVet Professional Veterinary Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/auth-style.css">
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Login Form -->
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
                        <h2>Welcome Back</h2>
                        <p>Sign in to your account to continue</p>
                    </div>

                    <form id="loginForm" class="auth-form">
                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" placeholder="Email Address" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="password" name="password" placeholder="Password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-container">
                                <input type="checkbox" name="remember_me">
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                        </div>

                        <button type="submit" class="auth-btn primary">
                            <span class="btn-text">Sign In</span>
                            <div class="btn-loader">
                                <div class="spinner"></div>
                            </div>
                        </button>

                        <div class="divider">
                            <span>or</span>
                        </div>

                        <button type="button" class="auth-btn google">
                            <i class="fab fa-google"></i>
                            Sign in with Google
                        </button>

                        <div class="auth-switch">
                            <p>Don't have an account? <a href="signup.php">Create Account</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side - Welcome Section -->
        <div class="auth-welcome-side">
            <div class="welcome-content">
                <div class="welcome-illustration">
                    <div class="floating-element element-1">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="floating-element element-2">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="floating-element element-3">
                        <i class="fas fa-paw"></i>
                    </div>
                    <div class="floating-element element-4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>

                <div class="welcome-text">
                    <h1>Your Pet's Health is Our Priority</h1>
                    <p>Join thousands of pet owners who trust MoboVet for comprehensive veterinary care. Access your pet's medical records, book appointments, and connect with our expert veterinarians.</p>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>24/7 Emergency Support</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert Veterinary Team</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Complete Pet Care Services</span>
                        </div>
                    </div>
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