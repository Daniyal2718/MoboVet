<?php
// Include authentication middleware
require_once 'auth/middleware.php';

// Get user info if authenticated
$user = AuthMiddleware::getUserInfo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoboVet - Professional Veterinary Care</title>
    <meta name="description" content="MoboVet provides comprehensive veterinary care with modern technology, professional services, and compassionate treatment for your beloved pets.">
    
    <!-- External Stylesheets -->
    <link rel="stylesheet" href="styling/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

    <style>
        /* User dropdown styles */
        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-md);
            transition: var(--transition-medium);
            background: rgba(255, 255, 255, 0.1);
        }
        
        .user-info:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--color-biscuit-tan);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 0.5rem;
        }
        
        .user-name {
            color: var(--color-white);
            font-weight: 500;
            margin-right: 0.5rem;
        }
        
        .dropdown-arrow {
            color: var(--color-white);
            font-size: 0.8rem;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-medium);
            min-width: 200px;
            padding: 0.5rem 0;
            z-index: 1000;
            display: none;
        }
        
        .dropdown-menu.show {
            display: block;
        }
        
        .dropdown-item {
            display: block;
            padding: 0.75rem 1rem;
            color: var(--color-text-dark);
            text-decoration: none;
            transition: var(--transition-fast);
        }
        
        .dropdown-item:hover {
            background: var(--color-light-gray);
        }
        
        .dropdown-item i {
            margin-right: 0.5rem;
            width: 16px;
        }
        
        .dropdown-divider {
            height: 1px;
            background: var(--color-medium-gray);
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <!-- Page Loader -->
    <?php include_once 'components/loader.php'; ?>
    
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    Mobo<span>Vet</span>
                </div>
                
                <nav class="main-nav">
                    <ul class="nav-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="pages/about-us.php">About</a></li>
                        <li><a href="pages/services.php">Services</a></li>
                        <li><a href="pages/appointment.php">Appointments</a></li>
                        <li><a href="pages/essentials.php">Pet Essentials</a></li>
                        <li><a href="pages/homecare.php">Home Care</a></li>
                        <li><a href="pages/emergency.php">Emergency</a></li>
                        <li><a href="pages/contact.php">Contact</a></li>
                        
                        <?php if ($user): ?>
                            <!-- User Dropdown -->
                            <li class="user-dropdown">
                                <div class="user-info" onclick="toggleUserDropdown()">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                                    </div>
                                    <span class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></span>
                                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                                </div>
                                <div class="dropdown-menu" id="userDropdownMenu">
                                    <a href="pages/profile.php" class="dropdown-item">
                                        <i class="fas fa-user"></i>
                                        My Profile
                                    </a>
                                    <a href="pages/my-pets.php" class="dropdown-item">
                                        <i class="fas fa-paw"></i>
                                        My Pets
                                    </a>
                                    <a href="pages/my-appointments.php" class="dropdown-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        My Appointments
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="admin/admin.php" class="dropdown-item">
                                        <i class="fas fa-cog"></i>
                                        Admin Panel
                                    </a>
                                    <a href="#" onclick="logout()" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i>
                                        Logout
                                    </a>
                                </div>
                            </li>
                        <?php else: ?>
                            <li><a href="auth/login.php" class="btn btn-primary">Login</a></li>
                        <?php endif; ?>
                    </ul>
                    
                    <div class="mobile-menu-toggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content fade-in">
                <h1>Compassionate Care for Your Beloved Pets</h1>
                <p class="subtitle">Experience professional veterinary services with a personal touch. We combine modern technology with traditional care to ensure your pets receive the best possible treatment.</p>
                
                <div class="hero-buttons">
                    <a href="pages/appointment.php" class="btn btn-primary">Book Appointment</a>
                    <a href="pages/services.php" class="btn btn-outline">Our Services</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section -->
    <section id="services" class="features section">
        <div class="container">
            <div class="section-header slide-in-left">
                <h2 class="section-title">Our Professional Services</h2>
                <p class="section-subtitle">Comprehensive veterinary care designed to keep your pets healthy and happy throughout their lives.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card fade-in">
                    <div class="feature-icon">🏥</div>
                    <h3>Emergency Care</h3>
                    <p>24/7 emergency services with experienced veterinarians ready to handle urgent situations and critical care needs.</p>
                </div>
                
                <div class="feature-card fade-in">
                    <div class="feature-icon">💉</div>
                    <h3>Preventive Medicine</h3>
                    <p>Regular check-ups, vaccinations, and preventive treatments to keep your pets healthy and prevent diseases.</p>
                </div>
                
                <div class="feature-card fade-in">
                    <div class="feature-icon">🔬</div>
                    <h3>Diagnostic Services</h3>
                    <p>Advanced diagnostic equipment including X-rays, ultrasounds, and laboratory services for accurate diagnoses.</p>
                </div>
                
                <div class="feature-card fade-in">
                    <div class="feature-icon">✂️</div>
                    <h3>Surgery & Procedures</h3>
                    <p>State-of-the-art surgical facilities with experienced surgeons for both routine and complex procedures.</p>
                </div>
                
                <div class="feature-card fade-in">
                    <div class="feature-icon">🦷</div>
                    <h3>Dental Care</h3>
                    <p>Complete dental services including cleanings, extractions, and oral health maintenance for optimal pet health.</p>
                </div>
                
                <div class="feature-card fade-in">
                    <div class="feature-icon">💊</div>
                    <h3>Pharmacy Services</h3>
                    <p>On-site pharmacy with prescription medications, supplements, and specialized diets for your pet's needs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pet Dashboard Preview -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header slide-in-right">
                <h2 class="section-title">Digital Pet Health Records</h2>
                <p class="section-subtitle">Access your pet's complete health history, upcoming appointments, and medical records from anywhere, anytime.</p>
            </div>
            
            <div class="card" style="max-width: 800px; margin: 2rem auto;">
                <div class="card-header">
                    <h3 style="margin: 0; color: var(--color-deep-brown);">Pet Profile Dashboard</h3>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 100px 1fr auto; gap: 1.5rem; align-items: center;">
                        <div style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: white;">🐕</div>
                        
                        <div>
                            <h3 style="margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 1rem;">
                                Buddy
                                <span class="badge badge-success">Healthy</span>
                            </h3>
                            <p style="margin: 0.25rem 0; color: var(--color-text-gray);"><strong>Breed:</strong> Golden Retriever</p>
                            <p style="margin: 0.25rem 0; color: var(--color-text-gray);"><strong>Age:</strong> 3 years old</p>
                            <p style="margin: 0.25rem 0; color: var(--color-text-gray);"><strong>Next Appointment:</strong> October 15, 2025</p>
                        </div>
                        
                        <a href="#" class="view-records-link" data-pet-name="Buddy">
                            View Full Records →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">Why Choose MoboVet?</h2>
                <p class="section-subtitle">We're more than just a veterinary clinic - we're your partner in keeping your pets healthy and happy.</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-top: 3rem;">
                <div class="slide-in-left">
                    <h3>🏆 Experienced Team</h3>
                    <p>Our team of licensed veterinarians and certified technicians brings decades of combined experience in pet care and treatment.</p>
                </div>
                
                <div class="slide-in-right">
                    <h3>🔬 Modern Technology</h3>
                    <p>We use the latest diagnostic equipment and treatment methods to provide the most accurate diagnoses and effective treatments.</p>
                </div>
                
                <div class="slide-in-left">
                    <h3>❤️ Compassionate Care</h3>
                    <p>We understand the special bond between pets and their families, and we treat every animal with the love and respect they deserve.</p>
                </div>
                
                <div class="slide-in-right">
                    <h3>⏰ Convenient Hours</h3>
                    <p>Extended hours and emergency services ensure that quality veterinary care is available when you need it most.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">Get In Touch</h2>
                <p class="section-subtitle">Ready to give your pet the care they deserve? Contact us today to schedule an appointment.</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-top: 3rem;">
                <div class="card slide-in-left">
                    <div class="card-body text-center">
                        <h3>📍 Visit Us</h3>
                        <p>123 Pet Care Avenue<br>
                        Veterinary District<br>
                        Pet City, PC 12345</p>
                    </div>
                </div>
                
                <div class="card slide-in-right">
                    <div class="card-body text-center">
                        <h3>📞 Call Us</h3>
                        <p><strong>Main:</strong> (555) 123-PETS<br>
                        <strong>Emergency:</strong> (555) 911-HELP<br>
                        <strong>Hours:</strong> Mon-Fri 8AM-8PM</p>
                    </div>
                </div>
                
                <div class="card fade-in">
                    <div class="card-body text-center">
                        <h3>✉️ Email Us</h3>
                        <p><strong>General:</strong> info@mobovet.com<br>
                        <strong>Appointments:</strong> schedule@mobovet.com<br>
                        <strong>Emergency:</strong> emergency@mobovet.com</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <button class="btn btn-primary btn-appointment">Schedule Your Visit Today</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MoboVet</h3>
                    <p>Providing compassionate, professional veterinary care with modern technology and traditional healing.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="index.php">Home</a></p>
                    <p><a href="pages/about-us.php">About Us</a></p>
                    <p><a href="pages/services.php">Services</a></p>
                    <p><a href="pages/contact.php">Contact</a></p>
                    <p><a href="pages/client-portal.php">Client Portal</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>Services</h3>
                    <p><a href="pages/emergency.php">Emergency Care</a></p>
                    <p><a href="pages/appointment.php">Book Appointment</a></p>
                    <p><a href="pages/essentials.php">Pet Essentials</a></p>
                    <p><a href="pages/homecare.php">Home Care</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>123 Pet Care Avenue<br>Pet City, PC 12345</p>
                    <p>Phone: (555) 123-PETS</p>
                    <p>Email: info@mobovet.com</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 MoboVet. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
    
    <script>
        // User dropdown functionality
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdownMenu');
            dropdown.classList.toggle('show');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.user-dropdown');
            const dropdownMenu = document.getElementById('userDropdownMenu');
            
            if (!dropdown.contains(event.target)) {
                dropdownMenu.classList.remove('show');
            }
        });
        
        // Logout function
        async function logout() {
            if (confirm('Are you sure you want to logout?')) {
                try {
                    // Clear local storage
                    localStorage.removeItem('user_token');
                    localStorage.removeItem('user_data');
                    
                    // Call logout API
                    const response = await fetch('api/auth/logout.php', {
                        method: 'POST',
                        credentials: 'include'
                    });
                    
                    // Redirect to login page
                    window.location.href = 'auth/login.php';
                } catch (error) {
                    console.error('Logout error:', error);
                    // Force redirect even if API call fails
                    window.location.href = 'auth/login.php';
                }
            }
        }
        
        // Check authentication status on page load
        document.addEventListener('DOMContentLoaded', function() {
            // The authentication is now handled server-side by PHP middleware
            console.log('Page loaded successfully');
        });
    </script>

</body>
</html>