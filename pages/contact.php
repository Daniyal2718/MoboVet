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
    <title>Contact Us - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .contact-info-card {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-warm-cream) 100%);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
            text-align: center;
            transition: var(--transition-medium);
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1.5rem;
        }
        
        .contact-form {
            background: var(--color-white);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
        }
        
        .hours-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .hours-table th,
        .hours-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--color-medium-gray);
        }
        
        .hours-table th {
            background: var(--color-cream);
            font-weight: 600;
            color: var(--color-deep-brown);
        }
        
        .emergency-banner {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            margin-bottom: 3rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        .map-container {
            background: var(--color-medium-gray);
            height: 400px;
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-gray);
            margin-top: 2rem;
        }
        
        .contact-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .method-card {
            background: var(--color-white);
            padding: 1.5rem;
            border-radius: var(--border-radius-md);
            border-left: 4px solid var(--color-biscuit-tan);
            box-shadow: var(--shadow-light);
        }
        
        .faq-section {
            margin-top: 4rem;
        }
        
        .faq-item {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            margin-bottom: 1rem;
            box-shadow: var(--shadow-light);
        }
        
        .faq-question {
            padding: 1.5rem;
            cursor: pointer;
            border-bottom: 1px solid var(--color-medium-gray);
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-answer {
            padding: 0 1.5rem 1.5rem;
            color: var(--color-text-gray);
            display: none;
        }
        
        .faq-answer.active {
            display: block;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .social-link {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            transition: var(--transition-medium);
        }
        
        .social-link:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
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
                        <li><a href="services.php">Services</a></li>
                        <li><a href="appointment.php">Appointments</a></li>
                        <li><a href="essentials.php">Pet Essentials</a></li>
                        <li><a href="homecare.php">Home Care</a></li>
                        <li><a href="emergency.php">Emergency</a></li>
                        <li><a href="contact.php" class="active">Contact</a></li>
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
                <h1>Contact MoboVet</h1>
                <p class="subtitle">We're here to help you and your pets. Reach out to us through any of the convenient methods below.</p>
            </div>
        </div>
    </section>

    <!-- Emergency Banner -->
    <section class="section-small">
        <div class="container">
            <div class="emergency-banner">
                <h2 style="color: white; margin-bottom: 1rem;">🚨 24/7 Emergency Services Available</h2>
                <p style="color: white; opacity: 0.9; margin-bottom: 1rem;">For immediate emergency care, call our emergency hotline:</p>
                <div style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">(555) 911-HELP</div>
                <a href="emergency.php" class="btn" style="background-color: white; color: var(--color-danger);">Emergency Information</a>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Get In Touch</h2>
                <p class="section-subtitle">Multiple ways to connect with our caring team</p>
            </div>
            
            <div class="contact-grid">
                <div class="contact-info-card">
                    <div class="contact-icon">📞</div>
                    <h3>Phone</h3>
                    <p><strong>Main Line:</strong><br><a href="tel:5551234567" style="font-size: 1.2rem; color: var(--color-biscuit-tan);">(555) 123-PETS</a></p>
                    <p><strong>Emergency:</strong><br><a href="tel:555911HELP" style="font-size: 1.2rem; color: var(--color-danger);">(555) 911-HELP</a></p>
                    <p>Call us during business hours for appointments, questions, or concerns.</p>
                </div>
                
                <div class="contact-info-card">
                    <div class="contact-icon">📧</div>
                    <h3>Email</h3>
                    <p><strong>General:</strong><br><a href="mailto:info@mobovet.com">info@mobovet.com</a></p>
                    <p><strong>Appointments:</strong><br><a href="mailto:appointments@mobovet.com">appointments@mobovet.com</a></p>
                    <p><strong>Emergencies:</strong><br><a href="mailto:emergency@mobovet.com">emergency@mobovet.com</a></p>
                    <p>Email us for non-urgent questions or to request information.</p>
                </div>
                
                <div class="contact-info-card">
                    <div class="contact-icon">📍</div>
                    <h3>Visit Us</h3>
                    <p><strong>Address:</strong><br>123 Pet Care Avenue<br>Veterinary District<br>Pet City, PC 12345</p>
                    <p>Free parking available on-site. Wheelchair accessible facility.</p>
                    <a href="appointment.php" class="btn btn-primary mt-2">Book Visit</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Hours -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem;">
                <!-- Contact Form -->
                <div>
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                    
                    <form class="contact-form" method="POST" action="#" onsubmit="handleContactForm(event)">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-control" data-validate="required" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" data-validate="required|email" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" data-validate="phone">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Pet Name (if applicable)</label>
                            <input type="text" name="pet_name" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <select name="subject" class="form-control" data-validate="required" required>
                                <option value="">Select a subject</option>
                                <option value="appointment">Appointment Request</option>
                                <option value="emergency">Emergency Question</option>
                                <option value="services">Services Information</option>
                                <option value="billing">Billing Question</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" data-validate="required" required placeholder="Please provide details about your inquiry..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Preferred Contact Method</label>
                            <select name="contact_method" class="form-control">
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="either">Either</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" name="newsletter" value="1">
                                <span>Subscribe to our newsletter for pet care tips and updates</span>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                        
                        <p style="font-size: 0.875rem; color: var(--color-text-gray); margin-top: 1rem;">
                            * Required fields. We typically respond within 24 hours during business days.
                        </p>
                    </form>
                </div>
                
                <!-- Business Hours & Info -->
                <div>
                    <h2>Business Hours</h2>
                    <p>Our regular business hours and emergency availability information.</p>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 style="margin: 0;">Regular Hours</h3>
                        </div>
                        <div class="card-body">
                            <table class="hours-table">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Monday - Friday</strong></td>
                                        <td>8:00 AM - 8:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Saturday</strong></td>
                                        <td>9:00 AM - 6:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sunday</strong></td>
                                        <td>10:00 AM - 4:00 PM</td>
                                    </tr>
                                    <tr style="background: var(--color-danger); color: white;">
                                        <td><strong>Emergency Care</strong></td>
                                        <td><strong>24/7 Available</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Contact Methods -->
                    <div class="contact-methods">
                        <div class="method-card">
                            <h4>🕐 Same-Day Appointments</h4>
                            <p>Call before 2:00 PM for same-day availability (subject to availability).</p>
                        </div>
                        
                        <div class="method-card">
                            <h4>💬 Online Chat</h4>
                            <p>Live chat available on our website during business hours.</p>
                        </div>
                        
                        <div class="method-card">
                            <h4>📱 Mobile App</h4>
                            <p>Download our mobile app for easy appointment booking and pet record access.</p>
                        </div>
                        
                        <div class="method-card">
                            <h4>🔄 Follow-Up Care</h4>
                            <p>Post-appointment follow-up calls within 24-48 hours for complex cases.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location & Map -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Find Us</h2>
                <p class="section-subtitle">Conveniently located in the heart of Pet City</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; align-items: start;">
                <div>
                    <h3>Location Details</h3>
                    <div class="card">
                        <div class="card-body">
                            <p><strong>📍 Address:</strong><br>
                            123 Pet Care Avenue<br>
                            Veterinary District<br>
                            Pet City, PC 12345</p>
                            
                            <p><strong>🚗 Parking:</strong><br>
                            Free parking available in our lot. Additional street parking on Pet Care Avenue.</p>
                            
                            <p><strong>🚌 Public Transit:</strong><br>
                            Bus routes 12, 34, and 56 stop within 2 blocks. Pet City Metro Green Line - Vet District Station (0.3 miles).</p>
                            
                            <p><strong>♿ Accessibility:</strong><br>
                            Fully wheelchair accessible with automatic doors and accessible restrooms.</p>
                            
                            <p><strong>🏥 Nearby Landmarks:</strong><br>
                            • Pet City General Hospital (0.5 miles)<br>
                            • Central Pet Park (0.2 miles)<br>
                            • Pet Supply Plus (across the street)</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3>Interactive Map</h3>
                    <div class="map-container">
                        <div>
                            <h4>📍 MoboVet Location</h4>
                            <p>Interactive map will be displayed here<br>
                            (Integration with Google Maps or similar service)</p>
                            <a href="https://maps.google.com/?q=123+Pet+Care+Avenue+Pet+City" target="_blank" class="btn btn-outline">Open in Maps</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>
            
            <div class="faq-section">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I schedule an appointment?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>You can schedule an appointment by calling us at (555) 123-PETS, using our online booking system, or visiting our clinic in person. We recommend calling ahead for same-day appointments.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What should I bring to my pet's first visit?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Please bring any previous medical records, current medications, a list of questions, and a small sample of your pet's current food. For new puppies and kittens, bring vaccination records if available.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Do you accept pet insurance?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we accept most major pet insurance plans. Payment is typically required at the time of service, and we can provide itemized receipts for insurance reimbursement. We also offer payment plans for larger expenses.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What constitutes a pet emergency?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Emergencies include difficulty breathing, loss of consciousness, severe bleeding, suspected poisoning, inability to urinate, seizures, or severe pain. When in doubt, call our emergency line at (555) 911-HELP.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Do you treat exotic pets?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We have specialized veterinarians who treat rabbits, birds, reptiles, ferrets, and other exotic pets. Dr. Emily Davis leads our exotic animal care team.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Can I get my pet's prescription filled elsewhere?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. We can send prescriptions to any licensed pharmacy or online pet pharmacy. However, our on-site pharmacy offers competitive pricing and the convenience of getting medications immediately.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media & Connect -->
    <section class="section">
        <div class="container text-center">
            <h2>Stay Connected</h2>
            <p>Follow us on social media for pet care tips, clinic updates, and adorable patient photos!</p>
            
            <div class="social-links">
                <a href="#" class="social-link" aria-label="Facebook">📘</a>
                <a href="#" class="social-link" aria-label="Twitter">🐦</a>
                <a href="#" class="social-link" aria-label="Instagram">📷</a>
                <a href="#" class="social-link" aria-label="LinkedIn">💼</a>
                <a href="#" class="social-link" aria-label="YouTube">📺</a>
            </div>
            
            <div class="mt-4">
                <a href="appointment.php" class="btn btn-primary">Schedule Appointment</a>
                <a href="client-portal.php" class="btn btn-outline">Client Portal</a>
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
    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('span:last-child');
            
            if (answer.classList.contains('active')) {
                answer.classList.remove('active');
                icon.textContent = '+';
            } else {
                // Close all other FAQs
                document.querySelectorAll('.faq-answer.active').forEach(el => {
                    el.classList.remove('active');
                    el.previousElementSibling.querySelector('span:last-child').textContent = '+';
                });
                
                answer.classList.add('active');
                icon.textContent = '−';
            }
        }
        
        function handleContactForm(event) {
            event.preventDefault();
            
            // Get form data
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData.entries());
            
            // Show loading state
            const submitBtn = event.target.querySelector('button[type="submit"]');
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission
            setTimeout(() => {
                submitBtn.textContent = 'Send Message';
                submitBtn.disabled = false;
                
                // Show success message
                if (window.moboVet) {
                    window.moboVet.showNotification(
                        'Thank you for your message! We\'ll get back to you within 24 hours.',
                        'success'
                    );
                } else {
                    alert('Thank you for your message! We\'ll get back to you within 24 hours.');
                }
                
                // Reset form
                event.target.reset();
            }, 2000);
        }
    </script>
</body>
</html>