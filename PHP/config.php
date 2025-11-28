<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// MySQL Configuration
define('MYSQL_HOST', 'localhost');
define('MYSQL_DB', 'guvi_db');
define('MYSQL_USER', 'root');
define('MYSQL_PASS', '');

// MongoDB Configuration
define('MONGO_HOST', 'localhost');
define('MONGO_DB', 'guvi_mongo');
define('MONGO_PORT', 27017);

// Redis Configuration
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);

// JWT Secret Key
define('JWT_SECRET', 'your-secret-key-here-change-in-production');

// Function to get MySQL PDO connection
function getMySQLConnection() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DB . ";charset=utf8mb4";
            $pdo = new PDO($dsn, MYSQL_USER, MYSQL_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
    }
    return $pdo;
}

// Function to get MongoDB connection
function getMongoConnection() {
    static $mongoClient = null;
    if ($mongoClient === null) {
        try {
            $mongoClient = new MongoDB\Client("mongodb://" . MONGO_HOST . ":" . MONGO_PORT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'MongoDB connection failed']);
            exit;
        }
    }
    return $mongoClient->selectDatabase(MONGO_DB);
}

// Function to get Redis connection
function getRedisConnection() {
    static $redis = null;
    if ($redis === null) {
        try {
            $redis = new Redis();
            $redis->connect(REDIS_HOST, REDIS_PORT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Redis connection failed']);
            exit;
        }
    }
    return $redis;
}
?>