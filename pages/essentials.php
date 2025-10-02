<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Essentials - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .essentials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .essential-card {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
            border: 2px solid transparent;
        }
        
        .essential-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
            border-color: var(--color-biscuit-tan);
        }
        
        .essential-icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .essential-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--color-deep-brown);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .essential-description {
            color: var(--color-text-gray);
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .essential-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--color-biscuit-tan);
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .category-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        
        .tab-button {
            padding: 1rem 2rem;
            border: 2px solid var(--color-biscuit-tan);
            background: transparent;
            color: var(--color-biscuit-tan);
            border-radius: var(--border-radius-md);
            cursor: pointer;
            transition: var(--transition-fast);
            font-weight: 600;
        }
        
        .tab-button.active,
        .tab-button:hover {
            background: var(--color-biscuit-tan);
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .pet-type-section {
            background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);
            padding: 3rem 0;
            margin: 3rem 0;
            border-radius: var(--border-radius-lg);
        }
        
        .products-showcase {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .product-card {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
        }
        
        .product-image {
            height: 200px;
            background: linear-gradient(135deg, var(--color-medium-gray) 0%, var(--color-light-gray) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--color-text-gray);
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--color-deep-brown);
            margin-bottom: 0.5rem;
        }
        
        .product-description {
            color: var(--color-text-gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--color-biscuit-tan);
            margin-bottom: 1rem;
        }
        
        .rating {
            display: flex;
            gap: 0.2rem;
            margin-bottom: 1rem;
        }
        
        .star {
            color: #ffa500;
        }
        
        .delivery-info {
            background: var(--color-cream);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            margin: 3rem 0;
            text-align: center;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .feature-item {
            text-align: center;
            padding: 1rem;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .brands-section {
            background: var(--color-white);
            padding: 3rem 0;
            margin: 3rem 0;
            text-align: center;
        }
        
        .brands-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .brand-item {
            padding: 1rem;
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-md);
            transition: var(--transition-fast);
        }
        
        .brand-item:hover {
            border-color: var(--color-biscuit-tan);
            background: var(--color-warm-cream);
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
                        <li><a href="essentials.php" class="active">Pet Essentials</a></li>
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
                <h1>Pet Essentials Store</h1>
                <p class="subtitle">Everything your pet needs for a happy, healthy life. Quality products for normal pets and exotic companions.</p>
            </div>
        </div>
    </section>

    <!-- Category Tabs -->
    <section class="section-small">
        <div class="container">
            <div class="category-tabs">
                <button class="tab-button active" onclick="showTab('normal-pets')">🐕 Normal Pets</button>
                <button class="tab-button" onclick="showTab('exotic-pets')">🦎 Exotic Pets</button>
            </div>
        </div>
    </section>

    <!-- Normal Pets Section -->
    <section class="section tab-content active" id="normal-pets">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Essential Products for Dogs & Cats</h2>
                <p class="section-subtitle">High-quality supplies for your furry family members</p>
            </div>
            
            <div class="essentials-grid">
                <!-- Cages & Carriers -->
                <div class="essential-card">
                    <div class="essential-icon">🏠</div>
                    <h3 class="essential-title">Cages & Carriers</h3>
                    <p class="essential-description">Safe, comfortable transportation and housing solutions</p>
                    <div class="essential-price">Starting at $45</div>
                    <button class="btn btn-primary" onclick="showProducts('cages-normal')">View Products</button>
                </div>
                
                <!-- Brushes & Grooming -->
                <div class="essential-card">
                    <div class="essential-icon">✂️</div>
                    <h3 class="essential-title">Brushes & Grooming</h3>
                    <p class="essential-description">Professional grooming tools for healthy coats</p>
                    <div class="essential-price">Starting at $15</div>
                    <button class="btn btn-primary" onclick="showProducts('grooming-normal')">View Products</button>
                </div>
                
                <!-- Toys -->
                <div class="essential-card">
                    <div class="essential-icon">🎾</div>
                    <h3 class="essential-title">Toys</h3>
                    <p class="essential-description">Interactive and entertaining toys for active play</p>
                    <div class="essential-price">Starting at $8</div>
                    <button class="btn btn-primary" onclick="showProducts('toys-normal')">View Products</button>
                </div>
                
                <!-- Clothes -->
                <div class="essential-card">
                    <div class="essential-icon">👕</div>
                    <h3 class="essential-title">Clothes</h3>
                    <p class="essential-description">Comfortable and stylish clothing for all seasons</p>
                    <div class="essential-price">Starting at $20</div>
                    <button class="btn btn-primary" onclick="showProducts('clothes-normal')">View Products</button>
                </div>
                
                <!-- Medications -->
                <div class="essential-card">
                    <div class="essential-icon">💊</div>
                    <h3 class="essential-title">Medications</h3>
                    <p class="essential-description">Veterinary-approved medications and supplements</p>
                    <div class="essential-price">Starting at $12</div>
                    <button class="btn btn-primary" onclick="showProducts('meds-normal')">View Products</button>
                </div>
                
                <!-- Food & Treats -->
                <div class="essential-card">
                    <div class="essential-icon">🍖</div>
                    <h3 class="essential-title">Food & Treats</h3>
                    <p class="essential-description">Premium nutrition for optimal health and wellness</p>
                    <div class="essential-price">Starting at $25</div>
                    <button class="btn btn-primary" onclick="showProducts('food-normal')">View Products</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Exotic Pets Section -->
    <section class="section tab-content" id="exotic-pets">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Specialized Products for Exotic Pets</h2>
                <p class="section-subtitle">Specialized care products for birds, reptiles, rabbits, and other exotic companions</p>
            </div>
            
            <div class="essentials-grid">
                <!-- Specialized Habitats -->
                <div class="essential-card">
                    <div class="essential-icon">🏡</div>
                    <h3 class="essential-title">Specialized Habitats</h3>
                    <p class="essential-description">Custom habitats for reptiles, birds, and small mammals</p>
                    <div class="essential-price">Starting at $85</div>
                    <button class="btn btn-primary" onclick="showProducts('habitats-exotic')">View Products</button>
                </div>
                
                <!-- Exotic Grooming -->
                <div class="essential-card">
                    <div class="essential-icon">🪶</div>
                    <h3 class="essential-title">Exotic Grooming</h3>
                    <p class="essential-description">Specialized grooming tools for feathers, scales, and fur</p>
                    <div class="essential-price">Starting at $18</div>
                    <button class="btn btn-primary" onclick="showProducts('grooming-exotic')">View Products</button>
                </div>
                
                <!-- Enrichment Toys -->
                <div class="essential-card">
                    <div class="essential-icon">🧩</div>
                    <h3 class="essential-title">Enrichment Toys</h3>
                    <p class="essential-description">Mental stimulation and enrichment for intelligent species</p>
                    <div class="essential-price">Starting at $12</div>
                    <button class="btn btn-primary" onclick="showProducts('toys-exotic')">View Products</button>
                </div>
                
                <!-- Temperature Control -->
                <div class="essential-card">
                    <div class="essential-icon">🌡️</div>
                    <h3 class="essential-title">Temperature Control</h3>
                    <p class="essential-description">Heating, cooling, and humidity control systems</p>
                    <div class="essential-price">Starting at $35</div>
                    <button class="btn btn-primary" onclick="showProducts('climate-exotic')">View Products</button>
                </div>
                
                <!-- Exotic Medications -->
                <div class="essential-card">
                    <div class="essential-icon">🩺</div>
                    <h3 class="essential-title">Exotic Medications</h3>
                    <p class="essential-description">Specialized medications for exotic pet health</p>
                    <div class="essential-price">Starting at $18</div>
                    <button class="btn btn-primary" onclick="showProducts('meds-exotic')">View Products</button>
                </div>
                
                <!-- Specialized Nutrition -->
                <div class="essential-card">
                    <div class="essential-icon">🥬</div>
                    <h3 class="essential-title">Specialized Nutrition</h3>
                    <p class="essential-description">Species-specific diets and nutritional supplements</p>
                    <div class="essential-price">Starting at $22</div>
                    <button class="btn btn-primary" onclick="showProducts('food-exotic')">View Products</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Showcase -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Hand-picked essentials recommended by our veterinary team</p>
            </div>
            
            <div class="products-showcase">
                <div class="product-card">
                    <div class="product-image">🏠</div>
                    <div class="product-info">
                        <div class="product-name">Premium Dog Crate</div>
                        <div class="product-description">Heavy-duty steel construction with comfortable padding</div>
                        <div class="rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span>(127 reviews)</span>
                        </div>
                        <div class="product-price">$89.99</div>
                        <button class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">✂️</div>
                    <div class="product-info">
                        <div class="product-name">Professional Grooming Kit</div>
                        <div class="product-description">Complete grooming set with brushes, clippers, and scissors</div>
                        <div class="rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span>(89 reviews)</span>
                        </div>
                        <div class="product-price">$45.99</div>
                        <button class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">🍖</div>
                    <div class="product-info">
                        <div class="product-name">Premium Dog Food</div>
                        <div class="product-description">High-quality protein with essential vitamins and minerals</div>
                        <div class="rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span>(203 reviews)</span>
                        </div>
                        <div class="product-price">$32.99</div>
                        <button class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">🦎</div>
                    <div class="product-info">
                        <div class="product-name">Reptile Habitat Kit</div>
                        <div class="product-description">Complete setup with heating, lighting, and substrate</div>
                        <div class="rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span>(67 reviews)</span>
                        </div>
                        <div class="product-price">$124.99</div>
                        <button class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Store Features -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Choose MoboVet Essentials?</h2>
                <p class="section-subtitle">We're more than just a pet store - we're your veterinary partners</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">🩺</div>
                    <h4>Vet Approved</h4>
                    <p>All products recommended by our veterinary professionals</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">🚚</div>
                    <h4>Fast Delivery</h4>
                    <p>Same-day delivery available for local customers</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">💰</div>
                    <h4>Best Prices</h4>
                    <p>Competitive pricing with price-match guarantee</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">🔄</div>
                    <h4>Easy Returns</h4>
                    <p>30-day return policy on all unused products</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">📞</div>
                    <h4>Expert Support</h4>
                    <p>Free consultation on product selection</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">⭐</div>
                    <h4>Quality Guaranteed</h4>
                    <p>Only premium brands and tested products</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Delivery Information -->
    <section class="section-small">
        <div class="container">
            <div class="delivery-info">
                <h2>🚚 Delivery & Pickup Options</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; text-align: left;">
                    <div>
                        <h4>📦 Standard Delivery</h4>
                        <p>• Free delivery on orders over $50<br>
                        • 2-3 business days<br>
                        • $5.99 delivery fee under $50</p>
                    </div>
                    
                    <div>
                        <h4>⚡ Same-Day Delivery</h4>
                        <p>• Available within 10-mile radius<br>
                        • Order by 2 PM for same-day<br>
                        • $12.99 delivery fee</p>
                    </div>
                    
                    <div>
                        <h4>🏪 In-Store Pickup</h4>
                        <p>• Free pickup at our clinic<br>
                        • Ready in 2 hours<br>
                        • No minimum order required</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Brands -->
    <section class="brands-section">
        <div class="container">
            <h2>Trusted Brands We Carry</h2>
            <p>We partner with the most reputable pet product manufacturers</p>
            
            <div class="brands-grid">
                <div class="brand-item">
                    <h4>Royal Canin</h4>
                    <p>Premium pet nutrition</p>
                </div>
                
                <div class="brand-item">
                    <h4>Hill's Science Diet</h4>
                    <p>Veterinary-recommended food</p>
                </div>
                
                <div class="brand-item">
                    <h4>Kong</h4>
                    <p>Durable toys & treats</p>
                </div>
                
                <div class="brand-item">
                    <h4>FURminator</h4>
                    <p>Professional grooming tools</p>
                </div>
                
                <div class="brand-item">
                    <h4>Petmate</h4>
                    <p>Carriers & crates</p>
                </div>
                
                <div class="brand-item">
                    <h4>Exo Terra</h4>
                    <p>Reptile & exotic supplies</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section text-center">
        <div class="container">
            <h2>Ready to Shop for Your Pet?</h2>
            <p>Browse our complete catalog or visit us in-store for personalized recommendations.</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="#" class="btn btn-primary">Browse All Products</a>
                <a href="appointment.php" class="btn btn-outline">Schedule Consultation</a>
                <a href="contact.php" class="btn btn-outline">Visit Our Store</a>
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
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        function showProducts(category) {
            // This function would show a modal or redirect to product listing
            if (window.moboVet) {
                window.moboVet.showNotification(
                    `Showing ${category.replace('-', ' ')} products. Full catalog coming soon!`,
                    'info'
                );
            } else {
                alert(`Showing ${category.replace('-', ' ')} products. Full catalog coming soon!`);
            }
        }
    </script>
</body>
</html>