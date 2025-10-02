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
    <title>Services - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .service-category {
            margin-bottom: 4rem;
        }
        
        .service-category-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);
            border-radius: var(--border-radius-md);
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .service-card {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-warm-cream) 100%);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
            border-left: 4px solid var(--color-biscuit-tan);
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .price-tag {
            background: var(--color-success);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: var(--border-radius-lg);
            font-size: 0.875rem;
            font-weight: 600;
            float: right;
            margin-top: 1rem;
        }
        
        .service-features {
            list-style: none;
            padding: 0;
            margin: 1rem 0;
        }
        
        .service-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--color-medium-gray);
            color: var(--color-text-gray);
        }
        
        .service-features li:before {
            content: '✓';
            color: var(--color-success);
            font-weight: bold;
            margin-right: 0.5rem;
        }
        
        .service-features li:last-child {
            border-bottom: none;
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
                        <li><a href="about-us.php">About</a></li>
                        <li><a href="services.php" class="active">Services</a></li>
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
                <h1>Our Services</h1>
                <p class="subtitle">Comprehensive veterinary care tailored to meet the unique needs of your beloved pets, from routine check-ups to specialized treatments.</p>
            </div>
        </div>
    </section>

    <!-- Preventive Care Services -->
    <section class="section">
        <div class="container">
            <div class="service-category">
                <div class="service-category-header">
                    <h2>🩺 Preventive Care Services</h2>
                    <p>Keeping your pets healthy with regular check-ups and preventive treatments</p>
                </div>
                
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">🩺</div>
                        <h3>Wellness Examinations</h3>
                        <p>Comprehensive health check-ups to detect issues early and maintain optimal health.</p>
                        <ul class="service-features">
                            <li>Complete physical examination</li>
                            <li>Weight and body condition assessment</li>
                            <li>Dental health evaluation</li>
                            <li>Behavioral assessment</li>
                        </ul>
                        <div class="price-tag">Starting at $65</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Book Now</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">💉</div>
                        <h3>Vaccinations</h3>
                        <p>Essential immunizations to protect your pet from serious diseases.</p>
                        <ul class="service-features">
                            <li>Core vaccines (DHPP, Rabies)</li>
                            <li>Non-core vaccines based on lifestyle</li>
                            <li>Vaccination scheduling and reminders</li>
                            <li>Titer testing available</li>
                        </ul>
                        <div class="price-tag">Starting at $35</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Schedule</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🐛</div>
                        <h3>Parasite Prevention</h3>
                        <p>Comprehensive protection against fleas, ticks, heartworms, and internal parasites.</p>
                        <ul class="service-features">
                            <li>Heartworm prevention</li>
                            <li>Flea and tick control</li>
                            <li>Intestinal parasite screening</li>
                            <li>Customized prevention plans</li>
                        </ul>
                        <div class="price-tag">Starting at $25</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Learn More</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🦷</div>
                        <h3>Dental Care</h3>
                        <p>Complete oral health care including cleanings, extractions, and dental surgery.</p>
                        <ul class="service-features">
                            <li>Professional dental cleaning</li>
                            <li>Dental X-rays</li>
                            <li>Tooth extractions</li>
                            <li>Oral surgery procedures</li>
                        </ul>
                        <div class="price-tag">Starting at $350</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Book Cleaning</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Medical Services -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="service-category">
                <div class="service-category-header" style="background: var(--color-white);">
                    <h2>🏥 Medical Services</h2>
                    <p>Advanced medical treatments and diagnostic services for sick or injured pets</p>
                </div>
                
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">🔬</div>
                        <h3>Diagnostic Services</h3>
                        <p>State-of-the-art diagnostic equipment for accurate diagnoses.</p>
                        <ul class="service-features">
                            <li>Digital X-rays</li>
                            <li>Ultrasound imaging</li>
                            <li>Laboratory testing</li>
                            <li>Endoscopy procedures</li>
                        </ul>
                        <div class="price-tag">Varies</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Schedule</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">⚕️</div>
                        <h3>Surgery Services</h3>
                        <p>Comprehensive surgical services from routine to complex procedures.</p>
                        <ul class="service-features">
                            <li>Spay and neuter surgery</li>
                            <li>Soft tissue surgery</li>
                            <li>Orthopedic procedures</li>
                            <li>Emergency surgery</li>
                        </ul>
                        <div class="price-tag">Starting at $450</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Consult</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🩹</div>
                        <h3>Internal Medicine</h3>
                        <p>Treatment of complex medical conditions and chronic diseases.</p>
                        <ul class="service-features">
                            <li>Cardiology consultations</li>
                            <li>Endocrine disorders</li>
                            <li>Gastrointestinal issues</li>
                            <li>Kidney and liver disease</li>
                        </ul>
                        <div class="price-tag">Starting at $150</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Book Exam</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🌿</div>
                        <h3>Dermatology</h3>
                        <p>Specialized care for skin conditions, allergies, and dermatological issues.</p>
                        <ul class="service-features">
                            <li>Allergy testing and treatment</li>
                            <li>Skin condition diagnosis</li>
                            <li>Dermatological surgery</li>
                            <li>Chronic skin care management</li>
                        </ul>
                        <div class="price-tag">Starting at $120</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Schedule</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialized Services -->
    <section class="section">
        <div class="container">
            <div class="service-category">
                <div class="service-category-header">
                    <h2>🦎 Specialized Services</h2>
                    <p>Expert care for exotic pets and specialized treatment programs</p>
                </div>
                
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">🦎</div>
                        <h3>Exotic Pet Care</h3>
                        <p>Specialized veterinary care for birds, reptiles, rabbits, and small mammals.</p>
                        <ul class="service-features">
                            <li>Avian medicine and surgery</li>
                            <li>Reptile health care</li>
                            <li>Small mammal treatments</li>
                            <li>Exotic animal nutrition</li>
                        </ul>
                        <div class="price-tag">Starting at $85</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Book Exotic</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🔥</div>
                        <h3>Emergency Care</h3>
                        <p>24/7 emergency veterinary services for critical situations.</p>
                        <ul class="service-features">
                            <li>24-hour emergency availability</li>
                            <li>Critical care monitoring</li>
                            <li>Emergency surgery</li>
                            <li>Poison control treatment</li>
                        </ul>
                        <div class="price-tag">Emergency Rates</div>
                        <div style="clear: both;">
                            <a href="emergency.php" class="btn btn-danger mt-2">Emergency Info</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🏃</div>
                        <h3>Rehabilitation</h3>
                        <p>Physical therapy and rehabilitation services for recovering pets.</p>
                        <ul class="service-features">
                            <li>Post-surgical rehabilitation</li>
                            <li>Hydrotherapy sessions</li>
                            <li>Pain management</li>
                            <li>Mobility assistance</li>
                        </ul>
                        <div class="price-tag">Starting at $75</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Learn More</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">💤</div>
                        <h3>End-of-Life Care</h3>
                        <p>Compassionate end-of-life services and grief support for families.</p>
                        <ul class="service-features">
                            <li>Quality of life assessments</li>
                            <li>Palliative care options</li>
                            <li>Euthanasia services</li>
                            <li>Cremation arrangements</li>
                        </ul>
                        <div class="price-tag">Compassionate Care</div>
                        <div style="clear: both;">
                            <a href="contact.php" class="btn btn-outline mt-2">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Wellness & Lifestyle Services -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="service-category">
                <div class="service-category-header" style="background: var(--color-white);">
                    <h2>🌟 Wellness & Lifestyle Services</h2>
                    <p>Services to enhance your pet's quality of life and overall wellbeing</p>
                </div>
                
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">✂️</div>
                        <h3>Grooming Services</h3>
                        <p>Professional grooming services to keep your pet looking and feeling their best.</p>
                        <ul class="service-features">
                            <li>Full-service bathing and styling</li>
                            <li>Nail trimming and filing</li>
                            <li>Ear cleaning</li>
                            <li>Flea and tick treatments</li>
                        </ul>
                        <div class="price-tag">Starting at $45</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Book Grooming</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🏠</div>
                        <h3>Boarding Services</h3>
                        <p>Safe, comfortable boarding facilities for when you're away from home.</p>
                        <ul class="service-features">
                            <li>Climate-controlled facilities</li>
                            <li>Individual attention and care</li>
                            <li>Exercise and playtime</li>
                            <li>Medical care if needed</li>
                        </ul>
                        <div class="price-tag">Starting at $35/night</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Reserve</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🍎</div>
                        <h3>Nutrition Counseling</h3>
                        <p>Personalized nutrition plans and dietary guidance for optimal health.</p>
                        <ul class="service-features">
                            <li>Weight management programs</li>
                            <li>Therapeutic diet recommendations</li>
                            <li>Nutritional assessments</li>
                            <li>Supplement recommendations</li>
                        </ul>
                        <div class="price-tag">Starting at $60</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Consult</a>
                        </div>
                    </div>
                    
                    <div class="service-card">
                        <div class="service-icon">🎓</div>
                        <h3>Behavioral Consulting</h3>
                        <p>Professional guidance for behavioral issues and training support.</p>
                        <ul class="service-features">
                            <li>Behavioral assessments</li>
                            <li>Training program development</li>
                            <li>Anxiety and stress management</li>
                            <li>Aggression behavior modification</li>
                        </ul>
                        <div class="price-tag">Starting at $95</div>
                        <div style="clear: both;">
                            <a href="appointment.php" class="btn btn-primary mt-2">Schedule</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Packages -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Service Packages</h2>
                <p class="section-subtitle">Convenient packages combining multiple services at special rates</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div class="card" style="border: 3px solid var(--color-biscuit-tan);">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); color: white;">
                        <h3 style="margin: 0; color: white;">Puppy Package</h3>
                        <p style="margin: 0; opacity: 0.9;">Complete care for puppies up to 6 months</p>
                    </div>
                    <div class="card-body">
                        <ul class="service-features">
                            <li>3 wellness examinations</li>
                            <li>Complete vaccination series</li>
                            <li>Deworming treatments</li>
                            <li>Microchip identification</li>
                            <li>Spay/neuter surgery</li>
                            <li>First grooming session</li>
                        </ul>
                        <div class="text-center mt-3">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--color-biscuit-tan);">$450</div>
                            <p style="text-decoration: line-through; color: var(--color-text-gray);">Regular Price: $650</p>
                            <a href="appointment.php" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>
                </div>
                
                <div class="card" style="border: 3px solid var(--color-success);">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--color-success) 0%, #7bb77c 100%); color: white;">
                        <h3 style="margin: 0; color: white;">Senior Pet Package</h3>
                        <p style="margin: 0; opacity: 0.9;">Comprehensive care for pets 7+ years</p>
                    </div>
                    <div class="card-body">
                        <ul class="service-features">
                            <li>Bi-annual wellness exams</li>
                            <li>Senior blood panel</li>
                            <li>Blood pressure monitoring</li>
                            <li>Dental examination</li>
                            <li>Arthritis screening</li>
                            <li>Nutrition consultation</li>
                        </ul>
                        <div class="text-center mt-3">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--color-success);">$320</div>
                            <p style="text-decoration: line-through; color: var(--color-text-gray);">Regular Price: $480</p>
                            <a href="appointment.php" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>
                </div>
                
                <div class="card" style="border: 3px solid var(--color-info);">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--color-info) 0%, #5ba3d4 100%); color: white;">
                        <h3 style="margin: 0; color: white;">Wellness Package</h3>
                        <p style="margin: 0; opacity: 0.9;">Annual care package for adult pets</p>
                    </div>
                    <div class="card-body">
                        <ul class="service-features">
                            <li>Annual wellness examination</li>
                            <li>Core vaccinations</li>
                            <li>Parasite prevention (6 months)</li>
                            <li>Dental cleaning</li>
                            <li>Basic blood work</li>
                            <li>Emergency consultation credit</li>
                        </ul>
                        <div class="text-center mt-3">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--color-info);">$280</div>
                            <p style="text-decoration: line-through; color: var(--color-text-gray);">Regular Price: $420</p>
                            <a href="appointment.php" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); color: white; text-align: center;">
        <div class="container">
            <h2 style="color: white;">Ready to Give Your Pet the Best Care?</h2>
            <p class="subtitle" style="color: white; opacity: 0.9;">Schedule an appointment today and let our experienced team take care of your beloved pet.</p>
            
            <div class="mt-4">
                <a href="appointment.php" class="btn" style="background-color: white; color: var(--color-deep-brown); margin-right: 1rem; font-weight: 600;">Book Appointment Now</a>
                <a href="contact.php" class="btn btn-outline" style="border-color: white; color: white;">Have Questions?</a>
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