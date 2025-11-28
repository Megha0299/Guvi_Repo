<?php
require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$token = getTokenFromHeader();
if (!$token) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No token provided']);
    exit;
}

// Validate token first
$payload = validateJWT($token);
if (!$payload) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid token']);
    exit;
}

try {
    $redis = getRedisConnection();

    // Blacklist the token (set expiration to match token expiration)
    $remainingTime = $payload['exp'] - time();
    if ($remainingTime > 0) {
        $redis->setex('blacklist:' . $token, $remainingTime, '1');
    }

    echo json_encode(['success' => true, 'message' => 'Logout successful']);

} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Logout failed']);
}
?>