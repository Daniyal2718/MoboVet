<?php
/**
 * MoboVet Database Initialization
 * Creates database and tables if they don't exist
 */

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mobovet";

try {
    // Connect to MySQL server
    $conn = new mysqli($servername, $username, $password);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully or already exists<br>";
    } else {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    // Select the database
    $conn->select_db($dbname);
    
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
    
    if ($conn->query($usersTable) === TRUE) {
        echo "Users table created successfully or already exists<br>";
    } else {
        throw new Exception("Error creating users table: " . $conn->error);
    }
    
    // Check if admin user exists, if not create one
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE email = 'admin@mobovet.com'");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $fname, $lname, $email, $phone, $adminPassword);
        
        $fname = 'Admin';
        $lname = 'User';
        $email = 'admin@mobovet.com';
        $phone = '+1234567890';
        
        if ($stmt->execute()) {
            echo "Admin user created successfully<br>";
            echo "Email: admin@mobovet.com<br>";
            echo "Password: admin123<br>";
        } else {
            echo "Error creating admin user: " . $stmt->error . "<br>";
        }
    } else {
        echo "Admin user already exists<br>";
    }
    
    // Create other necessary tables
    $messagesTable = "
    CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('new', 'pending', 'responded', 'closed') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($messagesTable) === TRUE) {
        echo "Messages table created successfully or already exists<br>";
    }
    
    $petsTable = "
    CREATE TABLE IF NOT EXISTS pets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        species VARCHAR(50) NOT NULL,
        breed VARCHAR(100),
        age INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($petsTable) === TRUE) {
        echo "Pets table created successfully or already exists<br>";
    }
    
    echo "<br><strong>Database initialization completed successfully!</strong><br>";
    echo "<a href='../index.php'>Go to Website</a> | <a href='../auth/login.php'>Go to Login</a>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>