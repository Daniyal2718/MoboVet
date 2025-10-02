<?php
/**
 * MoboVet Logout API
 * Handles user logout and session cleanup
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

session_start();

class LogoutAPI {
    public function logout() {
        try {
            // Clear PHP session
            session_unset();
            session_destroy();
            
            // Clear cookies
            if (isset($_COOKIE['mobovet_token'])) {
                setcookie('mobovet_token', '', time() - 3600, '/', '', false, true);
            }
            
            // Clear any other session cookies
            $sessionName = session_name();
            if (isset($_COOKIE[$sessionName])) {
                setcookie($sessionName, '', time() - 3600, '/');
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Logout failed: ' . $e->getMessage()
            ]);
        }
    }
}

// Handle the request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $api = new LogoutAPI();
    $api->logout();
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>