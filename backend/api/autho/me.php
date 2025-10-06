<?php
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/User.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$user = new User($conn);

try {
    $userData = $user->getById($userId);
    
    if ($userData) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $userData['id'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'role' => $userData['role'],
                'created_at' => $userData['created_at']
            ]
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'User not found'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch user data',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
