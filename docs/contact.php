<?php
/**
 * contact.php: contact form that saves messages to the database.
 * Logged-in users can send a message to the administrator.
 * The message is stored in the `messages` table using a prepared statement.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

// One-time success message after a redirect
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Pre-fill the form with the logged-in user's details
$stmt = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$name    = $user['name'] ?? '';
$email   = $user['email'] ?? '';
$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter your name (up to 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $errors[] = 'Your message must be between 10 and 1000 characters.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO messages (name, email, body) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
        $_SESSION['flash'] = 'Thank you! Your message has been sent to the administrator.';
        header('Location: contact.php');   // redirect so a refresh does not resend the form
        exit;
    }
}

$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Contact Us</h1>
  <p>Questions about cloud, data or network services? Send us a message.</p>
</div>

<?php if ($flash): ?>
  <div class="alert alert-success" role="status"><?= e($flash) ?></div>
<?php endif; ?>

<div class="contact-layout">

  <section>
    <h2>Send a message</h2>

    <?php if ($errors): ?>
      <div class="alert alert-error" role="alert">
        <ul>
          <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="contact.php" id="contactForm">
      <?= csrf_field() ?>

      <div class="form-row">
        <div>
          <label for="name">Name <span class="required">*</span></label>
          <input type="text" id="name" name="name" maxlength="100" value="<?= e($name) ?>" required>
        </div>
        <div>
          <label for="email">Email <span class="required">*</span></label>
          <input type="email" id="email" name="email" maxlength="150" value="<?= e($email) ?>" required>
        </div>
      </div>

      <label for="message">Message <span class="required">*</span></label>
      <textarea id="message" name="message" maxlength="1000" minlength="10" required
                aria-describedby="char-count"><?= e($message) ?></textarea>
      <p id="char-count" aria-live="polite">0 / 1000</p>

      <button type="submit" class="btn" title="Send your message to the administrator">Send message</button>
    </form>
  </section>

  <div class="contact-info">
    <address class="info-card highlight">
      <div>
        <h3>Email</h3>
        <p><a href="mailto:support@rosstech.example">support@rosstech.example</a></p>
      </div>
    </address>
    <address class="info-card">
      <div>
        <h3>Services</h3>
        <p>Cloud, data and network support for businesses.</p>
      </div>
    </address>
    <address class="info-card">
      <div>
        <h3>Support hours</h3>
        <p>Monday to Friday, 8:00 AM to 5:00 PM</p>
      </div>
    </address>
  </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>