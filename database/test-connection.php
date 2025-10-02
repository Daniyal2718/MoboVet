<?php
// Database connection test
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mobovet";

try {
    $conn = new mysqli($servername, $username, $password);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "Connected to MySQL successfully!\n";
    
    // Try to create/select the database
    if ($conn->query("CREATE DATABASE IF NOT EXISTS $dbname")) {
        echo "Database '$dbname' exists or was created successfully!\n";
    } else {
        echo "Error creating database: " . $conn->error . "\n";
    }
    
    // Select the database
    if ($conn->select_db($dbname)) {
        echo "Selected database '$dbname' successfully!\n";
        
        // Check if users table exists
        $result = $conn->query("SHOW TABLES LIKE 'users'");
        if ($result->num_rows > 0) {
            echo "Users table exists!\n";
            
            // Check for admin user
            $result = $conn->query("SELECT * FROM users WHERE email='admin@mobovet.com'");
            if ($result->num_rows > 0) {
                echo "Admin user exists!\n";
            } else {
                echo "Admin user not found!\n";
            }
        } else {
            echo "Users table does not exist!\n";
        }
    } else {
        echo "Error selecting database: " . $conn->error . "\n";
    }
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>