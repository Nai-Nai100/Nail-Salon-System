<?php
// Enable error reporting (remove in production)
error_reporting(0);
ini_set('display_errors', 0);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nail');

// Create connection with error handling
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Set charset to prevent encoding issues
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    // Return JSON error if connection fails
    header('Content-Type: application/json');
    die(json_encode(['error' => $e->getMessage()]));
}
?>