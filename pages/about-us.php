<?php
// Include authentication middleware
require_once '../auth/middleware.php';

// Get user info if authenticated
$user = AuthMiddleware::getUserInfo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .team-member {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-warm-cream) 100%);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .member-photo {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            color: white;
            border-radius: var(--border-radius-md);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .timeline {
            position: relative;
            padding: 2rem 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--color-biscuit-tan);
            transform: translateX(-50%);
        }
        
        .timeline-item {
            position: relative;
            margin: 2rem 0;
            padding: 0 2rem;
        }
        
        .timeline-item:nth-child(even) {
            text-align: right;
        }
        
        .timeline-content {
            background: var(--color-white);
            padding: 1.5rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
            position: relative;
            max-width: 400px;
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
            margin-right: 0;
        }
        
        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 0;
            margin-right: auto;
        }
        
        .timeline-year {
            background: var(--color-biscuit-tan);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-lg);
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .timeline::before {
                left: 30px;
            }
            
            .timeline-item {
                text-align: left !important;
                padding-left: 60px;
            }
            
            .timeline-content {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
        }
    </style>
</head>
<body>
    <!-- Page Loader -->
    <?php include_once '../components/loader.php'; ?>
    
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="../index.php">Mobo<span>Vet</span></a>
                </div>
                
                <nav class="main-nav">
                    <ul class="nav-links">
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="about-us.php" class="active">About</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="appointment.php">Appointments</a></li>
                        <li><a href="essentials.php">Pet Essentials</a></li>
                        <li><a href="homecare.php">Home Care</a></li>
                        <li><a href="emergency.php">Emergency</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="client-portal.php" class="btn btn-primary">Client Portal</a></li>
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
    <section class="hero" style="padding: 120px 0 80px;">
        <div class="container">
            <div class="hero-content fade-in">
                <h1>About MoboVet</h1>
                <p class="subtitle">Dedicated to providing exceptional veterinary care with compassion, expertise, and state-of-the-art technology for over two decades.</p>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Story</h2>
                <p class="section-subtitle">Founded in 2003, MoboVet has grown from a small neighborhood clinic to a comprehensive veterinary care center serving thousands of pets and their families.</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem; align-items: center;">
                <div>
                    <h3>Our Mission</h3>
                    <p>To provide exceptional, compassionate veterinary care that enhances the bond between pets and their families. We believe every pet deserves the highest quality of medical care, delivered with kindness and understanding.</p>
                    
                    <h3>Our Vision</h3>
                    <p>To be the leading veterinary practice in our community, known for innovative treatments, exceptional service, and genuine care for both pets and their human companions.</p>
                    
                    <h3>Our Values</h3>
                    <ul style="color: var(--color-text-gray); line-height: 1.8;">
                        <li><strong>Compassion:</strong> Every pet is treated with love and respect</li>
                        <li><strong>Excellence:</strong> We maintain the highest standards of care</li>
                        <li><strong>Integrity:</strong> Honest, transparent communication always</li>
                        <li><strong>Innovation:</strong> Embracing new technologies and treatments</li>
                        <li><strong>Community:</strong> Supporting our local pet-loving community</li>
                    </ul>
                </div>
                
                <div class="text-center">
                    <div style="width: 300px; height: 300px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: white;">
                        🏥
                    </div>
                    <h3 style="margin-top: 2rem;">Since 2003</h3>
                    <p>Over 20 years of dedicated service to our community</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Impact</h2>
                <p class="section-subtitle">Numbers that reflect our commitment to excellent veterinary care</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">15,000+</div>
                    <div>Happy Pets Treated</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">8,500+</div>
                    <div>Satisfied Families</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div>Emergency Care</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">20+</div>
                    <div>Years of Excellence</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Meet Our Team</h2>
                <p class="section-subtitle">Our experienced veterinarians and support staff are dedicated to providing the best possible care for your beloved pets.</p>
            </div>
            
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">👩‍⚕️</div>
                    <h3>Dr. Sarah Johnson</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Lead Veterinarian & Founder</p>
                    <p>Dr. Johnson founded MoboVet with a vision of providing compassionate care. She specializes in internal medicine and has over 20 years of experience treating small animals.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, University of Pennsylvania</span>
                        <span class="badge badge-success">ACVIM Certified</span>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">👨‍⚕️</div>
                    <h3>Dr. Michael Chen</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Chief Surgeon</p>
                    <p>Dr. Chen is our lead surgeon with expertise in both routine and complex surgical procedures. He has performed over 5,000 successful surgeries in his 15-year career.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, Cornell University</span>
                        <span class="badge badge-success">Surgery Specialist</span>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">👩‍⚕️</div>
                    <h3>Dr. Emily Davis</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Exotic Animal Specialist</p>
                    <p>Dr. Davis specializes in the care of exotic pets including rabbits, birds, reptiles, and small mammals. She brings unique expertise to our diverse patient population.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, UC Davis</span>
                        <span class="badge badge-success">Exotic Pet Certified</span>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">👨‍⚕️</div>
                    <h3>Dr. James Rodriguez</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Emergency Medicine</p>
                    <p>Dr. Rodriguez leads our emergency care team, providing 24/7 critical care services. His quick thinking and expertise have saved countless lives.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, Texas A&M</span>
                        <span class="badge badge-danger">Emergency Specialist</span>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">👩‍⚕️</div>
                    <h3>Dr. Lisa Thompson</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Dental Specialist</p>
                    <p>Dr. Thompson focuses on veterinary dentistry and oral surgery. She helps maintain the oral health of our patients with advanced dental procedures.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, Ohio State</span>
                        <span class="badge badge-success">Dental Specialist</span>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">👨‍⚕️</div>
                    <h3>Dr. Robert Wilson</h3>
                    <p style="color: var(--color-biscuit-tan); font-weight: 600;">Dermatology Specialist</p>
                    <p>Dr. Wilson specializes in veterinary dermatology, helping pets with skin conditions, allergies, and dermatological disorders achieve healthy, comfortable lives.</p>
                    <div style="margin-top: 1rem;">
                        <span class="badge badge-info">DVM, Auburn University</span>
                        <span class="badge badge-success">Dermatology Certified</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Journey Timeline -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Journey</h2>
                <p class="section-subtitle">Key milestones in our commitment to veterinary excellence</p>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2003</div>
                        <h3>MoboVet Founded</h3>
                        <p>Dr. Sarah Johnson opens the first MoboVet clinic with a small team and big dreams of providing exceptional pet care.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2007</div>
                        <h3>First Expansion</h3>
                        <p>Added surgical suite and expanded to include emergency services, becoming a full-service veterinary hospital.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2012</div>
                        <h3>Technology Upgrade</h3>
                        <p>Invested in state-of-the-art diagnostic equipment including digital X-ray and ultrasound machines.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2015</div>
                        <h3>Exotic Care Division</h3>
                        <p>Launched specialized exotic pet care services, becoming the region's premier exotic animal hospital.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2019</div>
                        <h3>Digital Platform Launch</h3>
                        <p>Introduced online booking system and digital health records for improved client convenience.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-year">2023</div>
                        <h3>20 Years of Excellence</h3>
                        <p>Celebrated two decades of service with the opening of our new wellness and rehabilitation center.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Facilities</h2>
                <p class="section-subtitle">State-of-the-art equipment and comfortable spaces designed for optimal pet care</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🏥</div>
                        <h3>Modern Surgical Suites</h3>
                        <p>Three fully equipped surgical rooms with advanced monitoring and life support systems.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🔬</div>
                        <h3>In-House Laboratory</h3>
                        <p>Complete diagnostic laboratory for blood work, urinalysis, and pathology services.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📡</div>
                        <h3>Digital Imaging</h3>
                        <p>Digital X-ray, ultrasound, and endoscopy equipment for accurate diagnoses.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🏠</div>
                        <h3>Comfortable Boarding</h3>
                        <p>Climate-controlled boarding facilities with separate areas for dogs, cats, and exotic pets.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">💊</div>
                        <h3>Pharmacy</h3>
                        <p>Full-service pharmacy with prescription medications and specialty diets.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🛁</div>
                        <h3>Grooming Spa</h3>
                        <p>Professional grooming services in a calm, stress-free environment.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); color: white; text-align: center;">
        <div class="container">
            <h2 style="color: white;">Ready to Experience the MoboVet Difference?</h2>
            <p class="subtitle" style="color: white; opacity: 0.9;">Join thousands of satisfied pet families who trust us with their beloved companions.</p>
            
            <div class="mt-4">
                <a href="appointment.php" class="btn" style="background-color: white; color: var(--color-deep-brown); margin-right: 1rem;">Schedule Appointment</a>
                <a href="contact.php" class="btn btn-outline" style="border-color: white; color: white;">Contact Us</a>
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
                    <p><a href="../index.php">Home</a></p>
                    <p><a href="about-us.php">About Us</a></p>
                    <p><a href="services.php">Services</a></p>
                    <p><a href="contact.php">Contact</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>Services</h3>
                    <p><a href="emergency.php">Emergency Care</a></p>
                    <p><a href="appointment.php">Book Appointment</a></p>
                    <p><a href="essentials.php">Pet Essentials</a></p>
                    <p><a href="homecare.php">Home Care</a></p>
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

    <script src="../js/main.js"></script>
</body>
</html>