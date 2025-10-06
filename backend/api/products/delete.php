<?php
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/Product.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$product = new Product($conn);

// Get product ID from query string
$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Product ID is required'
    ]);
    exit();
}

try {
    // Check if product exists
    $existingProduct = $product->getById($id);
    if (!$existingProduct) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Product not found'
        ]);
        exit();
    }

    // Delete product
    $product->id = $id;
    
    if ($product->delete()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete product'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete product',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
