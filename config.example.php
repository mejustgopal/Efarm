<?php
/**
 * E-FARM Configuration File - EXAMPLE
 * 
 * INSTRUCTIONS:
 * 1. Copy this file to config.php
 * 2. Update the values below with your actual credentials
 * 3. Never commit config.php to version control
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'your_database_username');
define('DB_PASSWORD', 'your_database_password');
define('DB_NAME', 'your_database_name');

// Admin Configuration
define('ADMIN_ACCESS_CODE', 'your_strong_admin_password_here');

// Application Settings
define('APP_NAME', 'E-FARM');
define('APP_URL', 'http://localhost/Efarm');

// Session Configuration
define('SESSION_TIMEOUT', 3600);

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/admin/image/');
define('MAX_FILE_SIZE', 5242880);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Database connection functions (same as config.php)
function getDbConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        error_log('Database connection failed: ' . $conn->connect_error);
        throw new Exception('Database connection failed. Please try again later.');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function getPdoConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        error_log('PDO connection failed: ' . $e->getMessage());
        throw new Exception('Database connection failed. Please try again later.');
    }
}
?>
