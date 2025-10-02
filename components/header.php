<?php
/**
 * MoboVet Header Component
 * Reusable header for all pages
 */

function renderHeader($pageTitle = 'MoboVet - Professional Veterinary Care', $currentPage = 'home') {
    $user = getCurrentUser();
    $isLoggedIn = isAuthenticated();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($pageTitle); ?></title>
        <meta name="description" content="MoboVet provides comprehensive veterinary care with modern technology, professional services, and compassionate treatment for your beloved pets.">
        
        <!-- External Stylesheets -->
        <link rel="stylesheet" href="<?php echo getAssetPath('styling/main.css'); ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="<?php echo getAssetPath('assets/favicon.ico'); ?>">
        
        <!-- CSRF Token for forms -->
        <meta name="csrf-token" content="<?php echo generateCSRFToken(); ?>">
    </head>
    <body>
        <!-- Header -->
        <header class="main-header">
            <div class="container">
                <div class="header-content">
                    <div class="logo">
                        <a href="<?php echo getBasePath(); ?>index.php">Mobo<span>Vet</span></a>
                    </div>
                    
                    <nav class="main-nav">
                        <ul class="nav-links">
                            <li><a href="<?php echo getBasePath(); ?>index.php" <?php echo $currentPage === 'home' ? 'class="active"' : ''; ?>>Home</a></li>
                            <li><a href="<?php echo getBasePath(); ?>index.php#services" <?php echo $currentPage === 'services' ? 'class="active"' : ''; ?>>Services</a></li>
                            <li><a href="<?php echo getBasePath(); ?>index.php#about" <?php echo $currentPage === 'about' ? 'class="active"' : ''; ?>>About</a></li>
                            <li><a href="<?php echo getBasePath(); ?>index.php#contact" <?php echo $currentPage === 'contact' ? 'class="active"' : ''; ?>>Contact</a></li>
                            
                            <?php if ($isLoggedIn): ?>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle">Hello, <?php echo htmlspecialchars($user['name']); ?> ▼</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="<?php echo getBasePath(); ?>pages/client-portal.php">Dashboard</a></li>
                                        <li><a href="<?php echo getBasePath(); ?>pages/profile.php">My Profile</a></li>
                                        <li><a href="<?php echo getBasePath(); ?>pages/appointments.php">My Appointments</a></li>
                                        <li><a href="<?php echo getBasePath(); ?>pages/billing.php">Billing</a></li>
                                        <li class="divider"></li>
                                        <li><a href="<?php echo getBasePath(); ?>pages/logout.php">Logout</a></li>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li><a href="<?php echo getBasePath(); ?>pages/client-portal.php" class="btn btn-primary">Client Portal</a></li>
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
    <?php
}

function renderFooter() {
    ?>
        <!-- Footer -->
        <footer class="main-footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-section">
                        <h3>MoboVet</h3>
                        <p>Providing compassionate, professional veterinary care with modern technology and traditional healing.</p>
                        <div class="social-links">
                            <a href="#" aria-label="Facebook">📘</a>
                            <a href="#" aria-label="Twitter">🐦</a>
                            <a href="#" aria-label="Instagram">📷</a>
                            <a href="#" aria-label="LinkedIn">💼</a>
                        </div>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo getBasePath(); ?>index.php">Home</a></li>
                            <li><a href="<?php echo getBasePath(); ?>index.php#services">Services</a></li>
                            <li><a href="<?php echo getBasePath(); ?>index.php#about">About</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/client-portal.php">Client Portal</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/careers.php">Careers</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Services</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo getBasePath(); ?>pages/emergency-care.php">Emergency Care</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/preventive-care.php">Preventive Medicine</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/surgery.php">Surgery Services</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/dental-care.php">Dental Care</a></li>
                            <li><a href="<?php echo getBasePath(); ?>pages/diagnostics.php">Diagnostics</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Contact Info</h3>
                        <div class="contact-info">
                            <p>📍 123 Pet Care Avenue<br>Pet City, PC 12345</p>
                            <p>📞 Phone: <a href="tel:5551234567">(555) 123-PETS</a></p>
                            <p>🚨 Emergency: <a href="tel:555911HELP">(555) 911-HELP</a></p>
                            <p>✉️ Email: <a href="mailto:info@mobovet.com">info@mobovet.com</a></p>
                        </div>
                        
                        <div class="business-hours">
                            <strong>Business Hours:</strong><br>
                            Mon-Fri: 8AM-8PM<br>
                            Sat: 9AM-6PM<br>
                            Sun: 10AM-4PM<br>
                            <span style="color: var(--color-biscuit-tan);">Emergency: 24/7</span>
                        </div>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> MoboVet. All rights reserved. | 
                       <a href="<?php echo getBasePath(); ?>pages/privacy-policy.php">Privacy Policy</a> | 
                       <a href="<?php echo getBasePath(); ?>pages/terms-of-service.php">Terms of Service</a> |
                       <a href="<?php echo getBasePath(); ?>pages/accessibility.php">Accessibility</a>
                    </p>
                </div>
            </div>
        </footer>

        <!-- JavaScript -->
        <script src="<?php echo getAssetPath('js/main.js'); ?>"></script>
        
        <!-- Additional page-specific scripts can be added here -->
        <?php if (isset($additionalScripts)): ?>
            <?php foreach ($additionalScripts as $script): ?>
                <script src="<?php echo getAssetPath($script); ?>"></script>
            <?php endforeach; ?>
        <?php endif; ?>
    </body>
    </html>
    <?php
}

// Helper functions for paths
function getBasePath() {
    // Determine if we're in a subdirectory
    $scriptPath = $_SERVER['SCRIPT_NAME'];
    $pathParts = explode('/', $scriptPath);
    
    // If we're in pages/ or api/ directory, go up one level
    if (in_array('pages', $pathParts) || in_array('api', $pathParts)) {
        return '../';
    }
    
    return './';
}

function getAssetPath($asset) {
    return getBasePath() . $asset;
}

// Notification component
function renderNotification($message, $type = 'info', $dismissible = true) {
    $iconMap = [
        'success' => '✅',
        'error' => '❌',
        'warning' => '⚠️',
        'info' => 'ℹ️'
    ];
    
    $icon = $iconMap[$type] ?? $iconMap['info'];
    ?>
    <div class="notification notification-<?php echo $type; ?>" <?php echo $dismissible ? 'data-dismissible="true"' : ''; ?>>
        <div class="notification-content">
            <span class="notification-icon"><?php echo $icon; ?></span>
            <span class="notification-message"><?php echo htmlspecialchars($message); ?></span>
            <?php if ($dismissible): ?>
                <button class="notification-close" onclick="this.parentElement.parentElement.remove()">&times;</button>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

// Breadcrumb component
function renderBreadcrumb($items) {
    if (empty($items)) return;
    ?>
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol class="breadcrumb-list">
            <?php foreach ($items as $index => $item): ?>
                <li class="breadcrumb-item <?php echo $index === count($items) - 1 ? 'active' : ''; ?>">
                    <?php if ($index === count($items) - 1): ?>
                        <span><?php echo htmlspecialchars($item['label']); ?></span>
                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($item['url']); ?>"><?php echo htmlspecialchars($item['label']); ?></a>
                    <?php endif; ?>
                </li>
                <?php if ($index < count($items) - 1): ?>
                    <li class="breadcrumb-separator">›</li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </nav>
    <?php
}

// Loading spinner component
function renderLoadingSpinner($text = 'Loading...') {
    ?>
    <div class="loading-spinner">
        <div class="spinner"></div>
        <span class="loading-text"><?php echo htmlspecialchars($text); ?></span>
    </div>
    <?php
}

// Card component
function renderCard($title, $content, $actions = [], $headerClass = '', $bodyClass = '') {
    ?>
    <div class="card">
        <?php if ($title): ?>
            <div class="card-header <?php echo $headerClass; ?>">
                <h3 class="card-title"><?php echo htmlspecialchars($title); ?></h3>
            </div>
        <?php endif; ?>
        
        <div class="card-body <?php echo $bodyClass; ?>">
            <?php echo $content; ?>
        </div>
        
        <?php if (!empty($actions)): ?>
            <div class="card-footer">
                <div class="card-actions">
                    <?php foreach ($actions as $action): ?>
                        <?php if ($action['type'] === 'button'): ?>
                            <button class="btn <?php echo $action['class'] ?? 'btn-primary'; ?>" 
                                    <?php echo isset($action['onclick']) ? 'onclick="' . htmlspecialchars($action['onclick']) . '"' : ''; ?>>
                                <?php echo htmlspecialchars($action['label']); ?>
                            </button>
                        <?php elseif ($action['type'] === 'link'): ?>
                            <a href="<?php echo htmlspecialchars($action['url']); ?>" 
                               class="btn <?php echo $action['class'] ?? 'btn-outline'; ?>">
                                <?php echo htmlspecialchars($action['label']); ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

// Form field components
function renderFormField($type, $name, $label, $value = '', $options = []) {
    $required = $options['required'] ?? false;
    $placeholder = $options['placeholder'] ?? '';
    $validation = $options['validation'] ?? '';
    $helpText = $options['help'] ?? '';
    $class = $options['class'] ?? '';
    ?>
    <div class="form-group">
        <label for="<?php echo htmlspecialchars($name); ?>" class="form-label">
            <?php echo htmlspecialchars($label); ?>
            <?php if ($required): ?><span class="required">*</span><?php endif; ?>
        </label>
        
        <?php if ($type === 'textarea'): ?>
            <textarea 
                id="<?php echo htmlspecialchars($name); ?>"
                name="<?php echo htmlspecialchars($name); ?>"
                class="form-control <?php echo $class; ?>"
                placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                <?php echo $required ? 'required' : ''; ?>
                <?php echo $validation ? 'data-validate="' . htmlspecialchars($validation) . '"' : ''; ?>
                rows="<?php echo $options['rows'] ?? 3; ?>"
            ><?php echo htmlspecialchars($value); ?></textarea>
        <?php elseif ($type === 'select'): ?>
            <select 
                id="<?php echo htmlspecialchars($name); ?>"
                name="<?php echo htmlspecialchars($name); ?>"
                class="form-control <?php echo $class; ?>"
                <?php echo $required ? 'required' : ''; ?>
                <?php echo $validation ? 'data-validate="' . htmlspecialchars($validation) . '"' : ''; ?>
            >
                <?php if ($placeholder): ?>
                    <option value=""><?php echo htmlspecialchars($placeholder); ?></option>
                <?php endif; ?>
                <?php foreach ($options['options'] ?? [] as $optValue => $optLabel): ?>
                    <option value="<?php echo htmlspecialchars($optValue); ?>" 
                            <?php echo $value == $optValue ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($optLabel); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input 
                type="<?php echo htmlspecialchars($type); ?>"
                id="<?php echo htmlspecialchars($name); ?>"
                name="<?php echo htmlspecialchars($name); ?>"
                class="form-control <?php echo $class; ?>"
                value="<?php echo htmlspecialchars($value); ?>"
                placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                <?php echo $required ? 'required' : ''; ?>
                <?php echo $validation ? 'data-validate="' . htmlspecialchars($validation) . '"' : ''; ?>
                <?php if (isset($options['min'])): ?>min="<?php echo htmlspecialchars($options['min']); ?>"<?php endif; ?>
                <?php if (isset($options['max'])): ?>max="<?php echo htmlspecialchars($options['max']); ?>"<?php endif; ?>
                <?php if (isset($options['step'])): ?>step="<?php echo htmlspecialchars($options['step']); ?>"<?php endif; ?>
            >
        <?php endif; ?>
        
        <?php if ($helpText): ?>
            <small class="form-help"><?php echo htmlspecialchars($helpText); ?></small>
        <?php endif; ?>
    </div>
    <?php
}

// Status badge component
function renderStatusBadge($status, $text = null) {
    $badgeClasses = [
        'scheduled' => 'badge-info',
        'confirmed' => 'badge-info',
        'completed' => 'badge-success',
        'cancelled' => 'badge-danger',
        'no_show' => 'badge-warning',
        'active' => 'badge-success',
        'inactive' => 'badge-danger',
        'pending' => 'badge-warning',
        'approved' => 'badge-success',
        'rejected' => 'badge-danger'
    ];
    
    $badgeClass = $badgeClasses[strtolower($status)] ?? 'badge-info';
    $displayText = $text ?? ucfirst(str_replace('_', ' ', $status));
    ?>
    <span class="badge <?php echo $badgeClass; ?>">
        <?php echo htmlspecialchars($displayText); ?>
    </span>
    <?php
}
?>