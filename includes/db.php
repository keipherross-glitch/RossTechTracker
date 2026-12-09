<?php
/**
 * includes/db.php
 * Creates one PDO connection ($pdo) shared by every page.
 * Uses the DB_* constants defined in config.php.
 */
require_once __DIR__ . '/config.php';   // defines DB_* constants and the MySQLi $link

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows come back as arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
];

// When a CA file is configured (Aiven), connect over SSL
if (DB_SSL_CA !== '') {
    $options[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USERNAME,
        DB_PASSWORD,
        $options
    );
} catch (PDOException $e) {
    // Never show raw database errors to visitors.
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please try again later.');
}