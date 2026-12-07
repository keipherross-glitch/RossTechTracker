<?php
/**
 * expense-delete.php: deletes one expense (DELETE).
 * Accepts POST only, requires a valid CSRF token, and the
 * WHERE clause makes sure users can only delete their own rows.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

// Typing the address in the browser (a GET request) does nothing
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: expenses.php');
    exit;
}

if (!csrf_valid()) {
    $_SESSION['flash'] = 'Your session expired. Please try again.';
    header('Location: expenses.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);

$_SESSION['flash'] = $stmt->rowCount() > 0 ? 'Expense deleted.' : 'Expense not found.';
header('Location: expenses.php');
exit;