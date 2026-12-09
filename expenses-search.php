<?php
/**
 * expenses-search.php: Ajax endpoint for the Expenses page.
 * Returns only the table HTML for the current search and category filter.
 * Requires login, and only ever returns the logged-in user's own expenses.
 */
require_once __DIR__ . '/includes/auth.php';
if (!is_logged_in()) {
    http_response_code(401);
    exit('Please log in again.');
}
require_once __DIR__ . '/includes/db.php';

$userId     = $_SESSION['user_id'];
$search     = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);

header('Content-Type: text/html; charset=utf-8');
require __DIR__ . '/includes/expense-table.php';