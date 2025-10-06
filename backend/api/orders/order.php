<?php
// GET all orders for current user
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
    $orders = $order->getUserOrders($userId);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $orders
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch orders',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
