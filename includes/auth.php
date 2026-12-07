<?php
/**
 * includes/auth.php
 * Session start, login gate, output escaping and CSRF helpers.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,       // JavaScript cannot read the session cookie
        'samesite' => 'Lax',
        // 'secure' => true,      // enable once the site is served over HTTPS
    ]);
    session_start();
}

/** Escape text before printing it in HTML (prevents XSS). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** True when a user is logged in. */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/** Send visitors to the login page if they are not logged in. */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/** Create (once per session) and return the CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Hidden input to place inside every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Check the token that came back with a POST request. */
function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}