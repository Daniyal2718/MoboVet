<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Care - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .emergency-hero {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            text-align: center;
            padding: 120px 0 80px;
        }
        
        .emergency-contact {
            background: linear-gradient(135deg, var(--color-danger) 0%, #c0392b 100%);
            color: white;
            padding: 3rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            margin: 2rem 0;
            animation: pulse 2s infinite;
            box-shadow: var(--shadow-strong);
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        .emergency-phone {
            font-size: 3rem;
            font-weight: 700;
            margin: 1rem 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .emergency-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .emergency-card {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-light);
            border-left: 4px solid var(--color-danger);
        }
        
        .emergency-card.urgent {
            border-left-color: var(--color-danger);
            background: linear-gradient(135deg, #ffe6e6 0%, #fff0f0 100%);
        }
        
        .emergency-card.warning {
            border-left-color: var(--color-warning);
            background: linear-gradient(135deg, #fff8e1 0%, #fffbf0 100%);
        }
        
        .emergency-card.info {
            border-left-color: var(--color-success);
            background: linear-gradient(135deg, #e8f5e8 0%, #f0faf0 100%);
        }
        
        .symptom-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .symptom-item {
            background: var(--color-white);
            padding: 1rem;
            border-radius: var(--border-radius-sm);
            border-left: 3px solid var(--color-danger);
            box-shadow: var(--shadow-light);
        }
        
        .emergency-steps {
            background: var(--color-cream);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            margin: 2rem 0;
        }
        
        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--color-white);
            border-radius: var(--border-radius-sm);
            box-shadow: var(--shadow-light);
        }
        
        .step-number {
            background: var(--color-danger);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }
        
        .prevention-tips {
            background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            margin: 2rem 0;
        }
        
        .tip-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .tip-card {
            background: var(--color-white);
            padding: 1.5rem;
            border-radius: var(--border-radius-sm);
            text-align: center;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .tip-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
        }
        
        .tip-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .emergency-locations {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-light);
            margin: 2rem 0;
        }
        
        .location-item {
            padding: 1rem;
            border-bottom: 1px solid var(--color-medium-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .location-item:last-child {
            border-bottom: none;
        }
        
        .first-aid-section {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-light);
            margin: 2rem 0;
        }
        
        .first-aid-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .first-aid-card {
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-sm);
            padding: 1.5rem;
        }
        
        .first-aid-card h4 {
            color: var(--color-danger);
            border-bottom: 2px solid var(--color-danger);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .poison-control {
            background: linear-gradient(135deg, var(--color-warning) 0%, #f39c12 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            margin: 2rem 0;
        }
        
        .emergency-checklist {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-light);
            margin: 2rem 0;
        }
        
        .checklist-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .checklist-item:last-child {
            border-bottom: none;
        }
        
        .checklist-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid var(--color-biscuit-tan);
            border-radius: 3px;
            position: relative;
        }
        
        .transport-info {
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius-md);
            margin: 2rem 0;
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
                        <li><a href="emergency.php" class="active">Emergency</a></li>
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

    <!-- Emergency Hero -->
    <section class="emergency-hero">
        <div class="container">
            <div class="hero-content fade-in">
                <h1>🚨 Pet Emergency Care</h1>
                <p class="subtitle">24/7 Emergency Services Available - When Every Second Counts</p>
            </div>
        </div>
    </section>

    <!-- Emergency Contact -->
    <section class="section-small">
        <div class="container">
            <div class="emergency-contact">
                <h2 style="color: white; margin-bottom: 1rem;">Emergency Hotline</h2>
                <div class="emergency-phone">
                    <a href="tel:555911HELP" style="color: white; text-decoration: none;">(555) 911-HELP</a>
                </div>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
                    Available 24 hours a day, 7 days a week<br>
                    Our emergency veterinarians are standing by
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="tel:555911HELP" class="btn" style="background-color: white; color: var(--color-danger); font-weight: 600;">📞 Call Now</a>
                    <a href="#emergency-steps" class="btn" style="background-color: transparent; color: white; border: 2px solid white;">📋 Emergency Steps</a>
                </div>
            </div>
        </div>
    </section>

    <!-- When to Seek Emergency Care -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">When to Seek Emergency Care</h2>
                <p class="section-subtitle">Recognize the signs that require immediate veterinary attention</p>
            </div>
            
            <div class="emergency-grid">
                <div class="emergency-card urgent">
                    <h3>🚨 Immediate Emergency</h3>
                    <p><strong>Call immediately - Do not wait</strong></p>
                    <ul>
                        <li>Difficulty breathing or gasping for air</li>
                        <li>Loss of consciousness or unresponsiveness</li>
                        <li>Severe bleeding that won't stop</li>
                        <li>Suspected poisoning or toxin ingestion</li>
                        <li>Seizures lasting more than 2 minutes</li>
                        <li>Bloated, hard, or distended abdomen</li>
                        <li>Inability to urinate or defecate</li>
                        <li>Severe trauma or accident</li>
                    </ul>
                </div>
                
                <div class="emergency-card warning">
                    <h3>⚠️ Urgent Care Needed</h3>
                    <p><strong>Seek care within 2-4 hours</strong></p>
                    <ul>
                        <li>Persistent vomiting or diarrhea</li>
                        <li>Signs of severe pain</li>
                        <li>Eye injuries or sudden blindness</li>
                        <li>Difficulty walking or lameness</li>
                        <li>Excessive drooling or difficulty swallowing</li>
                        <li>Pale or blue gums</li>
                        <li>Rapid or labored breathing</li>
                        <li>High fever (over 103°F)</li>
                    </ul>
                </div>
                
                <div class="emergency-card info">
                    <h3>ℹ️ Monitor Closely</h3>
                    <p><strong>Watch and call if worsens</strong></p>
                    <ul>
                        <li>Mild lethargy or decreased appetite</li>
                        <li>Minor cuts or scrapes</li>
                        <li>Mild coughing or sneezing</li>
                        <li>Occasional vomiting (1-2 times)</li>
                        <li>Minor behavior changes</li>
                        <li>Slight increase in thirst</li>
                        <li>Mild scratching or licking</li>
                        <li>Changes in sleep patterns</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Steps -->
    <section class="section" id="emergency-steps" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Emergency Action Steps</h2>
                <p class="section-subtitle">Follow these steps when your pet needs emergency care</p>
            </div>
            
            <div class="emergency-steps">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div>
                        <h4>Stay Calm and Assess</h4>
                        <p>Take a deep breath and quickly assess your pet's condition. Your calm demeanor will help keep your pet calm too. Note the symptoms and when they started.</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div>
                        <h4>Call Ahead</h4>
                        <p>Call our emergency hotline at <strong>(555) 911-HELP</strong> to alert the team. Describe the symptoms and get immediate guidance on first aid measures.</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div>
                        <h4>Provide First Aid (if safe)</h4>
                        <p>Only provide first aid if you can do so safely. Apply pressure to bleeding wounds, keep airways clear, and avoid moving your pet unnecessarily.</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">4</div>
                    <div>
                        <h4>Transport Safely</h4>
                        <p>Use a carrier, blanket, or board to transport your pet. Keep them warm and secure. Drive carefully - an accident won't help anyone.</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">5</div>
                    <div>
                        <h4>Bring Medical Records</h4>
                        <p>If possible, bring any current medications, recent medical records, and a list of any treatments already given.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Common Pet Emergencies & First Aid -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Common Pet Emergencies & First Aid</h2>
                <p class="section-subtitle">Basic first aid knowledge that could save your pet's life</p>
            </div>
            
            <div class="first-aid-section">
                <div class="first-aid-grid">
                    <div class="first-aid-card">
                        <h4>🩸 Severe Bleeding</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Apply direct pressure with clean cloth</li>
                            <li>Don't remove embedded objects</li>
                            <li>Elevate the wound if possible</li>
                            <li>Keep pressure until you reach the vet</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Use hydrogen peroxide on deep wounds</p>
                    </div>
                    
                    <div class="first-aid-card">
                        <h4>🫁 Difficulty Breathing</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Check for obstructions in mouth/throat</li>
                            <li>Remove visible objects carefully</li>
                            <li>Keep pet calm and upright</li>
                            <li>Get to emergency vet immediately</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Use your fingers to blindly reach into mouth</p>
                    </div>
                    
                    <div class="first-aid-card">
                        <h4>🤮 Poisoning</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Call poison control immediately</li>
                            <li>Remove access to the toxin</li>
                            <li>Save packaging/sample if safe</li>
                            <li>Follow poison control instructions</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Induce vomiting unless instructed</p>
                    </div>
                    
                    <div class="first-aid-card">
                        <h4>🔥 Burns</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Cool with lukewarm water (not ice)</li>
                            <li>Cover with clean, damp cloth</li>
                            <li>Don't apply ointments or butter</li>
                            <li>Get veterinary care immediately</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Use ice or very cold water</p>
                    </div>
                    
                    <div class="first-aid-card">
                        <h4>🦴 Fractures</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Keep pet still and calm</li>
                            <li>Support the injured area</li>
                            <li>Use a board or towel for transport</li>
                            <li>Don't try to set the bone</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Give pain medication without vet approval</p>
                    </div>
                    
                    <div class="first-aid-card">
                        <h4>⚡ Seizures</h4>
                        <p><strong>What to do:</strong></p>
                        <ul>
                            <li>Time the seizure duration</li>
                            <li>Keep pet away from hazards</li>
                            <li>Don't restrain or put hands near mouth</li>
                            <li>Call vet if seizure lasts over 2 minutes</li>
                        </ul>
                        <p><strong>⚠️ Do NOT:</strong> Put hands or objects in pet's mouth</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Poison Control -->
    <section class="section-small">
        <div class="container">
            <div class="poison-control">
                <h2 style="color: white; margin-bottom: 1rem;">☠️ Pet Poison Control</h2>
                <p style="color: white; opacity: 0.9; margin-bottom: 1rem;">24/7 Animal Poison Control Center</p>
                <div style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">ASPCA: (888) 426-4435</div>
                <p style="color: white; opacity: 0.8; font-size: 0.9rem;">Consultation fee may apply • Have pet info and suspected toxin ready</p>
            </div>
        </div>
    </section>

    <!-- Emergency Kit Checklist -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Pet Emergency Kit Checklist</h2>
                <p class="section-subtitle">Be prepared with these essential items</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div class="emergency-checklist">
                    <h3>🏥 Medical Supplies</h3>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Gauze pads and bandages</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Medical tape</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Antiseptic wipes</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Digital thermometer</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Syringes (without needles)</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Hydrogen peroxide (3%)</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Activated charcoal</span>
                    </div>
                </div>
                
                <div class="emergency-checklist">
                    <h3>🛠️ Tools & Equipment</h3>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Scissors (blunt-ended)</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Tweezers</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Flashlight with extra batteries</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Emergency blanket</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Towels</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Muzzle or restraint</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Pet carrier or crate</span>
                    </div>
                </div>
                
                <div class="emergency-checklist">
                    <h3>📋 Important Information</h3>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Emergency vet contact info</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Poison control numbers</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Pet's medical records</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Current medications list</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Pet photos for ID</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Vaccination records</span>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-checkbox"></div>
                        <span>Emergency contact numbers</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transportation Info -->
    <section class="section">
        <div class="container">
            <div class="transport-info">
                <h2 style="color: white; margin-bottom: 2rem;">🚗 Safe Emergency Transport</h2>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                    <div>
                        <h3 style="color: white;">Small Pets</h3>
                        <ul style="color: white;">
                            <li>Use a secure carrier or crate</li>
                            <li>Line with towels for comfort</li>
                            <li>Ensure adequate ventilation</li>
                            <li>Keep carrier level during transport</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 style="color: white;">Large Pets</h3>
                        <ul style="color: white;">
                            <li>Use a sturdy board or blanket</li>
                            <li>Get help lifting if needed</li>
                            <li>Secure in vehicle safely</li>
                            <li>Keep head elevated if possible</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 style="color: white;">Injured Pets</h3>
                        <ul style="color: white;">
                            <li>Move as little as possible</li>
                            <li>Support injured areas</li>
                            <li>Muzzle if necessary (not if vomiting)</li>
                            <li>Keep warm and calm</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Locations -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Emergency Care Locations</h2>
                <p class="section-subtitle">Find the nearest emergency veterinary care</p>
            </div>
            
            <div class="emergency-locations">
                <div class="location-item">
                    <div>
                        <h4>MoboVet Emergency Center</h4>
                        <p>123 Pet Care Avenue, Pet City, PC 12345<br>
                        <strong>24/7 Emergency Services</strong></p>
                    </div>
                    <div>
                        <a href="tel:555911HELP" class="btn btn-danger">Call Now</a>
                    </div>
                </div>
                
                <div class="location-item">
                    <div>
                        <h4>Pet City Animal Hospital</h4>
                        <p>456 Veterinary Blvd, Pet City, PC 12346<br>
                        Emergency hours: 6 PM - 8 AM, Weekends</p>
                    </div>
                    <div>
                        <a href="tel:5551234568" class="btn btn-outline">Call</a>
                    </div>
                </div>
                
                <div class="location-item">
                    <div>
                        <h4>Regional Veterinary Specialty Center</h4>
                        <p>789 Specialty Dr, Pet City, PC 12347<br>
                        Specialty emergency and critical care</p>
                    </div>
                    <div>
                        <a href="tel:5551234569" class="btn btn-outline">Call</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prevention Tips -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Emergency Prevention</h2>
                <p class="section-subtitle">Prevention is the best medicine</p>
            </div>
            
            <div class="prevention-tips">
                <div class="tip-grid">
                    <div class="tip-card">
                        <div class="tip-icon">🏠</div>
                        <h4>Pet-Proof Your Home</h4>
                        <p>Remove toxic plants, secure chemicals, and eliminate choking hazards throughout your home.</p>
                    </div>
                    
                    <div class="tip-card">
                        <div class="tip-icon">🎾</div>
                        <h4>Safe Exercise</h4>
                        <p>Monitor activity levels, avoid overheating, and check play areas for hazards before letting pets loose.</p>
                    </div>
                    
                    <div class="tip-card">
                        <div class="tip-icon">🍖</div>
                        <h4>Food Safety</h4>
                        <p>Keep toxic foods away from pets and maintain proper food storage to prevent poisoning incidents.</p>
                    </div>
                    
                    <div class="tip-card">
                        <div class="tip-icon">💊</div>
                        <h4>Medication Security</h4>
                        <p>Store all medications in secure, pet-proof containers and never give human medications to pets.</p>
                    </div>
                    
                    <div class="tip-card">
                        <div class="tip-icon">📋</div>
                        <h4>Regular Checkups</h4>
                        <p>Schedule routine veterinary visits to catch potential problems before they become emergencies.</p>
                    </div>
                    
                    <div class="tip-card">
                        <div class="tip-icon">🏷️</div>
                        <h4>Proper Identification</h4>
                        <p>Ensure pets have ID tags and microchips in case they get lost during an emergency situation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section text-center">
        <div class="container">
            <h2>Don't Wait in an Emergency</h2>
            <p>When your pet's life is on the line, every second counts. Our emergency team is ready 24/7.</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="tel:555911HELP" class="btn btn-danger" style="font-size: 1.2rem; padding: 1rem 2rem;">📞 Emergency: (555) 911-HELP</a>
                <a href="appointment.php" class="btn btn-primary">Schedule Regular Checkup</a>
                <a href="contact.php" class="btn btn-outline">Contact Us</a>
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
                    <h3>Emergency Contact</h3>
                    <p><strong>24/7 Emergency:</strong><br><a href="tel:555911HELP" style="color: var(--color-danger); font-weight: 600;">(555) 911-HELP</a></p>
                    <p><strong>General:</strong><br><a href="tel:5551234567">(555) 123-PETS</a></p>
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
                    <p>Email: info@mobovet.com</p>
                    <p>Emergency: emergency@mobovet.com</p>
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