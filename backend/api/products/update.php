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

// Get PUT data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Product ID is required'
    ]);
    exit();
}

if (!isset($data->name) || !isset($data->price) || !isset($data->stock)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Name, price, and stock are required'
    ]);
    exit();
}

try {
    // Check if product exists
    $existingProduct = $product->getById($data->id);
    if (!$existingProduct) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Product not found'
        ]);
        exit();
    }

    // Update product
    $product->id = $data->id;
    $product->name = $data->name;
    $product->description = $data->description ?? '';
    $product->price = $data->price;
    $product->stock = $data->stock;
    $product->category_id = $data->category_id ?? $existingProduct['category_id'];
    
    if ($product->update()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update product'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update product',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
