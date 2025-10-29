<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!isset($data->email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }
    
    try {
        // Check if user exists
        $stmt = $db->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->execute([$data->email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'If the email exists, you will receive reset instructions.']);
            exit;
        }
        
        // Generate unique token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Delete any existing unused tokens for this user
        $stmt = $db->prepare("DELETE FROM password_reset_tokens WHERE user_id = ? AND used = 0");
        $stmt->execute([$user['id']]);
        
        // Insert new token
        $stmt = $db->prepare("INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], $token, $expires]);
        
        // Send email
        $resetLink = "http://localhost/boarding%20house%20finder/design/auth/reset-password.html?token=" . $token;
        $to = $data->email;
        $subject = "Password Reset Request";
        $message = "Hi " . $user['name'] . ",\n\n";
        $message .= "You have requested to reset your password. Click the link below to proceed:\n\n";
        $message .= $resetLink . "\n\n";
        $message .= "This link will expire in 1 hour.\n\n";
        $message .= "If you did not request this, please ignore this email.\n\n";
        $message .= "Best regards,\nBoarding House Finder Team";
        $headers = "From: noreply@boardinghousefinder.com";
        
        // Try to send email
        $mailSent = mail($to, $subject, $message, $headers);
        
        if ($mailSent) {
            echo json_encode(['success' => true, 'message' => 'Reset instructions sent successfully']);
        } else {
            // If email fails, delete the token and return error
            $stmt = $db->prepare("DELETE FROM password_reset_tokens WHERE token = ?");
            $stmt->execute([$token]);
            
            echo json_encode([
                'success' => false, 
                'message' => 'Failed to send reset instructions. Please try again or contact support.'
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}