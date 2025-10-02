<?php
/**
 * MoboVet Database Connection and Setup
 * Professional veterinary practice management system
 */

class Database {
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "mobovet";
    private $conn;
    
    public function __construct() {
        $this->connect();
        $this->createTables();
    }
    
    private function connect() {
        try {
            $this->conn = new mysqli($this->servername, $this->username, $this->password);
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Create database if it doesn't exist
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->dbname;
            if (!$this->conn->query($sql)) {
                throw new Exception("Error creating database: " . $this->conn->error);
            }
            
            // Select the database
            $this->conn->select_db($this->dbname);
            
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    private function createTables() {
        // Users table for authentication
        $usersTable = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20) NOT NULL,
            password VARCHAR(255) NOT NULL,
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            email_verified BOOLEAN DEFAULT FALSE,
            email_verification_token VARCHAR(100) NULL,
            email_verification_expires DATETIME NULL,
            reset_token VARCHAR(100) NULL,
            reset_expires DATETIME NULL,
            newsletter_signup BOOLEAN DEFAULT FALSE,
            last_login DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            deleted_at DATETIME NULL,
            INDEX idx_email (email),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Pets table
        $petsTable = "
        CREATE TABLE IF NOT EXISTS pets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            species VARCHAR(50) NOT NULL,
            breed VARCHAR(100),
            gender ENUM('male', 'female', 'unknown') DEFAULT 'unknown',
            date_of_birth DATE,
            weight DECIMAL(5,2),
            color VARCHAR(50),
            microchip_number VARCHAR(20),
            notes TEXT,
            profile_image VARCHAR(255),
            status ENUM('active', 'deceased', 'lost') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            deleted_at DATETIME NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_species (species),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Appointments table
        $appointmentsTable = "
        CREATE TABLE IF NOT EXISTS appointments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            pet_id INT,
            veterinarian_id INT,
            appointment_date DATETIME NOT NULL,
            duration INT DEFAULT 30,
            service_type VARCHAR(100) NOT NULL,
            reason TEXT,
            status ENUM('scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
            emergency BOOLEAN DEFAULT FALSE,
            notes TEXT,
            total_cost DECIMAL(10,2) DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_pet_id (pet_id),
            INDEX idx_appointment_date (appointment_date),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Medical records table
        $medicalRecordsTable = "
        CREATE TABLE IF NOT EXISTS medical_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pet_id INT NOT NULL,
            appointment_id INT,
            veterinarian_id INT,
            visit_date DATE NOT NULL,
            diagnosis TEXT,
            treatment TEXT,
            medications TEXT,
            notes TEXT,
            weight DECIMAL(5,2),
            temperature DECIMAL(4,1),
            heart_rate INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
            FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
            INDEX idx_pet_id (pet_id),
            INDEX idx_visit_date (visit_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Messages/Contact table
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
            priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
            response TEXT NULL,
            responded_by INT NULL,
            responded_at DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status),
            INDEX idx_priority (priority),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Products table
        $productsTable = "
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            description TEXT,
            category VARCHAR(100) NOT NULL,
            subcategory VARCHAR(100),
            price DECIMAL(10,2) NOT NULL,
            stock_quantity INT DEFAULT 0,
            sku VARCHAR(50) UNIQUE,
            brand VARCHAR(100),
            image_url VARCHAR(255),
            status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
            featured BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_category (category),
            INDEX idx_status (status),
            INDEX idx_featured (featured)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        // Execute table creation
        $tables = [
            'users' => $usersTable,
            'pets' => $petsTable,
            'appointments' => $appointmentsTable,
            'medical_records' => $medicalRecordsTable,
            'messages' => $messagesTable,
            'products' => $productsTable
        ];
        
        foreach ($tables as $tableName => $sql) {
            if (!$this->conn->query($sql)) {
                throw new Exception("Error creating {$tableName} table: " . $this->conn->error);
            }
        }
        
        // Insert sample data if tables are empty
        $this->insertSampleData();
    }
    
    private function insertSampleData() {
        // Check if admin user exists
        $result = $this->conn->query("SELECT COUNT(*) as count FROM users WHERE email = 'admin@mobovet.com'");
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            // Create admin user
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $adminSql = "
                INSERT INTO users (first_name, last_name, email, phone, password, status, email_verified) 
                VALUES ('Admin', 'MoboVet', 'admin@mobovet.com', '+1234567890', '{$adminPassword}', 'active', TRUE)
            ";
            $this->conn->query($adminSql);
        }
        
        // Sample products
        $result = $this->conn->query("SELECT COUNT(*) as count FROM products");
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            $products = [
                ['Premium Dog Food', 'High-quality nutrition for adult dogs', 'Food', 'Dry Food', 49.99, 50, 'PDF001', 'PetNutrition'],
                ['Cat Litter Box', 'Self-cleaning automatic litter box', 'Hygiene', 'Litter Boxes', 199.99, 25, 'CLB001', 'CleanPaws'],
                ['Bird Cage Large', 'Spacious cage for medium to large birds', 'Housing', 'Cages', 159.99, 15, 'BCL001', 'FeatherHome'],
                ['Dog Leash Premium', 'Durable leather leash for daily walks', 'Accessories', 'Leashes', 29.99, 100, 'DLP001', 'WalkMate'],
                ['Cat Toys Bundle', 'Interactive toy set for indoor cats', 'Toys', 'Interactive', 24.99, 75, 'CTB001', 'PlayTime']
            ];
            
            foreach ($products as $product) {
                $stmt = $this->conn->prepare("
                    INSERT INTO products (name, description, category, subcategory, price, stock_quantity, sku, brand, status, featured) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)
                ");
                $featured = rand(0, 1);
                $stmt->bind_param('ssssdissi', ...$product, $featured);
                $stmt->execute();
            }
        }
    }
    
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Initialize database
try {
    $database = new Database();
    echo "MoboVet Database initialized successfully!";
} catch (Exception $e) {
    echo "Database initialization failed: " . $e->getMessage();
}
?>
