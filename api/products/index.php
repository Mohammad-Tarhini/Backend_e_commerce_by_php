<?php
// GET all products
require_once '../../middleware/cors.php';
require_once '../../config/Database.php';
require_once '../../classes/Product.php';

$database = new Database();
$conn = $database->getConnection();
$product = new Product($conn);

// Get query parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = $_GET['page'] ?? 1;
$perPage = $_GET['per_page'] ?? 12;

try {
    if ($search) {
        $products = $product->search($search);
    } elseif ($category) {
        $products = $product->getByCategory($category);
    } else {
        $products = $product->getPaginated($page, $perPage);
    }
    
    $total = $product->getCount();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $products,
        'pagination' => [
            'page' => (int)$page,
            'per_page' => (int)$perPage,
            'total' => $total,
            'total_pages' => ceil($total / $perPage)
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch products',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>

