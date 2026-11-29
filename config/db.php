<?php
// config/db.php
// Central place for both database connections. Every api/*.php file
// includes this instead of connecting on its own.

// ---- MySQL (structured data: users, applications) ----
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'jobconnect');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

function getMySQLConnection(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// ---- MongoDB (flexible data: job postings) ----
// Requires: pecl install mongodb  +  composer require mongodb/mongodb
require_once __DIR__ . '/../vendor/autoload.php';

function getMongoCollection(): MongoDB\Collection {
    static $collection = null;
    if ($collection === null) {
        $mongoUri = getenv('MONGO_URI') ?: "mongodb://localhost:27017";
        $client = new MongoDB\Client($mongoUri);
        $dbName = getenv('MONGO_DB') ?: 'jobconnect';
        $collectionName = getenv('MONGO_COLLECTION') ?: 'job_postings';
        $collection = $client->$dbName->$collectionName;
    }
    return $collection;
}

// ---- Shared helpers ----
function jsonResponse($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getJsonInput(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return $data ?? [];
}

session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}
