<?php
/**
 * Database Connection File
 * This file handles the database connection and session management
 */

// Set Timezone ke WIB (Asia/Jakarta)
date_default_timezone_set('Asia/Jakarta');

// Database configuration
// IMPORTANT: Update these values for your hosting environment
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'karya_satria');

// Site configuration
// IMPORTANT: Update SITE_URL to match your actual domain when deploying
// For local development: 'http://localhost/ks'
// For production: 'https://yourdomain.com' or 'https://www.yourdomain.com'
define('SITE_URL', 'http://localhost/ks');
define('UPLOAD_PATH', 'uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Error reporting for debugging (disable in production)
// Set to 0 in production, E_ALL for development
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Create connection with error handling
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        // Log error for debugging
        error_log("Database connection failed: " . $conn->connect_error);
        
        // Show user-friendly message
        die("
            <div style='font-family: Arial; padding: 20px; max-width: 600px; margin: 50px auto; border: 1px solid #dc3545; background: #f8d7da; border-radius: 5px;'>
                <h3 style='color: #721c24;'>Database Connection Error</h3>
                <p>Unable to connect to the database. Please check your configuration.</p>
                <p><strong>Error:</strong> " . htmlspecialchars($conn->connect_error) . "</p>
            </div>
        ");
    }
    
    // Set charset to utf8mb4 (support emoji)
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    die("
        <div style='font-family: Arial; padding: 20px; max-width: 600px; margin: 50px auto; border: 1px solid #dc3545; background: #f8d7da; border-radius: 5px;'>
            <h3 style='color: #721c24;'>System Error</h3>
            <p>An error occurred while connecting to the database.</p>
        </div>
    ");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
