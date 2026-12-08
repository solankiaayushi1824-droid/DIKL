<?php
declare(strict_types=1);

/**
 * DIKL database connection.
 *
 * Local XAMPP/WAMP defaults: host 127.0.0.1, port 3306, database dikl,
 * user root and an empty password. Change the defaults below for your local
 * setup, or set DIKL_DB_HOST, DIKL_DB_PORT, DIKL_DB_NAME, DIKL_DB_USER and
 * DIKL_DB_PASSWORD in the web server environment. Use a dedicated database
 * account and a strong password outside a local development environment.
 *
 * Include this file with require_once; it provides the PDO instance $pdo.
 */
$dbHost = getenv('DIKL_DB_HOST') !== false ? getenv('DIKL_DB_HOST') : '127.0.0.1';
$dbPort = getenv('DIKL_DB_PORT') !== false ? getenv('DIKL_DB_PORT') : '3306';
$dbName = getenv('DIKL_DB_NAME') !== false ? getenv('DIKL_DB_NAME') : 'dikl';
$dbUser = getenv('DIKL_DB_USER') !== false ? getenv('DIKL_DB_USER') : 'root';
$dbPassword = getenv('DIKL_DB_PASSWORD') !== false ? getenv('DIKL_DB_PASSWORD') : '';

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    // Log details on the server only; do not expose connection details to visitors.
    error_log('DIKL database connection failed: ' . $exception->getMessage());
    http_response_code(503);
    exit('Database connection unavailable. Please check the server configuration.');
}
