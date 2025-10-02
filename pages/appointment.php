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
    <title>Book Appointment - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .appointment-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 3rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .appointment-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
        
        .appointment-form {
            background: var(--color-white);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
        }
        
        .appointment-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .appointment-info {
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius-md);
            text-align: center;
        }
        
        .calendar-widget {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
        }
        
        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .time-slot {
            padding: 0.5rem;
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-sm);
            text-align: center;
            cursor: pointer;
            transition: var(--transition-fast);
            font-size: 0.875rem;
        }
        
        .time-slot:hover {
            border-color: var(--color-biscuit-tan);
            background: var(--color-warm-cream);
        }
        
        .time-slot.selected {
            background: var(--color-biscuit-tan);
            color: white;
            border-color: var(--color-biscuit-tan);
        }
        
        .time-slot.unavailable {
            background: var(--color-medium-gray);
            color: var(--color-text-gray);
            cursor: not-allowed;
            opacity: 0.5;
        }
        
        .service-selection {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
        }
        
        .service-card {
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-sm);
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: var(--transition-fast);
        }
        
        .service-card:hover {
            border-color: var(--color-biscuit-tan);
            background: var(--color-warm-cream);
        }
        
        .service-card.selected {
            border-color: var(--color-biscuit-tan);
            background: var(--color-cream);
        }
        
        .service-card h4 {
            margin: 0 0 0.5rem 0;
            color: var(--color-deep-brown);
        }
        
        .service-card p {
            margin: 0;
            font-size: 0.875rem;
            color: var(--color-text-gray);
        }
        
        .service-price {
            font-weight: 600;
            color: var(--color-biscuit-tan);
            float: right;
        }
        
        .appointment-summary {
            background: var(--color-cream);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--color-medium-gray);
        }
        
        .summary-item:last-child {
            border-bottom: none;
            font-weight: 600;
        }
        
        .form-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 1rem;
            position: relative;
        }
        
        .step::before {
            content: attr(data-step);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--color-medium-gray);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 600;
        }
        
        .step.active::before {
            background: var(--color-biscuit-tan);
        }
        
        .step.completed::before {
            background: var(--color-success);
            content: "✓";
        }
        
        .step-content {
            display: none;
        }
        
        .step-content.active {
            display: block;
        }
        
        .emergency-notice {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            padding: 1.5rem;
            border-radius: var(--border-radius-md);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .quick-book-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .quick-book-card {
            background: var(--color-white);
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition-fast);
        }
        
        .quick-book-card:hover {
            border-color: var(--color-biscuit-tan);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }
        
        .quick-book-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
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
                        <li><a href="appointment.php" class="active">Appointments</a></li>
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
                <h1>Book Your Appointment</h1>
                <p class="subtitle">Schedule professional veterinary care for your beloved pet with our expert team.</p>
            </div>
        </div>
    </section>

    <!-- Emergency Notice -->
    <section class="section-small">
        <div class="container">
            <div class="emergency-notice">
                <h3 style="color: white; margin-bottom: 1rem;">🚨 Need Emergency Care?</h3>
                <p style="color: white; opacity: 0.9; margin-bottom: 1rem;">For urgent situations, don't wait for an appointment. Call our emergency line immediately:</p>
                <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;">(555) 911-HELP</div>
                <a href="emergency.php" class="btn" style="background-color: white; color: var(--color-danger);">Emergency Information</a>
            </div>
        </div>
    </section>

    <!-- Quick Booking Options -->
    <section class="section-small">
        <div class="container">
            <h2 class="text-center mb-4">Quick Booking Options</h2>
            <div class="quick-book-options">
                <div class="quick-book-card" onclick="showQuickBook('routine')">
                    <div class="quick-book-icon">🏥</div>
                    <h3>Routine Checkup</h3>
                    <p>Regular wellness exam</p>
                    <p class="service-price">$75</p>
                </div>
                
                <div class="quick-book-card" onclick="showQuickBook('vaccination')">
                    <div class="quick-book-icon">💉</div>
                    <h3>Vaccinations</h3>
                    <p>Keep your pet protected</p>
                    <p class="service-price">$45+</p>
                </div>
                
                <div class="quick-book-card" onclick="showQuickBook('grooming')">
                    <div class="quick-book-icon">✂️</div>
                    <h3>Grooming</h3>
                    <p>Professional pet grooming</p>
                    <p class="service-price">$60+</p>
                </div>
                
                <div class="quick-book-card" onclick="showQuickBook('dental')">
                    <div class="quick-book-icon">🦷</div>
                    <h3>Dental Care</h3>
                    <p>Teeth cleaning & checkup</p>
                    <p class="service-price">$200+</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Appointment Booking -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="appointment-container">
                <!-- Booking Form -->
                <div>
                    <!-- Form Steps -->
                    <div class="form-steps">
                        <div class="step active" data-step="1">
                            <div>Pet & Service</div>
                        </div>
                        <div class="step" data-step="2">
                            <div>Date & Time</div>
                        </div>
                        <div class="step" data-step="3">
                            <div>Contact Info</div>
                        </div>
                        <div class="step" data-step="4">
                            <div>Confirmation</div>
                        </div>
                    </div>
                    
                    <form class="appointment-form" method="POST" action="#" onsubmit="submitAppointment(event)">
                        <!-- Step 1: Pet & Service Selection -->
                        <div class="step-content active" id="step1">
                            <h3>Tell Us About Your Pet</h3>
                            
                            <div class="form-group">
                                <label class="form-label">Pet Name *</label>
                                <input type="text" name="pet_name" class="form-control" data-validate="required" required>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label class="form-label">Pet Type *</label>
                                    <select name="pet_type" class="form-control" data-validate="required" required onchange="updateBreedOptions()">
                                        <option value="">Select pet type</option>
                                        <option value="dog">Dog</option>
                                        <option value="cat">Cat</option>
                                        <option value="bird">Bird</option>
                                        <option value="rabbit">Rabbit</option>
                                        <option value="reptile">Reptile</option>
                                        <option value="exotic">Other Exotic Pet</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Breed</label>
                                    <input type="text" name="breed" class="form-control" placeholder="e.g., Golden Retriever">
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label class="form-label">Age</label>
                                    <input type="text" name="age" class="form-control" placeholder="e.g., 3 years">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Weight</label>
                                    <input type="text" name="weight" class="form-control" placeholder="e.g., 25 lbs">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="male_neutered">Male (Neutered)</option>
                                        <option value="female_spayed">Female (Spayed)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Reason for Visit *</label>
                                <select name="service_type" class="form-control" data-validate="required" required onchange="updateServiceDetails()">
                                    <option value="">Select service</option>
                                    <option value="wellness">Routine Wellness Exam</option>
                                    <option value="vaccination">Vaccinations</option>
                                    <option value="sick_visit">Sick Visit</option>
                                    <option value="surgery">Surgery Consultation</option>
                                    <option value="dental">Dental Care</option>
                                    <option value="grooming">Grooming</option>
                                    <option value="behavior">Behavioral Consultation</option>
                                    <option value="nutrition">Nutrition Consultation</option>
                                    <option value="follow_up">Follow-up Visit</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Additional Details</label>
                                <textarea name="details" class="form-control" rows="3" placeholder="Please describe any symptoms, concerns, or specific needs..."></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="new_patient" value="1">
                                    <span>This is a new patient</span>
                                </label>
                            </div>
                            
                            <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Select Date & Time</button>
                        </div>
                        
                        <!-- Step 2: Date & Time Selection -->
                        <div class="step-content" id="step2">
                            <h3>Choose Your Preferred Date & Time</h3>
                            
                            <div class="form-group">
                                <label class="form-label">Preferred Date *</label>
                                <input type="date" name="appointment_date" class="form-control" data-validate="required" required onchange="updateTimeSlots()" min="">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Available Time Slots *</label>
                                <div class="time-slots" id="timeSlots">
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="09:00">9:00 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="09:30">9:30 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="10:00">10:00 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="10:30">10:30 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="11:00">11:00 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="11:30">11:30 AM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="14:00">2:00 PM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="14:30">2:30 PM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="15:00">3:00 PM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="15:30">3:30 PM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="16:00">4:00 PM</div>
                                    <div class="time-slot" onclick="selectTimeSlot(this)" data-time="16:30">4:30 PM</div>
                                </div>
                                <input type="hidden" name="appointment_time" id="selectedTime" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Preferred Veterinarian</label>
                                <select name="veterinarian" class="form-control">
                                    <option value="">No preference</option>
                                    <option value="dr_smith">Dr. Sarah Smith (General Practice)</option>
                                    <option value="dr_johnson">Dr. Michael Johnson (Surgery)</option>
                                    <option value="dr_davis">Dr. Emily Davis (Exotic Animals)</option>
                                    <option value="dr_brown">Dr. James Brown (Dermatology)</option>
                                </select>
                            </div>
                            
                            <div style="display: flex; gap: 1rem;">
                                <button type="button" class="btn btn-outline" onclick="prevStep()">Previous</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Contact Information</button>
                            </div>
                        </div>
                        
                        <!-- Step 3: Contact Information -->
                        <div class="step-content" id="step3">
                            <h3>Your Contact Information</h3>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" name="first_name" class="form-control" data-validate="required" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" name="last_name" class="form-control" data-validate="required" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" data-validate="required|email" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" data-validate="required|phone" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" placeholder="Street address">
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr 100px; gap: 1rem;">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" class="form-control">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">ZIP</label>
                                    <input type="text" name="zip" class="form-control">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">How did you hear about us?</label>
                                <select name="referral_source" class="form-control">
                                    <option value="">Select one</option>
                                    <option value="google">Google Search</option>
                                    <option value="social_media">Social Media</option>
                                    <option value="friend">Friend/Family Referral</option>
                                    <option value="vet_referral">Veterinarian Referral</option>
                                    <option value="advertisement">Advertisement</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="email_updates" value="1">
                                    <span>Send me appointment reminders and pet care tips via email</span>
                                </label>
                            </div>
                            
                            <div style="display: flex; gap: 1rem;">
                                <button type="button" class="btn btn-outline" onclick="prevStep()">Previous</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Review & Confirm</button>
                            </div>
                        </div>
                        
                        <!-- Step 4: Confirmation -->
                        <div class="step-content" id="step4">
                            <h3>Confirm Your Appointment</h3>
                            
                            <div class="appointment-summary" id="appointmentSummary">
                                <!-- Summary will be populated by JavaScript -->
                            </div>
                            
                            <div class="form-group mt-3">
                                <label style="display: flex; align-items: flex-start; gap: 0.5rem;">
                                    <input type="checkbox" name="terms_accepted" value="1" required>
                                    <span>I agree to the <a href="#" target="_blank">terms and conditions</a> and <a href="#" target="_blank">privacy policy</a>. I understand that appointment confirmation is subject to availability.</span>
                                </label>
                            </div>
                            
                            <div style="display: flex; gap: 1rem;">
                                <button type="button" class="btn btn-outline" onclick="prevStep()">Previous</button>
                                <button type="submit" class="btn btn-success" style="flex: 1;">Confirm Appointment</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Sidebar -->
                <div class="appointment-sidebar">
                    <!-- Appointment Info -->
                    <div class="appointment-info">
                        <h3>📅 Appointment Booking</h3>
                        <p>Schedule your visit with MoboVet's expert veterinary team. We're here to provide the best care for your pet.</p>
                        
                        <div class="mt-3">
                            <h4>Quick Facts:</h4>
                            <p>✓ Same-day appointments available<br>
                            ✓ Emergency care 24/7<br>
                            ✓ Online appointment management<br>
                            ✓ Reminder notifications</p>
                        </div>
                    </div>
                    
                    <!-- Service Pricing -->
                    <div class="service-selection">
                        <h3>Popular Services</h3>
                        
                        <div class="service-card">
                            <h4>Wellness Exam <span class="service-price">$75</span></h4>
                            <p>Complete health checkup for your pet</p>
                        </div>
                        
                        <div class="service-card">
                            <h4>Vaccinations <span class="service-price">$45+</span></h4>
                            <p>Core and non-core vaccinations</p>
                        </div>
                        
                        <div class="service-card">
                            <h4>Dental Cleaning <span class="service-price">$200+</span></h4>
                            <p>Professional dental care and cleaning</p>
                        </div>
                        
                        <div class="service-card">
                            <h4>Grooming <span class="service-price">$60+</span></h4>
                            <p>Full grooming service</p>
                        </div>
                        
                        <p style="font-size: 0.875rem; color: var(--color-text-gray); margin-top: 1rem;">
                            Prices may vary based on pet size and specific needs. Final costs will be discussed during your visit.
                        </p>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="calendar-widget">
                        <h3>Need Help?</h3>
                        <p><strong>Phone:</strong><br><a href="tel:5551234567">(555) 123-PETS</a></p>
                        <p><strong>Email:</strong><br><a href="mailto:appointments@mobovet.com">appointments@mobovet.com</a></p>
                        <p><strong>Emergency:</strong><br><a href="tel:555911HELP">(555) 911-HELP</a></p>
                        
                        <div class="mt-3">
                            <a href="contact.php" class="btn btn-outline" style="width: 100%;">Contact Us</a>
                        </div>
                    </div>
                </div>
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
        let currentStep = 1;
        const totalSteps = 4;
        
        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.querySelector('input[name="appointment_date"]');
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            dateInput.min = tomorrow.toISOString().split('T')[0];
        });
        
        function nextStep() {
            if (currentStep < totalSteps) {
                // Validate current step
                if (validateCurrentStep()) {
                    // Hide current step
                    document.getElementById(`step${currentStep}`).classList.remove('active');
                    document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('completed');
                    
                    // Show next step
                    currentStep++;
                    document.getElementById(`step${currentStep}`).classList.add('active');
                    document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('active');
                    
                    // Update summary if on final step
                    if (currentStep === 4) {
                        updateAppointmentSummary();
                    }
                }
            }
        }
        
        function prevStep() {
            if (currentStep > 1) {
                // Hide current step
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
                
                // Show previous step
                currentStep--;
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.querySelector(`.step[data-step="${currentStep + 1}"]`).classList.remove('completed');
            }
        }
        
        function validateCurrentStep() {
            const currentStepElement = document.getElementById(`step${currentStep}`);
            const requiredFields = currentStepElement.querySelectorAll('[required]');
            
            for (let field of requiredFields) {
                if (!field.value.trim()) {
                    field.focus();
                    if (window.moboVet) {
                        window.moboVet.showNotification('Please fill in all required fields.', 'error');
                    } else {
                        alert('Please fill in all required fields.');
                    }
                    return false;
                }
            }
            
            // Special validation for time slot selection
            if (currentStep === 2) {
                const selectedTime = document.getElementById('selectedTime').value;
                if (!selectedTime) {
                    if (window.moboVet) {
                        window.moboVet.showNotification('Please select a time slot.', 'error');
                    } else {
                        alert('Please select a time slot.');
                    }
                    return false;
                }
            }
            
            return true;
        }
        
        function selectTimeSlot(element) {
            if (element.classList.contains('unavailable')) return;
            
            // Remove previous selection
            document.querySelectorAll('.time-slot.selected').forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Add selection to clicked slot
            element.classList.add('selected');
            
            // Update hidden input
            document.getElementById('selectedTime').value = element.dataset.time;
        }
        
        function updateTimeSlots() {
            // Simulate availability check
            const timeSlots = document.querySelectorAll('.time-slot');
            timeSlots.forEach(slot => {
                // Randomly make some slots unavailable for demo
                if (Math.random() < 0.3) {
                    slot.classList.add('unavailable');
                } else {
                    slot.classList.remove('unavailable');
                }
            });
        }
        
        function updateAppointmentSummary() {
            const formData = new FormData(document.querySelector('.appointment-form'));
            const data = Object.fromEntries(formData.entries());
            
            const summary = document.getElementById('appointmentSummary');
            summary.innerHTML = `
                <h4>Appointment Details</h4>
                <div class="summary-item">
                    <span>Pet Name:</span>
                    <span>${data.pet_name || 'Not specified'}</span>
                </div>
                <div class="summary-item">
                    <span>Pet Type:</span>
                    <span>${data.pet_type || 'Not specified'}</span>
                </div>
                <div class="summary-item">
                    <span>Service:</span>
                    <span>${getServiceName(data.service_type)}</span>
                </div>
                <div class="summary-item">
                    <span>Date:</span>
                    <span>${formatDate(data.appointment_date)}</span>
                </div>
                <div class="summary-item">
                    <span>Time:</span>
                    <span>${formatTime(data.appointment_time)}</span>
                </div>
                <div class="summary-item">
                    <span>Owner:</span>
                    <span>${data.first_name} ${data.last_name}</span>
                </div>
                <div class="summary-item">
                    <span>Phone:</span>
                    <span>${data.phone}</span>
                </div>
                <div class="summary-item">
                    <span>Email:</span>
                    <span>${data.email}</span>
                </div>
            `;
        }
        
        function getServiceName(serviceType) {
            const services = {
                'wellness': 'Routine Wellness Exam',
                'vaccination': 'Vaccinations',
                'sick_visit': 'Sick Visit',
                'surgery': 'Surgery Consultation',
                'dental': 'Dental Care',
                'grooming': 'Grooming',
                'behavior': 'Behavioral Consultation',
                'nutrition': 'Nutrition Consultation',
                'follow_up': 'Follow-up Visit',
                'other': 'Other'
            };
            return services[serviceType] || 'Not specified';
        }
        
        function formatDate(dateString) {
            if (!dateString) return 'Not specified';
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }
        
        function formatTime(timeString) {
            if (!timeString) return 'Not specified';
            const [hours, minutes] = timeString.split(':');
            const time = new Date();
            time.setHours(parseInt(hours), parseInt(minutes));
            return time.toLocaleTimeString('en-US', { 
                hour: 'numeric', 
                minute: '2-digit',
                hour12: true 
            });
        }
        
        function showQuickBook(serviceType) {
            // Pre-fill form with quick book selection
            document.querySelector('select[name="service_type"]').value = serviceType;
            updateServiceDetails();
            
            // Scroll to form
            document.querySelector('.appointment-form').scrollIntoView({ 
                behavior: 'smooth' 
            });
        }
        
        function updateServiceDetails() {
            // This function could update pricing or additional fields based on service type
            const serviceType = document.querySelector('select[name="service_type"]').value;
            // Additional logic can be added here
        }
        
        function updateBreedOptions() {
            // This function could populate breed options based on pet type
            const petType = document.querySelector('select[name="pet_type"]').value;
            // Additional logic can be added here
        }
        
        function submitAppointment(event) {
            event.preventDefault();
            
            // Get form data
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData.entries());
            
            // Show loading state
            const submitBtn = event.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Booking Appointment...';
            submitBtn.disabled = true;
            
            // Simulate appointment booking
            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                if (window.moboVet) {
                    window.moboVet.showNotification(
                        'Appointment booked successfully! You will receive a confirmation email shortly.',
                        'success'
                    );
                } else {
                    alert('Appointment booked successfully! You will receive a confirmation email shortly.');
                }
                
                // Redirect to confirmation page or reset form
                setTimeout(() => {
                    window.location.href = '../index.php';
                }, 2000);
            }, 3000);
        }
    </script>
</body>
</html>