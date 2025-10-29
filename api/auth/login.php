<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');
session_start();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!isset($data->email) || !isset($data->password) || !isset($data->user_type)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND user_type = ?");
        $stmt->execute([$data->email, $data->user_type]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($data->password, $user['password'])) {
            if ($user['is_approved'] == 0) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Your account is pending approval'
                ]);
                exit;
            }
            
            // Generate a remember me token if requested
            if (isset($data->remember) && $data->remember) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+30 days'));
                
                $stmt = $db->prepare("INSERT INTO remember_me_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], $token, $expires]);
                
                // Set long-lasting cookie
                setcookie('remember_token', $token, time() + (86400 * 30), '/', '', true, true);
            }
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_name'] = $user['name'];
            
            // Determine redirect URL based on user type
            $redirect = $user['user_type'] === 'landlord' 
                ? 'landlord/dashboard.php' 
                : 'boarder/dashboard.php';
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => $redirect,
                'user_id' => $user['id'],
                'user_type' => $user['user_type'],
                'name' => $user['name']
            ]);
            
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred. Please try again later.'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}