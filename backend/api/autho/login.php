<?php
require_once '../../middleware/cors.php';
require_once '../../middleware/autho.php';
require_once '../../config/Database.php';
require_once '../../classes/User.php';

$database = new Database();
$conn = $database->getConnection();
$user = new User($conn);

// Get POST data
$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Username and password are required'
    ]);
    exit();
}

try {
    if ($user->login($data->username, $data->password)) {
        // Generate token
        $token = generateToken($user->id, $user->username, $user->role);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'token' => $token
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Login failed',
        'error' => $e->getMessage()
    ]);
}

$database->close();
?>
