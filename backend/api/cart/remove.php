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

// Get cart item ID from query string
$cartId = $_GET['id'] ?? null;

if (!$cartId) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Cart item ID is required'
    ]);
    exit();
}

try {
    // Verify the cart item belongs to the user
    $cartItems = $cart->getItems($userId);
    $itemExists = false;
    
    foreach ($cartItems as $item) {
        if ($item['id'] == $cartId) {
            $itemExists = true;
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
    
    // Remove item
    if ($cart->remove($cartId)) {
        $total = $cart->getTotal($userId);
        $count = $cart->getCount($userId);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Item removed from cart',
            'summary' => [
                'total' => $total,
                'count' => $count
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to remove item from cart'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to remove item',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
