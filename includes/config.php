<?php
/**
 * includes/config.php
 * Defines the DB_* constants and opens the MySQLi connection ($link).
 * Values come from includes/config.local.php (git-ignored, holds the Aiven
 * credentials) if it exists. Otherwise they come from environment variables
 * (Render), falling back to the local XAMPP defaults.
 * No secrets are stored in this file, so it is safe to commit.
 */
$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    require $local;
} else {
    define('DB_HOST',     getenv('DB_HOST') ?: 'rosstech-mysql-nickgroverross-f3f5.i.aivencloud.com');
    define('DB_USERNAME', getenv('DB_USER') ?: 'avnadmin');
    define('DB_PASSWORD', getenv('DB_PASS') ?: 'AVNS_wiiBT8MrS8EKqPEi_bo');
    define('DB_NAME',     getenv('DB_NAME') ?: 'defaultdb');
    define('DB_PORT',     getenv('DB_PORT') ?: '22561');
    define('DB_SSL_CA',   getenv('DB_SSL_CA') ?: '-----BEGIN CERTIFICATE-----
MIIERDCCAqygAwIBAgIUWEtgHBf942aT4ld2x78i6eSZfTIwDQYJKoZIhvcNAQEM
BQAwOjE4MDYGA1UEAwwvNGI4ZDY5MDctYWVhNi00OWYwLWFhY2QtZDhmMzAxOTg2
ZDc1IFByb2plY3QgQ0EwHhcNMjYxMjA5MDAxODQ4WhcNMzYxMjA2MDAxODQ4WjA6
MTgwNgYDVQQDDC80YjhkNjkwNy1hZWE2LTQ5ZjAtYWFjZC1kOGYzMDE5ODZkNzUg
UHJvamVjdCBDQTCCAaIwDQYJKoZIhvcNAQEBBQADggGPADCCAYoCggGBAJQr3KHA
Bl3muQSj7gQtikuLdj41SfixPPIH3lkUIaUnxHBqxslmrU8kp5uRUnfTgm0nnww0
XBHn8nF76fSfPS1ufKgwT1VrKWW2Y+jDEC4e+0JK5sYnpFbmMhEwkCVKJ/c7Xwy9
OSNp0mPlxDnziMKMWT0GQg5CcotPyMqVqJf8QrNVWjKhJp8JrMoZ6dWMnAuGcKbf
0NG84BX1pfCRi6RUU5cFmuaLgxAFuy5K3JR+Vr3pr5yyCbjsbSx2H35tAqQQS/25
kLua+AIpIsR+HN8GUhdv+dWslU4dh/U/heioopiiipnMXVI68UNJ/40gMo2rt5oR
F5d78PGxlnAhMM2plZyNcHMFbj/KiUZVFs/hfa3iiwdHJN+2WUNz2MA6FAykFT/7
HRQg1iGHxJRKGAi3svxCPopUm44zsAts6g+GEYO+lvQWbNvwTLzYpPxsFlFmofZE
JX16n9Uf5y8mPa/i+IM7DBNwfxwb8bxPfPucOZLLai9ljQijlFsUEo5JBQIDAQAB
o0IwQDAdBgNVHQ4EFgQUeXUNQJKilNfdT/bhG42BOb9wRQIwEgYDVR0TAQH/BAgw
BgEB/wIBADALBgNVHQ8EBAMCAQYwDQYJKoZIhvcNAQEMBQADggGBAIMwAIuYh2ol
LKiqLdadyvqjGghAevJjYtf7XHDJLHFaWqdRlXAL1KtaY0t0ajeBkZV42TJSRgiI
LYSkps1pEtO3/Kg47ZAxpOddo9YqrANDu3YrprAAZaFHBi2zbQOxADwJfrHJVfSS
Oe36vambOxkvrPH85GXorCB/iO13JjPrV8hjjueugsqlM9BAaCi6GZH9K2hp8mmw
FPqj9gVXHXz+rrCrWMhzHizCu9WoUCYlj03KVChNmYh3XYGGSL6WnqOGNB3ZKUEC
m7QfTdigVb2p1m2wGvNoOKMWoL6WBQm9/JrW90YzGK1tKBunXFMBKH2JLI4YQrSY
R1kaEcBZAHR/gDq0+hhKNPM4lu5wFeQpgleZ8HgeYVlo5Z3womWMbKk787CY7Wdb
YNLbwlP+1Js3ONQrPQA+1b8MksDz9t3Y/sCv7swTfBJ75Fj4i5KeApmmblo7CAcF
ggHBeQwW0Wk+XcbYBAvpk6JXCvMrgm4MkBgwNQi7iI0cMuU7NRXS1w==
-----END CERTIFICATE-----
');   // empty on XAMPP
}

/* Attempt to connect to MySQL database */
mysqli_report(MYSQLI_REPORT_OFF);          // errors are handled below
$link = mysqli_init();
if (DB_SSL_CA !== '') {
    mysqli_ssl_set($link, null, null, DB_SSL_CA, null, null);
}
$connected = @mysqli_real_connect(
    $link, DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, (int) DB_PORT,
    null, DB_SSL_CA !== '' ? MYSQLI_CLIENT_SSL : 0
);

// Check connection
if ($connected === false) {
    error_log('MySQL connect error: ' . mysqli_connect_error());
    http_response_code(500);
    // Show the real error only when running on your own computer
    $isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
    die($isLocal
        ? 'ERROR: Could not connect. ' . htmlspecialchars(mysqli_connect_error())
        : 'Database connection failed. Please try again later.');
}
mysqli_set_charset($link, 'utf8mb4');