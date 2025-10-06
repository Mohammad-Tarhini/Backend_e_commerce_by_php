<?php
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/Order.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$order = new Order($conn);

try {
    $orderId = $order->createFromCart($userId);
    
    if ($orderId) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => [
                'order_id' => $orderId
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create order. Cart may be empty or products out of stock'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create order',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>


