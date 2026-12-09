<?php
/**
 * includes/config.php
 * Database credentials and the MySQLi connection ($link) with automatic failover.
 * db.php reuses the DB_* constants chosen here for the PDO connection.
 *
 * Order of preference:
 *   1. Local XAMPP database (only tried when running on localhost)
 *   2. Aiven MySQL (used when the local database is down, and on the live site)
 * DB_SOURCE tells the rest of the site which one is active: 'local' or 'aiven'.
 */
$onLocalhost = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);

/* Database credentials, in the order they are tried */
$databases = [];
if ($onLocalhost) {
    $databases['local'] = [
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'name' => 'rosstech_expenses',
        'port' => 3306,
        'ssl'  => false,
    ];
}
$databases['aiven'] = [
    'host' => 'rosstech-mysql-nickgroverross-f3f5.i.aivencloud.com',
    'user' => 'avnadmin',
    'pass' => 'AVNS_wiiBT8MrS8EKqPEi_bo',
    'name' => 'defaultdb',
    'port' => 22561,
    'ssl'  => true,     // Aiven requires an encrypted connection
];

/* Attempt to connect to MySQL: first working database wins */
mysqli_report(MYSQLI_REPORT_OFF);          // errors are handled below
$link = null;
$lastError = '';

foreach ($databases as $source => $db) {
    $try = mysqli_init();
    mysqli_options($try, MYSQLI_OPT_CONNECT_TIMEOUT, 3);   // do not wait long on a dead server
    if ($db['ssl']) {
        mysqli_ssl_set($try, null, null, null, null, null);
    }
    $ok = @mysqli_real_connect(
        $try, $db['host'], $db['user'], $db['pass'], $db['name'], $db['port'],
        null, $db['ssl'] ? MYSQLI_CLIENT_SSL : 0
    );

    if ($ok) {
        $link = $try;
        define('DB_SOURCE',   $source);
        define('DB_HOST',     $db['host']);
        define('DB_USERNAME', $db['user']);
        define('DB_PASSWORD', $db['pass']);
        define('DB_NAME',     $db['name']);
        define('DB_PORT',     $db['port']);
        define('DB_SSL',      $db['ssl']);
        define('DB_SSL_CA',   '');
        break;
    }

    $lastError = $source . ': ' . mysqli_connect_error();
    error_log('MySQL connect error (' . $lastError . ')');
}

// Check connection
if ($link === null) {
    http_response_code(500);
    // Show the real error only when running on your own computer
    die($onLocalhost
        ? 'ERROR: Could not connect. ' . htmlspecialchars($lastError)
        : 'Database connection failed. Please try again later.');
}
mysqli_set_charset($link, 'utf8mb4');

/*
 * The two databases hold different data, so a login from one is not valid on the other.
 * If the active database changed since the user logged in, send them to log in again.
 */
if (session_status() === PHP_SESSION_ACTIVE) {
    $changed = isset($_SESSION['db_source']) && $_SESSION['db_source'] !== DB_SOURCE;
    if ($changed) {
        $_SESSION = [];
    }
    $_SESSION['db_source'] = DB_SOURCE;
    if ($changed) {
        header('Location: login.php');
        exit;
    }
}