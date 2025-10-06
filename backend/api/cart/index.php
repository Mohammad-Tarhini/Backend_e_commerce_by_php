<?php
// GET cart items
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
    $items = $cart->getItems($userId);
    $total = $cart->getTotal($userId);
    $count = $cart->getCount($userId);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $items,
        'summary' => [
            'total' => $total,
            'count' => $count
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch cart',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
