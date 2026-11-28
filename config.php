<?php
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'qurbanku');

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_secure', '0');
    session_start();
}

define('RATE_LIMIT_WINDOW', 300); // 5 minutes

define('RATE_LIMIT_MAX_ATTEMPTS', 5);

function checkRateLimit($ip) {
    $attempts = getFailedAttempts($ip);
    $now = now();
    $windowStart = $now - RATE_LIMIT_WINDOW * 1000;
    
    foreach ($attempts as $attempt) {
        if ($attempt > $windowStart) {
            return count($attempts);
        }
    }
    
    return 0;
}

function addFailedAttempt($ip) {
    $pdo = getDB();
    $now = now();
    $pdo->prepare("INSERT INTO rate_limit (ip, timestamp) VALUES (?, ?)")->execute([$ip, $now]);
}

function getFailedAttempts($ip) {
    $pdo = getDB();
    $now = now();
    $stmt = $pdo->prepare("SELECT timestamp FROM rate_limit WHERE ip = ? AND timestamp > ?");
    $stmt->execute([$ip, $now - RATE_LIMIT_WINDOW * 1000]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function clearFailedAttempts($ip) {
    $pdo = getDB();
    $pdo->prepare("DELETE FROM rate_limit WHERE ip = ?")->execute([$ip]);
}

function cleanupRateLimit() {
    $pdo = getDB();
    $now = now();
    $pdo->prepare("DELETE FROM rate_limit WHERE timestamp <= ?")->execute([$now - RATE_LIMIT_WINDOW * 1000]);
}

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            jsonResponse(['status' => 'error', 'message' => 'Koneksi database gagal.']);
        }
    }
    return $pdo;
}

function jsonResponse($data) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    echo json_encode($data);
    exit;
}

function safeString($val) {
    return $val === null || $val === false ? '' : trim((string)$val);
}

function safeNumber($val, $default = 0) {
    if ($val === null || $val === '') return (int)$default;
    $clean = str_replace(['.', ','], '', (string)$val);
    if (!is_numeric($clean)) return (int)$default;
    return (int)$clean;
}

function generateId($prefix) {
    return $prefix . '-' . round(microtime(true) * 1000) . '-' . rand(0, 99999);
}

function now() {
    return (int)(microtime(true) * 1000);
}
