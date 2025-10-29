<?php
session_start();
header("Content-Type: application/json");
require_once __DIR__ . '/../../config/database.php';

// Rate limiting
function checkRateLimit($ip) {
    $timeout = 300; // 5 minutes
    $max_attempts = 5;
    
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = array();
    }
    
    // Clean up old attempts
    foreach ($_SESSION['login_attempts'] as $attempt_ip => $attempts) {
        if (time() - $attempts['timestamp'] > $timeout) {
            unset($_SESSION['login_attempts'][$attempt_ip]);
        }
    }
    
    if (!isset($_SESSION['login_attempts'][$ip])) {
        $_SESSION['login_attempts'][$ip] = array(
            'attempts' => 0,
            'timestamp' => time()
        );
    }
    
    if ($_SESSION['login_attempts'][$ip]['attempts'] >= $max_attempts) {
        if (time() - $_SESSION['login_attempts'][$ip]['timestamp'] < $timeout) {
            return false;
        }
        $_SESSION['login_attempts'][$ip]['attempts'] = 0;
    }
    
    return true;
}

// Security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'login') {
    $ip = $_SERVER['REMOTE_ADDR'];
    
    // Check rate limiting
    if (!checkRateLimit($ip)) {
        http_response_code(429);
        echo json_encode([
            "success" => false, 
            "message" => "Too many login attempts. Please try again in 5 minutes."
        ]);
        exit;
    }

    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    // Input validation
    if (empty($email) || empty($password) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['login_attempts'][$ip]['attempts']++;
        echo json_encode(["success" => false, "message" => "Invalid email or password format"]);
        exit;
    }
    
    try {
        $query = "SELECT id, name, email, password, is_admin, is_approved 
                  FROM users 
                  WHERE email = :email AND is_admin = 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $admin['password'])) {
                // Login successful
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_logged_in'] = true;
                
                echo json_encode([
                    "success" => true, 
                    "message" => "Login successful",
                    "admin_name" => $admin['name']
                ]);
            } else {
                echo json_encode(["success" => false, "message" => "Invalid password"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Admin account not found. Make sure this account has is_admin = 1 in the database."]);
        }
    } catch (PDOException $e) {
        error_log("Admin login error: " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "System error. Please try again."]);
    }
    exit;
}

// Logout endpoint
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    echo json_encode(["success" => true, "message" => "Logged out successfully"]);
    exit;
}

// If not a valid request
echo json_encode(["success" => false, "message" => "Invalid request"]);
?>