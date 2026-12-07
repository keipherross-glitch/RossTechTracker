<?php
/**
 * includes/config.php
 * Database settings. Values come from environment variables when they exist
 * (Render), otherwise they fall back to the local XAMPP defaults.
 * No secrets are stored in this file, so it is safe to commit.
 */
return [
    'host'   => getenv('DB_HOST') ?: 'localhost',
    'port'   => getenv('DB_PORT') ?: '3306',
    'name'   => getenv('DB_NAME') ?: 'rosstech_expenses',
    'user'   => getenv('DB_USER') ?: 'root',
    'pass'   => getenv('DB_PASS') ?: '',
    'ssl_ca' => getenv('DB_SSL_CA') ?: '',   // path to Aiven's CA file; empty on XAMPP
];