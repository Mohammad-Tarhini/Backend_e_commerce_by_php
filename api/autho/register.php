<?php
//register
require_once '../../middleware/cors.php';
require_once '../../config/Database.php';
require_once '../../classes/User.php';

$database = new Database();
$conn = $database->getConnection();
$user = new User($conn);

// Get POST data
$data = json_decode(file_get_contents("php://input"));

// Validation
$errors = [];

if (!isset($data->username) || empty($data->username)) {
    $errors[] = 'Username is required';
}

if (!isset($data->email) || empty($data->email)) {
    $errors[] = 'Email is required';
}

if (!isset($data->password) || strlen($data->password) < 6) {
    $errors[] = 'Password must be at least 6 characters';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $errors
    ]);
    exit();
}

try {
    // Check if username exists
    if ($user->usernameExists($data->username)) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Username already exists'
        ]);
        exit();
    }
    
    // Check if email exists
    if ($user->emailExists($data->email)) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Email already exists'
        ]);
        exit();
    }
    
    // Register user
    $user->username = $data->username;
    $user->email = $data->email;
    $user->password = $data->password;
    
    if ($user->register()) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful',
            'data' => [
                'id' => $user->id
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Registration failed'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>