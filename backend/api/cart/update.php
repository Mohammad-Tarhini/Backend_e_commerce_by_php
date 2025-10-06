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

// Get PUT data
$data = json_decode(file_get_contents("php://input"));

if (!isset($data->cart_id) || !isset($data->quantity)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Cart ID and quantity are required'
    ]);
    exit();
}

// Validate quantity
if ($data->quantity < 1) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Quantity must be at least 1'
    ]);
    exit();
}

try {
    // Verify the cart item belongs to the user
    $cartItems = $cart->getItems($userId);
    $itemExists = false;
    
    foreach ($cartItems as $item) {
        if ($item['id'] == $data->cart_id) {
            $itemExists = true;
            
            // Check if quantity exceeds stock
            if ($data->quantity > $item['stock']) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Quantity exceeds available stock',
                    'available_stock' => $item['stock']
                ]);
                exit();
            }
            break;
        }
    }
    
    if (!$itemExists) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Cart item not found'
        ]);
        exit();
    }
    
    // Update quantity
    if ($cart->updateQuantity($data->cart_id, $data->quantity)) {
        $total = $cart->getTotal($userId);
        $count = $cart->getCount($userId);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Cart updated successfully',
            'summary' => [
                'total' => $total,
                'count' => $count
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update cart'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update cart',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>