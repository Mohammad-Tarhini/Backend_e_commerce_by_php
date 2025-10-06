<?php
//create product (admin only)
require_once '../../middleware/cors.php';
require_once '../../middleware/auth.php';
require_once '../../config/Database.php';
require_once '../../classes/Product.php';

// Require authentication
$userId = requireAuth();

$database = new Database();
$conn = $database->getConnection();
$product = new Product($conn);

// Get POST data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if (!isset($data->name) || !isset($data->price) || !isset($data->stock)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Name, price, and stock are required'
    ]);
    exit();
}

try {
    $product->name = $data->name;
    $product->description = $data->description ?? '';
    $product->price = $data->price;
    $product->stock = $data->stock;
    $product->category_id = $data->category_id ?? 1;
    $product->image = $data->image ?? 'default.jpg';
    
    if ($product->create()) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => [
                'id' => $product->id
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create product'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create product',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>