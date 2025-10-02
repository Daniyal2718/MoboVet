<?php
/**
 * MoboVet Token Verification API
 * Verifies JWT tokens
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../../database/database.php';
require_once '../config/jwt.php';

class VerifyAPI {
    private $db;
    private $jwt;
    
    public function __construct() {
        $this->db = new Database();
        $this->jwt = new JWTHandler();
    }
    
    public function verify() {
        try {
            // Get authorization header
            $headers = getallheaders();
            $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
            
            if (empty($authHeader) || !preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
                throw new Exception('Authorization token required');
            }
            
            $token = $matches[1];
            
            // Verify JWT token
            $payload = $this->jwt->verifyToken($token);
            
            if (!$payload) {
                throw new Exception('Invalid or expired token');
            }
            
            // Get user data
            $user = $this->getUserById($payload['user_id']);
            
            if (!$user) {
                throw new Exception('User not found');
            }
            
            if ($user['status'] !== 'active') {
                throw new Exception('Account is not active');
            }
            
            // Remove sensitive data
            unset($user['password']);
            unset($user['reset_token']);
            unset($user['email_verification_token']);
            
            echo json_encode([
                'success' => true,
                'user' => $user
            ]);
            
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    private function getUserById($userId) {
        $conn = $this->db->getConnection();
        
        $stmt = $conn->prepare("
            SELECT id, email, first_name, last_name, phone, status, 
                   email_verified, created_at, last_login 
            FROM users 
            WHERE id = ? AND deleted_at IS NULL
        ");
        
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }
}

// Handle the request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $api = new VerifyAPI();
    $api->verify();
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>