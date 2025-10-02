<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - MoboVet Professional Veterinary Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/auth-style.css">
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Forgot Password Form -->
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
                        <h2>Reset Password</h2>
                        <p>Enter your email address and we'll send you instructions to reset your password</p>
                    </div>

                    <form id="forgotPasswordForm" class="auth-form">
                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" placeholder="Email Address" required>
                            </div>
                        </div>

                        <button type="submit" class="auth-btn primary">
                            <span class="btn-text">Send Reset Instructions</span>
                            <div class="btn-loader">
                                <div class="spinner"></div>
                            </div>
                        </button>

                        <div class="auth-switch">
                            <p>Remember your password? <a href="login.php">Back to Login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side - Information Section -->
        <div class="auth-welcome-side">
            <div class="welcome-content">
                <div class="welcome-illustration">
                    <div class="floating-element element-1">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="floating-element element-2">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="floating-element element-3">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="floating-element element-4">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="welcome-text">
                    <h1>Secure Password Recovery</h1>
                    <p>Don't worry! It happens to everyone. We'll help you reset your password quickly and securely so you can get back to caring for your pets.</p>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Secure Email Verification</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Quick Password Reset</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Account Security Protected</span>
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
    <script>
        // Override the auth system for forgot password functionality
        document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const submitBtn = this.querySelector('.auth-btn.primary');
            
            // Show loading state
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            try {
                // Simulate API call (implement actual forgot password API)
                await new Promise(resolve => setTimeout(resolve, 2000));
                
                // Show success modal
                showModal('success', 'Reset Email Sent', 'We\'ve sent password reset instructions to your email address. Please check your inbox and follow the instructions.');
                
                // Redirect to login after 3 seconds
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 3000);
                
            } catch (error) {
                showModal('error', 'Reset Failed', 'Unable to send reset email. Please try again or contact support.');
            } finally {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }
        });
        
        function showModal(type, title, message) {
            const modal = document.getElementById('alertModal');
            const modalIcon = modal.querySelector('.modal-icon');
            const modalTitle = modal.querySelector('.modal-title');
            const modalMessage = modal.querySelector('.modal-message');
            
            modalIcon.className = `modal-icon ${type}`;
            modalTitle.textContent = title;
            modalMessage.textContent = message;
            
            modal.style.display = 'block';
        }
    </script>
</body>
</html>