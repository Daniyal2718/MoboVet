<?php
session_start();

// Simple authentication check (in a real app, you'd use a proper authentication system)
$isLoggedIn = isset($_SESSION['client_logged_in']) && $_SESSION['client_logged_in'];

if (!$isLoggedIn && !isset($_POST['login'])) {
    // Show login form
    include_once 'login-form.php';
    exit;
}

if (isset($_POST['login'])) {
    // Simple login logic (in production, use proper password hashing and database)
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Demo credentials (replace with real authentication)
    if ($email === 'demo@mobovet.com' && $password === 'demo123') {
        $_SESSION['client_logged_in'] = true;
        $_SESSION['client_name'] = 'John Smith';
        $_SESSION['client_email'] = $email;
        header('Location: client-portal.php');
        exit;
    } else {
        $error = 'Invalid credentials. Use demo@mobovet.com / demo123';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal - MoboVet</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .pet-card {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-warm-cream) 100%);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
            transition: var(--transition-medium);
        }
        
        .pet-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
        }
        
        .pet-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .pet-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .appointment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            margin-bottom: 0.5rem;
            background-color: var(--color-white);
            border-radius: var(--border-radius-sm);
            border-left: 4px solid var(--color-biscuit-tan);
        }
        
        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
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
                        <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <section class="section" style="padding-top: 120px;">
        <div class="container">
            <div class="section-header">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['client_name'] ?? 'Client'); ?>!</h1>
                <p class="section-subtitle">Manage your pets' health records, appointments, and more from your personal dashboard.</p>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="btn btn-primary btn-appointment">Book New Appointment</button>
                <button class="btn btn-outline" onclick="location.href='medical-records.php'">View All Records</button>
                <button class="btn btn-outline" onclick="location.href='prescriptions.php'">Prescriptions</button>
                <button class="btn btn-outline" onclick="location.href='billing.php'">Billing</button>
            </div>

            <!-- Pet Dashboard -->
            <div class="dashboard-grid">
                <!-- Pet 1 -->
                <div class="pet-card">
                    <div class="pet-header">
                        <div class="pet-avatar">🐕</div>
                        <div>
                            <h3 style="margin: 0;">Buddy</h3>
                            <p style="margin: 0; color: var(--color-text-gray);">Golden Retriever • 3 years old</p>
                            <span class="badge badge-success">Healthy</span>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <strong>Last Visit:</strong> September 15, 2025<br>
                        <strong>Next Appointment:</strong> October 15, 2025<br>
                        <strong>Vaccinations:</strong> Up to date
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="pet-profile.php?pet=buddy" class="btn btn-outline" style="flex: 1; text-align: center;">View Profile</a>
                        <button class="btn btn-primary btn-appointment" data-pet="Buddy" style="flex: 1;">Book Visit</button>
                    </div>
                </div>

                <!-- Pet 2 -->
                <div class="pet-card">
                    <div class="pet-header">
                        <div class="pet-avatar">🐱</div>
                        <div>
                            <h3 style="margin: 0;">Whiskers</h3>
                            <p style="margin: 0; color: var(--color-text-gray);">Maine Coon • 5 years old</p>
                            <span class="badge badge-warning">Check-up Due</span>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <strong>Last Visit:</strong> June 20, 2025<br>
                        <strong>Next Appointment:</strong> Not scheduled<br>
                        <strong>Vaccinations:</strong> Due in 2 weeks
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="pet-profile.php?pet=whiskers" class="btn btn-outline" style="flex: 1; text-align: center;">View Profile</a>
                        <button class="btn btn-primary btn-appointment" data-pet="Whiskers" style="flex: 1;">Book Visit</button>
                    </div>
                </div>

                <!-- Pet 3 -->
                <div class="pet-card">
                    <div class="pet-header">
                        <div class="pet-avatar">🐰</div>
                        <div>
                            <h3 style="margin: 0;">Snowball</h3>
                            <p style="margin: 0; color: var(--color-text-gray);">Holland Lop • 2 years old</p>
                            <span class="badge badge-success">Healthy</span>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <strong>Last Visit:</strong> August 10, 2025<br>
                        <strong>Next Appointment:</strong> November 10, 2025<br>
                        <strong>Vaccinations:</strong> Up to date
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="pet-profile.php?pet=snowball" class="btn btn-outline" style="flex: 1; text-align: center;">View Profile</a>
                        <button class="btn btn-primary btn-appointment" data-pet="Snowball" style="flex: 1;">Book Visit</button>
                    </div>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 style="margin: 0;">Recent Appointments</h3>
                </div>
                <div class="card-body">
                    <div class="appointment-item">
                        <div>
                            <strong>Buddy - Annual Check-up</strong><br>
                            <small>Dr. Sarah Johnson • September 15, 2025</small>
                        </div>
                        <span class="badge badge-success">Completed</span>
                    </div>
                    
                    <div class="appointment-item">
                        <div>
                            <strong>Whiskers - Dental Cleaning</strong><br>
                            <small>Dr. Michael Chen • June 20, 2025</small>
                        </div>
                        <span class="badge badge-success">Completed</span>
                    </div>
                    
                    <div class="appointment-item">
                        <div>
                            <strong>Snowball - Routine Check-up</strong><br>
                            <small>Dr. Emily Davis • August 10, 2025</small>
                        </div>
                        <span class="badge badge-success">Completed</span>
                    </div>
                </div>
            </div>

            <!-- Reminders -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 style="margin: 0;">Important Reminders</h3>
                </div>
                <div class="card-body">
                    <div class="appointment-item" style="border-left-color: var(--color-warning);">
                        <div>
                            <strong>Whiskers - Vaccination Due</strong><br>
                            <small>Annual vaccinations due in 2 weeks</small>
                        </div>
                        <button class="btn btn-primary btn-appointment" data-pet="Whiskers">Schedule</button>
                    </div>
                    
                    <div class="appointment-item" style="border-left-color: var(--color-info);">
                        <div>
                            <strong>Buddy - Heartworm Prevention</strong><br>
                            <small>Monthly heartworm medication due October 1st</small>
                        </div>
                        <button class="btn btn-outline">Mark as Given</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../js/main.js"></script>
</body>
</html>

<?php
// Login form template
function renderLoginForm($error = '') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Client Login - MoboVet</title>
        <link rel="stylesheet" href="../styling/main.css">
    </head>
    <body>
        <header class="main-header">
            <div class="container">
                <div class="header-content">
                    <div class="logo">
                        <a href="../index.php">Mobo<span>Vet</span></a>
                    </div>
                </div>
            </div>
        </header>

        <section class="section" style="padding-top: 120px;">
            <div class="container">
                <div class="card" style="max-width: 400px; margin: 0 auto;">
                    <div class="card-header text-center">
                        <h2>Client Portal Login</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div style="background-color: var(--color-danger); color: white; padding: 1rem; border-radius: var(--border-radius-sm); margin-bottom: 1rem;">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" data-validate="required|email" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" data-validate="required" required>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Login</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p><small>Demo credentials: demo@mobovet.com / demo123</small></p>
                            <a href="forgot-password.php">Forgot Password?</a> | 
                            <a href="register.php">Create Account</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script src="../js/main.js"></script>
    </body>
    </html>
    <?php
}
?>