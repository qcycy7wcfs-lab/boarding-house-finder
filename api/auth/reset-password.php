<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!isset($data->token) || !isset($data->password)) {
        echo json_encode(['success' => false, 'message' => 'Token and password are required']);
        exit;
    }
    
    try {
        // Check if token exists and is valid
        $stmt = $db->prepare("
            SELECT t.user_id, t.id as token_id 
            FROM password_reset_tokens t 
            WHERE t.token = ? 
            AND t.used = 0 
            AND t.expires_at > NOW()
        ");
        $stmt->execute([$data->token]);
        $reset = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reset) {
            echo json_encode(['success' => false, 'message' => 'Invalid or expired reset token']);
            exit;
        }
        
        // Validate password
        if (strlen($data->password) < 8) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
            exit;
        }
        
        // Hash new password
        $hashedPassword = password_hash($data->password, PASSWORD_DEFAULT);
        
        // Update user's password
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $reset['user_id']]);
        
        // Mark token as used
        $stmt = $db->prepare("UPDATE password_reset_tokens SET used = 1 WHERE id = ?");
        $stmt->execute([$reset['token_id']]);
        
        echo json_encode(['success' => true, 'message' => 'Password has been reset successfully']);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}