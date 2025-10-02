<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Care Resources - MoboVet Professional Veterinary Care</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .content-card {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .content-image {
            height: 200px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
            position: relative;
        }
        
        .content-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--color-white);
            color: var(--color-biscuit-tan);
            padding: 0.25rem 0.75rem;
            border-radius: var(--border-radius-sm);
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .content-info {
            padding: 1.5rem;
        }
        
        .content-category {
            font-size: 0.8rem;
            color: var(--color-biscuit-tan);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        
        .content-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--color-deep-brown);
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .content-excerpt {
            color: var(--color-text-gray);
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .content-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.875rem;
            color: var(--color-text-gray);
            margin-bottom: 1rem;
        }
        
        .author-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .author-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--color-biscuit-tan);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        
        .filter-button {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--color-biscuit-tan);
            background: transparent;
            color: var(--color-biscuit-tan);
            border-radius: var(--border-radius-md);
            cursor: pointer;
            transition: var(--transition-fast);
            font-weight: 600;
        }
        
        .filter-button.active,
        .filter-button:hover {
            background: var(--color-biscuit-tan);
            color: white;
        }
        
        .featured-section {
            background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);
            padding: 3rem 0;
            margin: 3rem 0;
            border-radius: var(--border-radius-lg);
        }
        
        .featured-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .featured-content {
                grid-template-columns: 1fr;
            }
        }
        
        .video-player {
            background: var(--color-deep-brown);
            border-radius: var(--border-radius-md);
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            cursor: pointer;
            position: relative;
        }
        
        .play-button {
            position: absolute;
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--color-deep-brown);
        }
        
        .expert-profiles {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .expert-card {
            background: var(--color-white);
            border-radius: var(--border-radius-md);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .expert-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
        }
        
        .expert-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1rem;
        }
        
        .expert-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--color-deep-brown);
            margin-bottom: 0.5rem;
        }
        
        .expert-title {
            color: var(--color-biscuit-tan);
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .search-section {
            background: var(--color-white);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-light);
            margin: 2rem 0;
        }
        
        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .search-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid var(--color-medium-gray);
            border-radius: var(--border-radius-md);
            font-size: 1rem;
        }
        
        .search-input:focus {
            border-color: var(--color-biscuit-tan);
            outline: none;
        }
        
        .search-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .search-tag {
            background: var(--color-cream);
            color: var(--color-deep-brown);
            padding: 0.25rem 0.75rem;
            border-radius: var(--border-radius-sm);
            font-size: 0.875rem;
            cursor: pointer;
            border: 1px solid transparent;
            transition: var(--transition-fast);
        }
        
        .search-tag:hover {
            background: var(--color-biscuit-tan);
            color: white;
        }
        
        .newsletter-signup {
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            color: white;
            padding: 3rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            margin: 3rem 0;
        }
        
        .newsletter-form {
            display: flex;
            gap: 1rem;
            max-width: 400px;
            margin: 2rem auto 0;
        }
        
        .newsletter-input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: var(--border-radius-md);
            font-size: 1rem;
        }
        
        .topics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .topic-card {
            background: var(--color-white);
            padding: 1.5rem;
            border-radius: var(--border-radius-md);
            text-align: center;
            box-shadow: var(--shadow-light);
            border: 2px solid transparent;
            cursor: pointer;
            transition: var(--transition-fast);
        }
        
        .topic-card:hover {
            border-color: var(--color-biscuit-tan);
            transform: translateY(-2px);
        }
        
        .topic-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .topic-title {
            font-weight: 600;
            color: var(--color-deep-brown);
            margin-bottom: 0.5rem;
        }
        
        .topic-count {
            color: var(--color-text-gray);
            font-size: 0.9rem;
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
                        <li><a href="homecare.php" class="active">Home Care</a></li>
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
                <h1>Home Care Resources</h1>
                <p class="subtitle">Expert guidance, training tips, and home remedies from veterinarians, trainers, and experienced pet parents.</p>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="section-small">
        <div class="container">
            <div class="search-section">
                <h3>Find Exactly What You Need</h3>
                <div class="search-bar">
                    <input type="text" class="search-input" placeholder="Search for grooming tips, training guides, health articles...">
                    <button class="btn btn-primary">Search</button>
                </div>
                <div class="search-tags">
                    <span class="search-tag">Grooming</span>
                    <span class="search-tag">Training</span>
                    <span class="search-tag">Nutrition</span>
                    <span class="search-tag">Behavior</span>
                    <span class="search-tag">Home Remedies</span>
                    <span class="search-tag">Exercise</span>
                    <span class="search-tag">First Aid</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Filter Tabs -->
    <section class="section-small">
        <div class="container">
            <div class="filter-tabs">
                <button class="filter-button active" onclick="filterContent('all')">All Content</button>
                <button class="filter-button" onclick="filterContent('blogs')">📝 Blogs</button>
                <button class="filter-button" onclick="filterContent('videos')">📹 Videos</button>
                <button class="filter-button" onclick="filterContent('articles')">📄 Articles</button>
                <button class="filter-button" onclick="filterContent('research')">🔬 Research</button>
            </div>
        </div>
    </section>

    <!-- Featured Content -->
    <section class="section">
        <div class="container">
            <div class="featured-section">
                <div class="featured-content">
                    <div>
                        <div class="video-player" onclick="playFeaturedVideo()">
                            🎬
                            <div class="play-button">▶</div>
                        </div>
                    </div>
                    <div>
                        <h2>Featured: Complete Guide to Pet Grooming at Home</h2>
                        <p class="content-category">Expert Video Series</p>
                        <p>Learn professional grooming techniques from our certified grooming specialists. This comprehensive 45-minute video covers everything from basic brushing to advanced techniques for different coat types.</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">Dr</div>
                                <span>Dr. Sarah Smith - Chief Veterinarian</span>
                            </div>
                            <span>•</span>
                            <span>45 min watch</span>
                        </div>
                        <button class="btn btn-primary">Watch Now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Topics Overview -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Explore Topics</h2>
                <p class="section-subtitle">Browse our comprehensive library of pet care resources</p>
            </div>
            
            <div class="topics-grid">
                <div class="topic-card" onclick="showTopic('grooming')">
                    <div class="topic-icon">✂️</div>
                    <div class="topic-title">Grooming</div>
                    <div class="topic-count">23 articles, 8 videos</div>
                </div>
                
                <div class="topic-card" onclick="showTopic('training')">
                    <div class="topic-icon">🎾</div>
                    <div class="topic-title">Training</div>
                    <div class="topic-count">31 articles, 12 videos</div>
                </div>
                
                <div class="topic-card" onclick="showTopic('nutrition')">
                    <div class="topic-icon">🥗</div>
                    <div class="topic-title">Nutrition</div>
                    <div class="topic-count">18 articles, 6 videos</div>
                </div>
                
                <div class="topic-card" onclick="showTopic('health')">
                    <div class="topic-icon">🩺</div>
                    <div class="topic-title">Health & Wellness</div>
                    <div class="topic-count">45 articles, 15 videos</div>
                </div>
                
                <div class="topic-card" onclick="showTopic('remedies')">
                    <div class="topic-icon">🌿</div>
                    <div class="topic-title">Home Remedies</div>
                    <div class="topic-count">27 articles, 9 videos</div>
                </div>
                
                <div class="topic-card" onclick="showTopic('behavior')">
                    <div class="topic-icon">🧠</div>
                    <div class="topic-title">Behavior</div>
                    <div class="topic-count">22 articles, 11 videos</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Content -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Latest Resources</h2>
                <p class="section-subtitle">Fresh content from our expert contributors</p>
            </div>
            
            <div class="content-grid">
                <!-- Blog Post -->
                <div class="content-card" data-type="blogs">
                    <div class="content-image">
                        📝
                        <div class="content-badge">Blog</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Grooming Tips</div>
                        <h3 class="content-title">5 Essential Grooming Tools Every Pet Parent Should Own</h3>
                        <p class="content-excerpt">Discover the must-have grooming tools that will keep your pet looking and feeling their best, recommended by professional groomers...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">JS</div>
                                <span>Jessica Stone - Pet Groomer</span>
                            </div>
                            <span>•</span>
                            <span>5 min read</span>
                        </div>
                        <button class="btn btn-outline">Read More</button>
                    </div>
                </div>
                
                <!-- Video Content -->
                <div class="content-card" data-type="videos">
                    <div class="content-image">
                        🎥
                        <div class="content-badge">Video</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Training</div>
                        <h3 class="content-title">Puppy Training Basics: First Week at Home</h3>
                        <p class="content-excerpt">Expert trainer walks you through the essential first steps of welcoming a new puppy, including house training and basic commands...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">MB</div>
                                <span>Mike Brown - Dog Trainer</span>
                            </div>
                            <span>•</span>
                            <span>15 min watch</span>
                        </div>
                        <button class="btn btn-outline">Watch Video</button>
                    </div>
                </div>
                
                <!-- Research Article -->
                <div class="content-card" data-type="research">
                    <div class="content-image">
                        🔬
                        <div class="content-badge">Research</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Pet Health Research</div>
                        <h3 class="content-title">Latest Findings on Pet Nutrition and Longevity</h3>
                        <p class="content-excerpt">Comprehensive review of recent studies showing the correlation between proper nutrition and increased lifespan in domestic pets...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">Dr</div>
                                <span>Dr. Emily Davis - Research</span>
                            </div>
                            <span>•</span>
                            <span>12 min read</span>
                        </div>
                        <button class="btn btn-outline">Read Study</button>
                    </div>
                </div>
                
                <!-- Article -->
                <div class="content-card" data-type="articles">
                    <div class="content-image">
                        📄
                        <div class="content-badge">Article</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Home Remedies</div>
                        <h3 class="content-title">Natural Remedies for Common Pet Ailments</h3>
                        <p class="content-excerpt">Safe, veterinarian-approved natural treatments for minor issues like upset stomach, anxiety, and skin irritations...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">Dr</div>
                                <span>Dr. James Brown - Holistic Vet</span>
                            </div>
                            <span>•</span>
                            <span>8 min read</span>
                        </div>
                        <button class="btn btn-outline">Read Article</button>
                    </div>
                </div>
                
                <!-- Pet Parent Story -->
                <div class="content-card" data-type="blogs">
                    <div class="content-image">
                        💝
                        <div class="content-badge">Pet Parent</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Pet Parent Experience</div>
                        <h3 class="content-title">My Journey with a Senior Dog: Lessons Learned</h3>
                        <p class="content-excerpt">A heartwarming story from a pet parent sharing valuable insights on caring for an aging dog, including health management and quality of life...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">LW</div>
                                <span>Linda White - Pet Parent</span>
                            </div>
                            <span>•</span>
                            <span>7 min read</span>
                        </div>
                        <button class="btn btn-outline">Read Story</button>
                    </div>
                </div>
                
                <!-- Training Video -->
                <div class="content-card" data-type="videos">
                    <div class="content-image">
                        🎯
                        <div class="content-badge">Training</div>
                    </div>
                    <div class="content-info">
                        <div class="content-category">Behavior Training</div>
                        <h3 class="content-title">Stopping Destructive Chewing in Dogs</h3>
                        <p class="content-excerpt">Professional trainer demonstrates proven techniques to redirect destructive chewing behavior into positive habits...</p>
                        <div class="content-meta">
                            <div class="author-info">
                                <div class="author-avatar">RT</div>
                                <span>Rachel Torres - Behavior Specialist</span>
                            </div>
                            <span>•</span>
                            <span>20 min watch</span>
                        </div>
                        <button class="btn btn-outline">Watch Tutorial</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Expert Contributors -->
    <section class="section" style="background: linear-gradient(135deg, var(--color-warm-cream) 0%, var(--color-cream) 100%);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Expert Contributors</h2>
                <p class="section-subtitle">Learn from the best in veterinary care, training, and pet wellness</p>
            </div>
            
            <div class="expert-profiles">
                <div class="expert-card">
                    <div class="expert-avatar">👩‍⚕️</div>
                    <div class="expert-name">Dr. Sarah Smith</div>
                    <div class="expert-title">Chief Veterinarian</div>
                    <p>15+ years experience in small animal medicine. Specializes in preventive care and pet wellness.</p>
                    <div style="margin-top: 1rem;">
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem; margin-right: 0.5rem;">32 Articles</span>
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem;">18 Videos</span>
                    </div>
                </div>
                
                <div class="expert-card">
                    <div class="expert-avatar">🎾</div>
                    <div class="expert-name">Mike Brown</div>
                    <div class="expert-title">Certified Dog Trainer</div>
                    <p>Professional dog trainer with expertise in behavioral modification and puppy training programs.</p>
                    <div style="margin-top: 1rem;">
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem; margin-right: 0.5rem;">28 Articles</span>
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem;">24 Videos</span>
                    </div>
                </div>
                
                <div class="expert-card">
                    <div class="expert-avatar">✂️</div>
                    <div class="expert-name">Jessica Stone</div>
                    <div class="expert-title">Professional Groomer</div>
                    <p>Award-winning pet groomer specializing in breed-specific grooming and coat care techniques.</p>
                    <div style="margin-top: 1rem;">
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem; margin-right: 0.5rem;">19 Articles</span>
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem;">15 Videos</span>
                    </div>
                </div>
                
                <div class="expert-card">
                    <div class="expert-avatar">🌿</div>
                    <div class="expert-name">Dr. James Brown</div>
                    <div class="expert-title">Holistic Veterinarian</div>
                    <p>Integrative veterinarian combining traditional medicine with natural healing approaches.</p>
                    <div style="margin-top: 1rem;">
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem; margin-right: 0.5rem;">25 Articles</span>
                        <span style="background: var(--color-cream); padding: 0.25rem 0.5rem; border-radius: var(--border-radius-sm); font-size: 0.8rem;">12 Videos</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Signup -->
    <section class="section-small">
        <div class="container">
            <div class="newsletter-signup">
                <h2 style="color: white;">Stay Updated with Pet Care Tips</h2>
                <p style="color: white; opacity: 0.9;">Get weekly expert advice, training tips, and home care guidance delivered to your inbox.</p>
                <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                    <button type="submit" class="btn" style="background-color: white; color: var(--color-biscuit-tan);">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section text-center">
        <div class="container">
            <h2>Need Personalized Advice?</h2>
            <p>Our expert team is always available for consultations and personalized pet care guidance.</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="appointment.php" class="btn btn-primary">Schedule Consultation</a>
                <a href="contact.php" class="btn btn-outline">Ask Our Experts</a>
                <a href="services.php" class="btn btn-outline">View All Services</a>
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
                    <h3>Resources</h3>
                    <p><a href="homecare.php">Home Care Tips</a></p>
                    <p><a href="emergency.php">Emergency Care</a></p>
                    <p><a href="essentials.php">Pet Essentials</a></p>
                    <p><a href="appointment.php">Book Appointment</a></p>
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
        function filterContent(type) {
            // Remove active class from all buttons
            document.querySelectorAll('.filter-button').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to clicked button
            event.target.classList.add('active');
            
            // Show/hide content based on filter
            const cards = document.querySelectorAll('.content-card');
            cards.forEach(card => {
                if (type === 'all' || card.dataset.type === type) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        function showTopic(topic) {
            if (window.moboVet) {
                window.moboVet.showNotification(
                    `Showing all ${topic} resources. Full content library coming soon!`,
                    'info'
                );
            } else {
                alert(`Showing all ${topic} resources. Full content library coming soon!`);
            }
        }
        
        function playFeaturedVideo() {
            if (window.moboVet) {
                window.moboVet.showNotification(
                    'Video player will be integrated with video hosting service.',
                    'info'
                );
            } else {
                alert('Video player will be integrated with video hosting service.');
            }
        }
        
        function subscribeNewsletter(event) {
            event.preventDefault();
            
            const email = event.target.querySelector('input[type="email"]').value;
            
            if (window.moboVet) {
                window.moboVet.showNotification(
                    `Thank you for subscribing! Welcome to our pet care community.`,
                    'success'
                );
            } else {
                alert(`Thank you for subscribing! Welcome to our pet care community.`);
            }
            
            event.target.reset();
        }
        
        // Add click handlers for search tags
        document.querySelectorAll('.search-tag').forEach(tag => {
            tag.addEventListener('click', function() {
                const searchInput = document.querySelector('.search-input');
                searchInput.value = this.textContent;
                
                if (window.moboVet) {
                    window.moboVet.showNotification(
                        `Searching for ${this.textContent} content...`,
                        'info'
                    );
                }
            });
        });
    </script>
</body>
</html>