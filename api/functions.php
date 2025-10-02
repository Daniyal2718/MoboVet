<?php
/**
 * MoboVet - Common PHP Functions
 * Shared functionality across the veterinary website
 */

// Database configuration (update with your actual database settings)
define('DB_HOST', 'localhost');
define('DB_NAME', 'mobovet');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Database connection function
 */
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number
 */
function isValidPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) >= 10;
}

/**
 * Generate secure random password
 */
function generateSecurePassword($length = 12) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $password;
}

/**
 * Hash password securely
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Send email notification
 */
function sendEmail($to, $subject, $message, $from = 'noreply@mobovet.com') {
    $headers = [
        'From' => $from,
        'Reply-To' => $from,
        'Content-Type' => 'text/html; charset=UTF-8',
        'X-Mailer' => 'PHP/' . phpversion()
    ];
    
    $headerString = '';
    foreach ($headers as $key => $value) {
        $headerString .= $key . ': ' . $value . "\r\n";
    }
    
    return mail($to, $subject, $message, $headerString);
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'M j, Y') {
    return date($format, strtotime($date));
}

/**
 * Format time for display
 */
function formatTime($time, $format = 'g:i A') {
    return date($format, strtotime($time));
}

/**
 * Calculate age from birthdate
 */
function calculateAge($birthdate) {
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    $age = $birth->diff($today);
    
    if ($age->y > 0) {
        return $age->y . ' year' . ($age->y > 1 ? 's' : '') . ' old';
    } elseif ($age->m > 0) {
        return $age->m . ' month' . ($age->m > 1 ? 's' : '') . ' old';
    } else {
        return $age->d . ' day' . ($age->d > 1 ? 's' : '') . ' old';
    }
}

/**
 * Get appointment status badge class
 */
function getStatusBadgeClass($status) {
    switch (strtolower($status)) {
        case 'scheduled':
        case 'confirmed':
            return 'badge-info';
        case 'completed':
            return 'badge-success';
        case 'cancelled':
            return 'badge-danger';
        case 'no-show':
            return 'badge-warning';
        default:
            return 'badge-info';
    }
}

/**
 * Generate appointment reference number
 */
function generateAppointmentReference() {
    return 'APT-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

/**
 * Log activity for auditing
 */
function logActivity($userId, $action, $details = '') {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR']]);
    } catch (PDOException $e) {
        error_log("Activity logging failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if user is authenticated
 */
function isAuthenticated() {
    return isset($_SESSION['client_logged_in']) && $_SESSION['client_logged_in'] === true;
}

/**
 * Require authentication (redirect if not logged in)
 */
function requireAuth($redirectUrl = 'client-portal.php') {
    if (!isAuthenticated()) {
        header('Location: ' . $redirectUrl);
        exit;
    }
}

/**
 * Get current user information
 */
function getCurrentUser() {
    if (!isAuthenticated()) return false;
    
    return [
        'id' => $_SESSION['client_id'] ?? null,
        'name' => $_SESSION['client_name'] ?? 'Guest',
        'email' => $_SESSION['client_email'] ?? '',
    ];
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'USD') {
    return '$' . number_format($amount, 2);
}

/**
 * Generate pagination
 */
function generatePagination($currentPage, $totalPages, $baseUrl) {
    $pagination = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $pagination .= '<a href="' . $baseUrl . '?page=' . ($currentPage - 1) . '" class="btn btn-outline">← Previous</a>';
    }
    
    // Page numbers
    for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++) {
        $activeClass = ($i == $currentPage) ? 'btn-primary' : 'btn-outline';
        $pagination .= '<a href="' . $baseUrl . '?page=' . $i . '" class="btn ' . $activeClass . '">' . $i . '</a>';
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $pagination .= '<a href="' . $baseUrl . '?page=' . ($currentPage + 1) . '" class="btn btn-outline">Next →</a>';
    }
    
    $pagination .= '</div>';
    return $pagination;
}

/**
 * Upload file with validation
 */
function uploadFile($file, $uploadDir = 'uploads/', $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf']) {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'error' => 'Invalid file parameters'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload failed'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        return ['success' => false, 'error' => 'File too large (max 5MB)'];
    }
    
    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension'] ?? '');
    
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'error' => 'File type not allowed'];
    }
    
    $filename = uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    } else {
        return ['success' => false, 'error' => 'Failed to save file'];
    }
}

/**
 * Send SMS notification (placeholder - integrate with SMS service)
 */
function sendSMS($to, $message) {
    // Integrate with SMS service like Twilio, AWS SNS, etc.
    // For now, just log the message
    error_log("SMS to {$to}: {$message}");
    return true;
}

/**
 * Get available appointment slots
 */
function getAvailableSlots($date, $doctorId = null) {
    // This would typically query your database for available slots
    // For demo purposes, return some sample slots
    $slots = [
        '09:00' => 'Available',
        '09:30' => 'Available',
        '10:00' => 'Booked',
        '10:30' => 'Available',
        '11:00' => 'Available',
        '14:00' => 'Available',
        '14:30' => 'Booked',
        '15:00' => 'Available',
        '15:30' => 'Available',
        '16:00' => 'Available'
    ];
    
    return array_filter($slots, function($status) {
        return $status === 'Available';
    });
}

/**
 * Create appointment
 */
function createAppointment($petId, $date, $time, $type, $notes = '') {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $reference = generateAppointmentReference();
        
        $stmt = $pdo->prepare("
            INSERT INTO appointments (pet_id, appointment_date, appointment_time, type, notes, reference_number, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'scheduled', NOW())
        ");
        
        $result = $stmt->execute([$petId, $date, $time, $type, $notes, $reference]);
        
        if ($result) {
            $appointmentId = $pdo->lastInsertId();
            
            // Log the appointment creation
            logActivity($_SESSION['client_id'] ?? 0, 'appointment_created', "Appointment {$reference} created");
            
            return [
                'success' => true,
                'appointment_id' => $appointmentId,
                'reference' => $reference
            ];
        }
        
        return ['success' => false, 'error' => 'Failed to create appointment'];
        
    } catch (PDOException $e) {
        error_log("Appointment creation failed: " . $e->getMessage());
        return ['success' => false, 'error' => 'Database error'];
    }
}

/**
 * Get pet information
 */
function getPetInfo($petId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ? AND owner_id = ?");
        $stmt->execute([$petId, $_SESSION['client_id'] ?? 0]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Pet info retrieval failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Error handler for production
 */
function handleError($errno, $errstr, $errfile, $errline) {
    error_log("Error: [{$errno}] {$errstr} in {$errfile} on line {$errline}");
    
    // In production, show generic error message
    if (!defined('DEBUG_MODE') || !DEBUG_MODE) {
        echo "An error occurred. Please try again later.";
        exit;
    }
}

// Set custom error handler
set_error_handler('handleError');

/**
 * Start session if not already started
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Auto-start session
startSession();

/**
 * CSRF Protection
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function getCSRFField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Rate limiting
 */
function checkRateLimit($action, $limit = 5, $timeWindow = 300) { // 5 attempts per 5 minutes
    $key = $action . '_' . $_SERVER['REMOTE_ADDR'];
    
    if (!isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key] = ['count' => 0, 'time' => time()];
    }
    
    $rateData = $_SESSION['rate_limit'][$key];
    
    if (time() - $rateData['time'] > $timeWindow) {
        // Reset counter if time window has passed
        $_SESSION['rate_limit'][$key] = ['count' => 1, 'time' => time()];
        return true;
    }
    
    if ($rateData['count'] >= $limit) {
        return false; // Rate limit exceeded
    }
    
    $_SESSION['rate_limit'][$key]['count']++;
    return true;
}

/**
 * Convert string to URL-friendly slug
 */
function createSlug($string) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
}
?>