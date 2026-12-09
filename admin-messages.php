<?php
/**
 * admin-messages.php: lets an administrator read contact form messages.
 * Only users whose role is 'admin' may open this page.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

// Role check: logged-in staff users are refused
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    $pageTitle = 'Access denied';
    require __DIR__ . '/includes/header.php';
    echo '<section><h1>Access denied</h1><p>This page is for administrators only.</p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Newest messages first
$messages = $pdo->query('SELECT id, name, email, topic, body, created_at
                         FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'Messages';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Contact Messages</h1>
  <p><?= count($messages) ?> message(s) received</p>
</div>

<section>
  <?php if (!$messages): ?>
    <p>No messages yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <caption>Messages sent through the contact form</caption>
        <thead>
          <tr>
            <th scope="col">Received</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Topic</th>
            <th scope="col">Message</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
            <tr>
              <td><?= e(date('d M Y, H:i', strtotime($m['created_at']))) ?></td>
              <td><?= e($m['name']) ?></td>
              <td><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></td>
              <td><?= e($m['topic']) ?></td>
              <td><?= nl2br(e($m['body'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>