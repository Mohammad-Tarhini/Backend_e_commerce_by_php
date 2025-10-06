<?php
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/Cart.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$cart = new Cart($conn);

try {
    if ($cart->clear($userId)) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to clear cart'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to clear cart',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>