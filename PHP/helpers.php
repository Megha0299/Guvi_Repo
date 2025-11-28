<?php
require_once 'config.php';

// Basic JWT implementation (for production, use firebase/php-jwt library)
function base64UrlEncode($data) {
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
}

function base64UrlDecode($data) {
    return base64_decode(str_replace(['-', '_'], ['+', '/'], $data));
}

function generateJWT($payload) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $headerEncoded = base64UrlEncode($header);

    $payloadEncoded = base64UrlEncode(json_encode($payload));

    $signature = hash_hmac('sha256', $headerEncoded . "." . $payloadEncoded, JWT_SECRET, true);
    $signatureEncoded = base64UrlEncode($signature);

    return $headerEncoded . "." . $payloadEncoded . "." . $signatureEncoded;
}

function validateJWT($jwt) {
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) {
        return false;
    }

    $header = $parts[0];
    $payload = $parts[1];
    $signature = $parts[2];

    $expectedSignature = hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true);
    $expectedSignatureEncoded = base64UrlEncode($expectedSignature);

    if ($signature !== $expectedSignatureEncoded) {
        return false;
    }

    $payloadDecoded = json_decode(base64UrlDecode($payload), true);
    if ($payloadDecoded['exp'] < time()) {
        return false;
    }

    return $payloadDecoded;
}

function getTokenFromHeader() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function authenticateUser() {
    $token = getTokenFromHeader();
    if (!$token) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'No token provided']);
        exit;
    }

    $redis = getRedisConnection();
    if ($redis->exists('blacklist:' . $token)) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Token is blacklisted']);
        exit;
    }

    $payload = validateJWT($token);
    if (!$payload) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Invalid token']);
        exit;
    }

    return $payload;
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>