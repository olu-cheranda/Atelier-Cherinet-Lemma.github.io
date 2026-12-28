<?php
require_once __DIR__ . '/config.php';

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'YOUR_DB_USER';
$pass = getenv('DB_PASS') ?: 'YOUR_PASSWORD';
$db   = getenv('DB_NAME') ?: 'portfolio_db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die(DEBUG ? "Database connection failed: " . $e->getMessage()
              : "Database connection failed.");
}