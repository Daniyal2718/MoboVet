<?php
/**
 * MoboVet Database Initialization Script
 * Run this script to create the necessary database tables
 */

require_once '../api/functions.php';

// Database creation SQL
$sql = "
-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS mobovet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mobovet;

-- Users/Clients table
CREATE TABLE IF NOT EXISTS clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(50),
    zip_code VARCHAR(20),
    emergency_contact_name VARCHAR(200),
    emergency_contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Pets table
CREATE TABLE IF NOT EXISTS pets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    species VARCHAR(50) NOT NULL, -- dog, cat, rabbit, etc.
    breed VARCHAR(100),
    gender ENUM('male', 'female') NOT NULL,
    birthdate DATE,
    weight DECIMAL(5,2), -- in kg
    color VARCHAR(100),
    microchip_number VARCHAR(50),
    is_spayed_neutered BOOLEAN DEFAULT FALSE,
    allergies TEXT,
    special_notes TEXT,
    photo_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (owner_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Veterinarians table
CREATE TABLE IF NOT EXISTS veterinarians (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    license_number VARCHAR(50) NOT NULL,
    specialization VARCHAR(100),
    years_experience INT,
    bio TEXT,
    photo_url VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    veterinarian_id INT,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration_minutes INT DEFAULT 30,
    type VARCHAR(100) NOT NULL, -- checkup, vaccination, surgery, etc.
    status ENUM('scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    reason TEXT,
    notes TEXT,
    reference_number VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinarian_id) REFERENCES veterinarians(id) ON DELETE SET NULL
);

-- Medical records table
CREATE TABLE IF NOT EXISTS medical_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    appointment_id INT,
    veterinarian_id INT NOT NULL,
    record_date DATE NOT NULL,
    record_type VARCHAR(100) NOT NULL, -- examination, vaccination, surgery, etc.
    symptoms TEXT,
    diagnosis TEXT,
    treatment TEXT,
    medications TEXT,
    follow_up_notes TEXT,
    weight DECIMAL(5,2),
    temperature DECIMAL(4,2),
    heart_rate INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (veterinarian_id) REFERENCES veterinarians(id) ON DELETE RESTRICT
);

-- Vaccinations table
CREATE TABLE IF NOT EXISTS vaccinations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    veterinarian_id INT NOT NULL,
    vaccine_name VARCHAR(100) NOT NULL,
    manufacturer VARCHAR(100),
    lot_number VARCHAR(50),
    vaccination_date DATE NOT NULL,
    expiration_date DATE,
    next_due_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinarian_id) REFERENCES veterinarians(id) ON DELETE RESTRICT
);

-- Prescriptions table
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    veterinarian_id INT NOT NULL,
    medical_record_id INT,
    medication_name VARCHAR(200) NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT,
    refills_allowed INT DEFAULT 0,
    refills_used INT DEFAULT 0,
    prescribed_date DATE NOT NULL,
    status ENUM('active', 'completed', 'discontinued') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinarian_id) REFERENCES veterinarians(id) ON DELETE RESTRICT,
    FOREIGN KEY (medical_record_id) REFERENCES medical_records(id) ON DELETE SET NULL
);

-- Billing table
CREATE TABLE IF NOT EXISTS billing (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_id INT NOT NULL,
    appointment_id INT,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0.00,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    final_amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'partial', 'paid', 'overdue', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_date DATE,
    due_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Billing items table
CREATE TABLE IF NOT EXISTS billing_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    billing_id INT NOT NULL,
    service_name VARCHAR(200) NOT NULL,
    description TEXT,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(8,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (billing_id) REFERENCES billing(id) ON DELETE CASCADE
);

-- Activity log table (for auditing)
CREATE TABLE IF NOT EXISTS activity_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    user_type ENUM('client', 'veterinarian', 'admin') DEFAULT 'client',
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
);

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default data
INSERT IGNORE INTO settings (setting_key, setting_value, description) VALUES
('clinic_name', 'MoboVet Veterinary Clinic', 'Name of the veterinary clinic'),
('clinic_address', '123 Pet Care Avenue, Pet City, PC 12345', 'Clinic address'),
('clinic_phone', '(555) 123-PETS', 'Main clinic phone number'),
('emergency_phone', '(555) 911-HELP', 'Emergency contact number'),
('clinic_email', 'info@mobovet.com', 'Main clinic email'),
('appointment_duration', '30', 'Default appointment duration in minutes'),
('business_hours', 'Mon-Fri: 8AM-8PM, Sat: 9AM-6PM, Sun: 10AM-4PM', 'Business hours'),
('emergency_hours', '24/7', 'Emergency service hours');

-- Insert sample veterinarians
INSERT IGNORE INTO veterinarians (first_name, last_name, email, phone, license_number, specialization, years_experience, bio) VALUES
('Sarah', 'Johnson', 'dr.johnson@mobovet.com', '(555) 123-0001', 'VET001', 'General Practice', 12, 'Dr. Johnson has been providing compassionate veterinary care for over 12 years, specializing in general practice and preventive medicine.'),
('Michael', 'Chen', 'dr.chen@mobovet.com', '(555) 123-0002', 'VET002', 'Surgery', 8, 'Dr. Chen is our lead surgeon with expertise in both routine and complex surgical procedures for small animals.'),
('Emily', 'Davis', 'dr.davis@mobovet.com', '(555) 123-0003', 'VET003', 'Exotic Animals', 6, 'Dr. Davis specializes in the care of exotic pets including rabbits, birds, reptiles, and small mammals.');

-- Insert demo client (for testing)
INSERT IGNORE INTO clients (first_name, last_name, email, phone, password_hash, address, city, state, zip_code) VALUES
('John', 'Smith', 'demo@mobovet.com', '(555) 555-0123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '456 Pet Owner Lane', 'Pet City', 'PC', '12345');

-- Get the demo client ID for inserting pets
SET @demo_client_id = LAST_INSERT_ID();

-- Insert demo pets
INSERT IGNORE INTO pets (owner_id, name, species, breed, gender, birthdate, weight, color, microchip_number, is_spayed_neutered, allergies) VALUES
(@demo_client_id, 'Buddy', 'dog', 'Golden Retriever', 'male', '2022-03-15', 28.5, 'Golden', 'MC123456789', FALSE, 'None known'),
(@demo_client_id, 'Whiskers', 'cat', 'Maine Coon', 'female', '2020-08-22', 6.2, 'Brown Tabby', 'MC987654321', TRUE, 'Salmon'),
(@demo_client_id, 'Snowball', 'rabbit', 'Holland Lop', 'male', '2023-01-10', 1.8, 'White', 'MC456789123', TRUE, 'None known');
";

// Execute the SQL
try {
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Split and execute each statement
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "✅ Database initialized successfully!\n";
    echo "📊 Tables created:\n";
    echo "   - clients\n";
    echo "   - pets\n";
    echo "   - veterinarians\n";
    echo "   - appointments\n";
    echo "   - medical_records\n";
    echo "   - vaccinations\n";
    echo "   - prescriptions\n";
    echo "   - billing\n";
    echo "   - billing_items\n";
    echo "   - activity_log\n";
    echo "   - settings\n";
    echo "\n👤 Demo account created:\n";
    echo "   Email: demo@mobovet.com\n";
    echo "   Password: demo123\n";
    echo "\n🐾 Sample pets added:\n";
    echo "   - Buddy (Golden Retriever)\n";
    echo "   - Whiskers (Maine Coon)\n";
    echo "   - Snowball (Holland Lop)\n";
    
} catch (PDOException $e) {
    echo "❌ Database initialization failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>