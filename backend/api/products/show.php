<?php
// GET single product
require_once '../../middleware/cors.php';
require_once '../../config/Database.php';
require_once '../../classes/Product.php';

$database = new Database();
$conn = $database->getConnection();
$product = new Product($conn);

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
    $productData = $product->getById($id);
    
    if ($productData) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $productData
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch product',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>