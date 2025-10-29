<?php
// Environment detection
define('ENVIRONMENT', 'production'); // Change to 'development' for local testing

// Base URLs and Paths
define('SITE_URL', 'http://boardinghousefinder.infinityfreeapp.com'); // InfinityFree domain
define('API_URL', SITE_URL . '/api');
define('ASSETS_URL', SITE_URL . '/assets');

// Upload settings
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes

// Property image settings
define('PROPERTY_IMAGE_PATH', UPLOAD_PATH . 'properties/');
define('PROPERTY_IMAGE_URL', UPLOAD_URL . '/properties');

// Profile image settings
define('PROFILE_IMAGE_PATH', UPLOAD_PATH . 'profiles/');
define('PROFILE_IMAGE_URL', UPLOAD_URL . '/profiles');

// Error reporting
if (ENVIRONMENT === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', $_SERVER['DOCUMENT_ROOT'] . '/error.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Database configuration
if (ENVIRONMENT === 'production') {
    require_once __DIR__ . '/database.prod.php';
    class Database extends ProductionDatabase {}
} else {
    require_once __DIR__ . '/database.php';
}
?>