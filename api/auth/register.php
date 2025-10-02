<?php
/**
 * MoboVet Registration API
 * Handles user registration
 */

session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mobovet";

class RegisterAPI {
    private $conn;
    
    public function __construct() {
        global $servername, $username, $password, $dbname;
        
        try {
            // First connect without selecting database
            $this->conn = new mysqli($servername, $username, $password);
            
            if ($this->conn->connect_error) {
                throw new Exception("Database connection failed: " . $this->conn->connect_error);
            }
            
            // Create database if it doesn't exist
            $this->conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
            $this->conn->select_db($dbname);
            
            // Create tables if they don't exist
            $this->createTables();
            
        } catch (Exception $e) {
            throw new Exception("Database initialization error: " . $e->getMessage());
        }
    }
    
    private function createTables() {
        // Create users table
        $usersTable = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20) NOT NULL,
            password VARCHAR(255) NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        if (!$this->conn->query($usersTable)) {
            throw new Exception("Failed to create users table: " . $this->conn->error);
        }
        
        // Create default admin user if no users exist
        $result = $this->conn->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            
            if ($row['count'] == 0) {
                $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
                $stmt = $this->conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param('sssss', $fname, $lname, $email, $phone, $adminPassword);
                    
                    $fname = 'Admin';
                    $lname = 'User';
                    $email = 'admin@mobovet.com';
                    $phone = '+1234567890';
                    
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
    }
    
    public function register() {
        try {
            // Get JSON input
            $rawInput = file_get_contents('php://input');
            error_log('Register API - Raw input: ' . $rawInput);
            
            if (empty($rawInput)) {
                throw new Exception('No input data received');
            }
            
            $input = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON data: ' . json_last_error_msg());
            }
            
            error_log('Register API - Parsed input: ' . print_r($input, true));
            
            // Validate required fields
            $required_fields = ['first_name', 'last_name', 'email', 'phone', 'password', 'confirm_password'];
            foreach ($required_fields as $field) {
                if (!isset($input[$field]) || empty(trim($input[$field]))) {
                    throw new Exception(ucfirst(str_replace('_', ' ', $field)) . ' is required');
                }
            }
            
            // Sanitize and validate input
            $first_name = trim($input['first_name']);
            $last_name = trim($input['last_name']);
            $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
            $phone = trim($input['phone']);
            $password = $input['password'];
            $confirm_password = $input['confirm_password'];
            $terms_agreement = isset($input['terms_agreement']) ? $input['terms_agreement'] : false;
            $newsletter_signup = isset($input['newsletter_signup']) ? $input['newsletter_signup'] : false;
            
            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Invalid email format');
            }
            
            // Validate names
            if (strlen($first_name) < 2 || strlen($last_name) < 2) {
                throw new Exception('Names must be at least 2 characters long');
            }
            
            // Validate password
            if (strlen($password) < 6) {
                throw new Exception('Password must be at least 6 characters long');
            }
            
            if ($password !== $confirm_password) {
                throw new Exception('Passwords do not match');
            }
            
            // Validate phone (basic validation)
            $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
            if (strlen($cleanPhone) < 10) {
                throw new Exception('Please enter a valid phone number');
            }
            
            // Check terms agreement (optional for now)
            // if (!$terms_agreement) {
            //     throw new Exception('You must accept the Terms of Service and Privacy Policy');
            // }
            
            // Check if email already exists
            if ($this->emailExists($email)) {
                throw new Exception('An account with this email already exists');
            }
            
            // Create user account
            $userId = $this->createUser([
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'phone' => $phone,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            
            // Skip email verification for now
            // $verificationToken = $this->generateVerificationToken($userId);
            // $this->sendVerificationEmail($email, $first_name, $verificationToken);
            
            // Return success response
            echo json_encode([
                'success' => true,
                'message' => 'Account created successfully! You can now login.',
                'user_id' => $userId
            ]);
            
        } catch (Exception $e) {
            error_log('Register API Error: ' . $e->getMessage());
            error_log('Register API Trace: ' . $e->getTraceAsString());
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage(),
                'debug' => 'Check error logs for details'
            ]);
        }
    }
    
    private function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        
        if (!$stmt) {
            throw new Exception('Database prepare failed: ' . $this->conn->error);
        }
        
        $stmt->bind_param('s', $email);
        $stmt->execute();
        
        return $stmt->get_result()->num_rows > 0;
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    private function createUser($userData) {
        $stmt = $this->conn->prepare("
            INSERT INTO users (first_name, last_name, email, phone, password, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        
        if (!$stmt) {
            throw new Exception('Database prepare failed: ' . $this->conn->error);
        }
        
        $stmt->bind_param('sssss', 
            $userData['first_name'],
            $userData['last_name'],
            $userData['email'],
            $userData['phone'],
            $userData['password']
        );
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to create user account: ' . $stmt->error);
        }
        
        return $this->conn->insert_id;
    }
    
    private function generateVerificationToken($userId) {
        $token = bin2hex(random_bytes(32));
        
        // Check if verification columns exist, if not skip this step
        $result = $this->conn->query("SHOW COLUMNS FROM users LIKE 'email_verification_token'");
        
        if ($result->num_rows > 0) {
            $stmt = $this->conn->prepare("
                UPDATE users 
                SET email_verification_token = ?, email_verification_expires = DATE_ADD(NOW(), INTERVAL 24 HOUR)
                WHERE id = ?
            ");
            
            if ($stmt) {
                $stmt->bind_param('si', $token, $userId);
                $stmt->execute();
            }
        }
        
        return $token;
    }
}

// Handle the request
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $api = new RegisterAPI();
        $api->register();
    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>