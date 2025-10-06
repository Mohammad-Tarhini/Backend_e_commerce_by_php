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

// Get POST data
$data = json_decode(file_get_contents("php://input"));

if (!isset($data->product_id) || !isset($data->quantity)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Product ID and quantity are required'
    ]);
    exit();
}

try {
    $cart->user_id = $userId;
    $cart->product_id = $data->product_id;
    $cart->quantity = $data->quantity;
    
    if ($cart->add()) {
        $count = $cart->getCount($userId);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Product added to cart',
            'cart_count' => $count
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add product to cart'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to add to cart',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>