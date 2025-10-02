<?php
/**
 * MoboVet Login API
 * Handles user authentication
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

class LoginAPI {
    private $conn;
    
    public function __construct() {
        global $servername, $username, $password, $dbname;
        
        try {
            $this->conn = new mysqli($servername, $username, $password);
            
            if ($this->conn->connect_error) {
                throw new Exception("Database connection failed: " . $this->conn->connect_error);
            }
            
            // Create database if it doesn't exist
            $this->conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
            $this->conn->select_db($dbname);
            
            // Create users table if it doesn't exist
            $this->createUsersTable();
            
        } catch (Exception $e) {
            throw new Exception("Database initialization failed: " . $e->getMessage());
        }
    }
    
    private function createUsersTable() {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20) NOT NULL,
            password VARCHAR(255) NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if (!$this->conn->query($sql)) {
            throw new Exception("Failed to create users table: " . $this->conn->error);
        }
        
        // Create default admin user if no users exist
        $result = $this->conn->query("SELECT COUNT(*) as count FROM users");
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $fname, $lname, $email, $phone, $adminPassword);
            
            $fname = 'Admin';
            $lname = 'User';
            $email = 'admin@mobovet.com';
            $phone = '+1234567890';
            
            $stmt->execute();
        }
    }
    
    public function login() {
        try {
            // Get JSON input
            $rawInput = file_get_contents('php://input');
            error_log('Login API - Raw input: ' . $rawInput);
            
            if (empty($rawInput)) {
                throw new Exception('No input data received');
            }
            
            $input = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON data: ' . json_last_error_msg());
            }
            
            error_log('Login API - Parsed input: ' . print_r($input, true));
            
            // Validate input
            if (!isset($input['email']) || !isset($input['password'])) {
                error_log('Login validation failed: Email or password missing');
                throw new Exception('Email and password are required');
            }
            
            $email = trim($input['email']);
            $password = $input['password'];
            $remember_me = isset($input['remember_me']) ? $input['remember_me'] : false;
            
            error_log('Login API - Email: ' . $email);
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Invalid email format');
            }
            
            if (empty($password)) {
                throw new Exception('Password is required');
            }
            
            error_log('Login API - About to authenticate user');
            
            // Check user credentials
            $user = $this->authenticateUser($email, $password);
            
            error_log('Login API - Authentication result: ' . ($user ? 'success' : 'failed'));
            
            if (!$user) {
                throw new Exception('Invalid email or password');
            }
            
            // Check if user is active
            if ($user['status'] !== 'active') {
                throw new Exception('Account is not active. Please contact support.');
            }
            
            // Set session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_first_name'] = $user['first_name'];
            $_SESSION['user_last_name'] = $user['last_name'];
            $_SESSION['logged_in'] = true;
            
            // Generate simple token for frontend
            $token = base64_encode(json_encode([
                'user_id' => $user['id'],
                'email' => $user['email'],
                'exp' => time() + (24 * 60 * 60) // 24 hours
            ]));
            
            // Set remember me cookie if requested
            if ($remember_me) {
                setcookie('mobovet_remember', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            }
            
            // Remove sensitive data
            unset($user['password']);
            
            // Return success response
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => $user
            ]);
            
        } catch (Exception $e) {
            error_log('Login API Error: ' . $e->getMessage());
            error_log('Login API Trace: ' . $e->getTraceAsString());
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage(),
                'debug' => 'Check error logs for details'
            ]);
        }
    }
    
    private function authenticateUser($email, $password) {
        $stmt = $this->conn->prepare("
            SELECT id, email, password, first_name, last_name, phone, status, created_at
            FROM users 
            WHERE email = ?
        ");
        
        if (!$stmt) {
            throw new Exception("Database query preparation failed: " . $this->conn->error);
        }
        
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        $user = $result->fetch_assoc();
        
        // Verify password
        if (!password_verify($password, $user['password'])) {
            return false;
        }
        
        return $user;
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Handle the request
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $api = new LoginAPI();
        $api->login();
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