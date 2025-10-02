<?php
/**
 * MoboVet Authentication Middleware
 * Protects pages that require user authentication
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthMiddleware {
    private static $publicPages = [
        'login.php',
        'signup.php',
        'forgot-password.php',
        'reset-password.php',
        'verify-email.php'
    ];
    
    public static function requireAuth() {
        $currentPage = basename($_SERVER['PHP_SELF']);
        
        // Allow access to public pages
        if (in_array($currentPage, self::$publicPages)) {
            return;
        }
        
        // Check if user is authenticated
        if (!self::isAuthenticated()) {
            // Clear any existing session data
            session_unset();
            session_destroy();
            
            // Redirect to login page
            $loginUrl = 'auth/login.php';
            
            // If we're already in a subdirectory, adjust the path
            if (strpos($_SERVER['REQUEST_URI'], '/auth/') !== false) {
                $loginUrl = 'login.php';
            } elseif (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) {
                $loginUrl = '../auth/login.php';
            } elseif (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) {
                $loginUrl = '../auth/login.php';
            }
            
            // Use JavaScript redirect to ensure it works
            echo "<script>window.location.href = '$loginUrl';</script>";
            exit();
        }
    }
    
    public static function isAuthenticated() {
        // Check session first
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && 
            isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
            return true;
        }
        
        // Check for remember me cookie
        if (isset($_COOKIE['mobovet_remember'])) {
            return self::validateRememberToken($_COOKIE['mobovet_remember']);
        }
        
        return false;
    }
    
    public static function getUserInfo() {
        if (isset($_SESSION['user_id'])) {
            return [
                'id' => $_SESSION['user_id'],
                'email' => $_SESSION['user_email'],
                'first_name' => $_SESSION['user_first_name'] ?? '',
                'last_name' => $_SESSION['user_last_name'] ?? '',
                'full_name' => trim(($_SESSION['user_first_name'] ?? '') . ' ' . ($_SESSION['user_last_name'] ?? ''))
            ];
        }
        
        return null;
    }
    
    public static function login($userData) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['user_email'] = $userData['email'];
        $_SESSION['user_first_name'] = $userData['first_name'];
        $_SESSION['user_last_name'] = $userData['last_name'];
        $_SESSION['logged_in'] = true;
        
        // Set remember me cookie if requested
        if (isset($userData['remember_me']) && $userData['remember_me']) {
            $token = self::generateRememberToken($userData['id']);
            setcookie('mobovet_remember', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        }
    }
    
    public static function logout() {
        // Clear session
        session_unset();
        session_destroy();
        
        // Clear remember me cookie
        if (isset($_COOKIE['mobovet_remember'])) {
            setcookie('mobovet_remember', '', time() - 3600, '/', '', false, true);
        }
        
        // Redirect to login page
        header('Location: auth/login.php');
        exit();
    }
    
    private static function validateRememberToken($token) {
        try {
            $decoded = json_decode(base64_decode($token), true);
            
            if (!$decoded || !isset($decoded['user_id']) || !isset($decoded['email']) || !isset($decoded['exp'])) {
                return false;
            }
            
            // Check if token is expired
            if ($decoded['exp'] < time()) {
                // Clear expired cookie
                setcookie('mobovet_remember', '', time() - 3600, '/', '', false, true);
                return false;
            }
            
            // Validate user still exists in database
            if (self::validateUserExists($decoded['user_id'], $decoded['email'])) {
                // Set session data
                $_SESSION['user_id'] = $decoded['user_id'];
                $_SESSION['user_email'] = $decoded['email'];
                $_SESSION['logged_in'] = true;
                return true;
            }
            
        } catch (Exception $e) {
            return false;
        }
        
        return false;
    }
    
    private static function validateUserExists($userId, $email) {
        try {
            $conn = new mysqli('localhost', 'root', '', 'mobovet');
            if ($conn->connect_error) {
                return false;
            }
            
            $stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE id = ? AND email = ? AND status = 'active'");
            $stmt->bind_param('is', $userId, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['user_first_name'] = $user['first_name'];
                $_SESSION['user_last_name'] = $user['last_name'];
                $conn->close();
                return true;
            }
            
            $conn->close();
            return false;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    // You need to implement this method to generate a remember token
    private static function generateRememberToken($userId) {
        // Example token generation (you should use a secure method)
        $exp = time() + (30 * 24 * 60 * 60); // 30 days expiry
        $tokenData = [
            'user_id' => $userId,
            'exp' => $exp,
            // You can add more data like email or a signature for security
        ];
        return base64_encode(json_encode($tokenData));
    }
}

// Auto-protect pages (call this at the top of protected pages)
if (!defined('SKIP_AUTH_CHECK')) {
    AuthMiddleware::requireAuth();
}
?>
