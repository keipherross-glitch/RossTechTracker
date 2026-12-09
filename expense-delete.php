<?php
/**
 * expense-delete.php: deletes one expense (DELETE).
 * Accepts POST only and requires a valid CSRF token. The WHERE clause makes
 * sure users can only delete their own rows.
 * Answers with JSON when called by jQuery (Ajax), or redirects for a normal form post.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

/** Send the result back in the right format, then stop. */
function finish(bool $ok, string $message, bool $isAjax): void
{
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => $ok, 'message' => $message]);
    } else {
        $_SESSION['flash'] = $message;
        header('Location: expenses.php');
    }
    exit;
}

// Typing the address in the browser (a GET request) does nothing
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: expenses.php');
    exit;
}

if (!csrf_valid()) {
    finish(false, 'Your session expired. Please reload the page.', $isAjax);
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);

if ($stmt->rowCount() > 0) {
    finish(true, 'Expense deleted.', $isAjax);
}
finish(false, 'Expense not found.', $isAjax);