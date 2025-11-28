<?php
require_once 'helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get profile
    $payload = authenticateUser();

    try {
        $mongoDb = getMongoConnection();
        $profilesCollection = $mongoDb->profiles;

        $profile = $profilesCollection->findOne(['user_id' => (int)$payload['user_id']]);

        if (!$profile) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Profile not found']);
            exit;
        }

        $response = [
            'success' => true,
            'data' => [
                'username' => $profile['username'],
                'email' => $profile['email'],
                'bio' => $profile['bio'] ?? ''
            ]
        ];

        echo json_encode($response);

    } catch (Exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve profile']);
    }

} elseif ($method === 'POST') {
    // Update profile
    $payload = authenticateUser();

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
        exit;
    }

    $email = sanitizeInput($input['email'] ?? '');
    $bio = sanitizeInput($input['bio'] ?? '');

    if (empty($email)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    try {
        $mongoDb = getMongoConnection();
        $profilesCollection = $mongoDb->profiles;

        // Update profile in MongoDB
        $result = $profilesCollection->updateOne(
            ['user_id' => (int)$payload['user_id']],
            [
                '$set' => [
                    'email' => $email,
                    'bio' => $bio,
                    'updated_at' => new MongoDB\BSON\UTCDateTime()
                ]
            ]
        );

        if ($result->getModifiedCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Profile not found or no changes made']);
            exit;
        }

        // Also update email in MySQL if changed
        $pdo = getMySQLConnection();
        $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->execute([$email, $payload['user_id']]);

        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);

    } catch (Exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
    }

} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>