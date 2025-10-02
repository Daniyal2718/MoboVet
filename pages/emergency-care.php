<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Care Services - MoboVet</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .service-hero {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
        }
        
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .service-item {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-warm-cream) 100%);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
            border-left: 4px solid var(--color-danger);
        }
        
        .emergency-contact {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            margin: 2rem 0;
        }
        
        .emergency-contact h3 {
            color: white;
            margin-bottom: 1rem;
        }
        
        .phone-number {
            font-size: 2rem;
            font-weight: 700;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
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
                        <li><a href="../index.php#services">Services</a></li>
                        <li><a href="../index.php#about">About</a></li>
                        <li><a href="../index.php#contact">Contact</a></li>
                        <li><a href="client-portal.php" class="btn btn-primary">Client Portal</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Service Hero -->
    <section class="service-hero">
        <div class="container">
            <h1>24/7 Emergency Care</h1>
            <p class="subtitle">When your pet needs immediate medical attention, our experienced emergency team is here to help around the clock.</p>
        </div>
    </section>

    <!-- Emergency Contact -->
    <section class="section-small">
        <div class="container">
            <div class="emergency-contact">
                <h3>🚨 Emergency Hotline</h3>
                <div class="phone-number">(555) 911-HELP</div>
                <p>Available 24 hours a day, 7 days a week</p>
                <button class="btn" style="background-color: white; color: var(--color-danger);">Call Emergency Line</button>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Emergency Services We Provide</h2>
                <p class="section-subtitle">Our emergency veterinary team is equipped to handle a wide range of urgent medical situations.</p>
            </div>

            <div class="service-grid">
                <div class="service-item">
                    <h3>🏥 Critical Care</h3>
                    <p>Intensive care for critically ill or injured pets with advanced monitoring equipment and 24-hour supervision.</p>
                </div>

                <div class="service-item">
                    <h3>🩹 Trauma & Injury</h3>
                    <p>Immediate treatment for accidents, wounds, fractures, and other traumatic injuries requiring urgent attention.</p>
                </div>

                <div class="service-item">
                    <h3>🔬 Emergency Diagnostics</h3>
                    <p>Rapid diagnostic services including emergency X-rays, blood work, and ultrasound examinations.</p>
                </div>

                <div class="service-item">
                    <h3>⚕️ Emergency Surgery</h3>
                    <p>Emergency surgical procedures performed by experienced veterinary surgeons when immediate intervention is needed.</p>
                </div>

                <div class="service-item">
                    <h3>💊 Poison Control</h3>
                    <p>Immediate treatment for pets that have ingested toxic substances, with access to poison control consultations.</p>
                </div>

                <div class="service-item">
                    <h3>🫁 Respiratory Distress</h3>
                    <p>Emergency treatment for breathing difficulties, including oxygen therapy and respiratory support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- When to Seek Emergency Care -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">When to Seek Emergency Care</h2>
                <p class="section-subtitle">If your pet is experiencing any of these symptoms, seek immediate veterinary attention.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0; color: var(--color-danger);">🚨 Immediate Emergency</h3>
                    </div>
                    <div class="card-body">
                        <ul style="color: var(--color-text-gray); line-height: 1.8;">
                            <li>Difficulty breathing or choking</li>
                            <li>Unconsciousness or collapse</li>
                            <li>Severe bleeding or trauma</li>
                            <li>Suspected poisoning</li>
                            <li>Seizures lasting more than 2 minutes</li>
                            <li>Bloated or distended abdomen</li>
                            <li>Inability to urinate or defecate</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0; color: var(--color-warning);">⚠️ Urgent Care Needed</h3>
                    </div>
                    <div class="card-body">
                        <ul style="color: var(--color-text-gray); line-height: 1.8;">
                            <li>Vomiting or diarrhea for 24+ hours</li>
                            <li>Lethargy or weakness</li>
                            <li>Loss of appetite for 24+ hours</li>
                            <li>Difficulty walking or lameness</li>
                            <li>Excessive panting or restlessness</li>
                            <li>Eye injuries or sudden blindness</li>
                            <li>Suspected broken bones</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What to Expect -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What to Expect</h2>
                <p class="section-subtitle">Understanding our emergency care process helps you know what to expect when you arrive.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem; color: white;">1</div>
                    <h3>Triage Assessment</h3>
                    <p>Your pet will be quickly assessed to determine the urgency of their condition and prioritize treatment accordingly.</p>
                </div>

                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem; color: white;">2</div>
                    <h3>Immediate Stabilization</h3>
                    <p>Critical patients receive immediate life-saving treatment while diagnostic tests are prepared and conducted.</p>
                </div>

                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem; color: white;">3</div>
                    <h3>Diagnostic Testing</h3>
                    <p>Rapid diagnostic tests help our veterinarians quickly identify the problem and develop an appropriate treatment plan.</p>
                </div>

                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem; color: white;">4</div>
                    <h3>Treatment & Care</h3>
                    <p>Your pet receives appropriate treatment, whether that's medication, surgery, or ongoing supportive care.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container text-center">
            <h2>Don't Wait in an Emergency</h2>
            <p class="subtitle">If you're unsure whether your pet needs emergency care, call us. Our trained staff can help you determine the best course of action.</p>
            
            <div class="mt-4">
                <button class="btn btn-primary" style="background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%); margin-right: 1rem;">Call Emergency: (555) 911-HELP</button>
                <button class="btn btn-outline btn-appointment">Schedule Regular Appointment</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MoboVet Emergency</h3>
                    <p>24/7 emergency veterinary care when your pet needs it most.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Emergency Contact</h3>
                    <p>Phone: (555) 911-HELP</p>
                    <p>Address: 123 Pet Care Avenue</p>
                    <p>Pet City, PC 12345</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="../index.php">Home</a></p>
                    <p><a href="preventive-care.php">Preventive Care</a></p>
                    <p><a href="surgery.php">Surgery Services</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>Regular Hours</h3>
                    <p>Monday - Friday: 8AM - 8PM</p>
                    <p>Saturday: 9AM - 6PM</p>
                    <p>Sunday: 10AM - 4PM</p>
                    <p><strong style="color: var(--color-cream);">Emergency: 24/7</strong></p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 MoboVet. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/main.js"></script>
</body>
</html>