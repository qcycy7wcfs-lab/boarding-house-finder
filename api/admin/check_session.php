<?php
session_start();
header('Content-Type: application/json');

// Function to check if the user is an admin
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && 
           $_SESSION['admin_logged_in'] === true && 
           isset($_SESSION['admin_id']) && 
           isset($_SESSION['last_activity']);
}

// Check session timeout (30 minutes)
function checkSessionTimeout() {
    $timeout = 1800; // 30 minutes in seconds
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

// CSRF token management
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isAdmin() || !checkSessionTimeout()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'csrf_token' => generateCSRFToken()
    ]);
    exit;
}
?>