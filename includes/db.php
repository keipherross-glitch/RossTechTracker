<?php
/**
 * includes/db.php
 * Creates one PDO connection ($pdo) shared by every page.
 * Works with local XAMPP and with Aiven (which needs a port and SSL).
 * Credentials come from includes/config.php.
 */
$config = require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows come back as arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
];

// When a CA file is configured (Aiven), connect over SSL
if ($config['ssl_ca'] !== '') {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $config['ssl_ca'];
}

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};port={$config['port']};dbname={$config['name']};charset=utf8mb4",
        $config['user'],
        $config['pass'],
        $options
    );
} catch (PDOException $e) {
    // Never show raw database errors to visitors.
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please try again later.');
}