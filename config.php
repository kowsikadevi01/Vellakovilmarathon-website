<?php
// PhonePe Configuration
define('PHONEPE_CLIENT_ID', 'TEST-MAHATMAONLINE_25100');
define('PHONEPE_CLIENT_SECRET', 'NzJlMWEyMjAtMzQ1Ni00MDViLWFiYzYtZGM3OGJmMWQ5Y2Y3');
define('PHONEPE_MERCHANT_ID', 'MAHATMAONLINE'); // You'll get this from PhonePe
define('PHONEPE_ENVIRONMENT', 'TEST'); // Change to 'PRODUCTION' when ready

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'u772690577_marathon_db');
define('DB_USER', 'u772690577_admin');
define('DB_PASS', 'Developer@2025');

// API URLs
define('PHONEPE_AUTH_URL', PHONEPE_ENVIRONMENT === 'PRODUCTION' 
    ? 'https://api.phonepe.com/apis/identity-manager/v1/oauth/token' 
    : 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/oauth/token');

define('PHONEPE_PAYMENT_URL', PHONEPE_ENVIRONMENT === 'PRODUCTION' 
    ? 'https://api.phonepe.com/apis/hermes/pg/v1/pay' 
    : 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay');

define('PHONEPE_STATUS_URL', PHONEPE_ENVIRONMENT === 'PRODUCTION' 
    ? 'https://api.phonepe.com/apis/hermes/pg/v1/status' 
    : 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/status');

// Redirect URLs (Update these to your actual domain)
define('SUCCESS_URL', 'https://vellakovilmarathon.com/payment_success.php');
define('CALLBACK_URL', 'https://vellakovilmarathon.com/payment_callback.php');
define('CANCEL_URL', 'https://vellakovilmarathon.com/payment_cancel.php');

// Database connection function
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Create tables if they don't exist
function initializeDatabase() {
    $pdo = getDBConnection();
    
    // Create registrations table
    $registrationTable = "CREATE TABLE IF NOT EXISTS registrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        transaction_id VARCHAR(100) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        gender VARCHAR(10) NOT NULL,
        age INT NOT NULL,
        hometown VARCHAR(100) NOT NULL,
        address TEXT NOT NULL,
        district VARCHAR(100) NOT NULL,
        pincode VARCHAR(10) NOT NULL,
        tshirt_size VARCHAR(20) NOT NULL,
        category VARCHAR(50) NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        payment_status VARCHAR(20) DEFAULT 'PENDING',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($registrationTable);
    
    // Create payments table
    $paymentTable = "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        transaction_id VARCHAR(100) UNIQUE NOT NULL,
        phonepe_transaction_id VARCHAR(100),
        amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(20) NOT NULL,
        response_data TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($paymentTable);
}

// Initialize database
initializeDatabase();
?>