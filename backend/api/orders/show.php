<?php
// GET single order details
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/Order.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$order = new Order($conn);

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Order ID is required'
    ]);
    exit();
}

try {
    $orderData = $order->getById($orderId);
    
    if (!$orderData) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Order not found'
        ]);
        exit();
    }
    
    // Verify the order belongs to the user
    if ($orderData['user_id'] != $userId) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Access denied'
        ]);
        exit();
    }
    
    // Get order items
    $orderItems = $order->getItems($orderId);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => [
            'order' => $orderData,
            'items' => $orderItems
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch order details',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
