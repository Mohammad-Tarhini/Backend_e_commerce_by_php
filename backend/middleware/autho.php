<?php
function authenticate() {
    // Get authorization header
    $headers = apache_request_headers();
    
    if (!isset($headers['Authorization'])) {
        return null;
    }
    
    $authHeader = $headers['Authorization'];
    $token = str_replace('Bearer ', '', $authHeader);
    
    // In production, verify JWT token here
    // For now, decode simple token
    $userId = verifyToken($token);
    
    return $userId;
}

function verifyToken($token) {
    // Simple token verification (use JWT in production)
    // This is just for demonstration
    $decoded = base64_decode($token);
    $data = json_decode($decoded, true);
    
    if ($data && isset($data['user_id'])) {
        return $data['user_id'];
    }
    
    return null;
}

function generateToken($userId, $username, $role) {
    // Simple token generation (use JWT in production)
    $data = [
        'user_id' => $userId,
        'username' => $username,
        'role' => $role,
        'exp' => time() + (86400 * 7) // 7 days
    ];
    
    return base64_encode(json_encode($data));
}

function requireAuth() {
    $userId = authenticate();
    
    if (!$userId) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized'
        ]);
        exit();
    }
    
    return $userId;
}
?>