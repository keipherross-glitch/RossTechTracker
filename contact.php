<?php
/**
 * contact.php: contact form that saves messages to the database.
 * Logged-in users can send a message to the administrator.
 * The message is stored in the `messages` table using a prepared statement.
 * A hidden "honeypot" field catches simple spam bots.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

// Allowed topics (the dropdown is checked against this list on the server)
$topics = ['General', 'Cloud', 'Data', 'Network', 'Expense tracker help'];

// One-time success message after a redirect
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Pre-fill the form with the logged-in user's details
$stmt = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$name    = $user['name'] ?? '';
$email   = $user['email'] ?? '';
$topic   = 'General';
$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Honeypot: real users never see or fill this field, bots often do
    if (!empty($_POST['website'])) {
        $_SESSION['flash'] = 'Thank you! Your message has been sent to the administrator.';
        header('Location: contact.php');
        exit;
    }

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $topic   = $_POST['topic'] ?? '';
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter your name (up to 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!in_array($topic, $topics, true)) {
        $errors[] = 'Please choose a topic.';
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $errors[] = 'Your message must be between 10 and 1000 characters.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO messages (name, email, topic, body) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $topic, $message]);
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
    <p class="field-hint">Fields marked <span class="required">*</span> are required.</p>

    <?php if ($errors): ?>
      <div class="alert alert-error" role="alert">
        <ul>
          <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="contact.php" id="contactForm">
      <?= csrf_field() ?>

      <!-- Honeypot: hidden from people, visible to simple bots -->
      <div class="hp" aria-hidden="true">
        <label for="website">Leave this field empty</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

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

      <label for="topic">Topic <span class="required">*</span></label>
      <select id="topic" name="topic" required>
        <?php foreach ($topics as $t): ?>
          <option value="<?= e($t) ?>" <?= $topic === $t ? 'selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="message">Message <span class="required">*</span></label>
      <textarea id="message" name="message" maxlength="1000" minlength="10" required
                placeholder="Tell us how we can help..."
                aria-describedby="char-count"><?= e($message) ?></textarea>
      <p id="char-count" aria-live="polite">0 / 1000</p>

      <button type="submit" class="btn" title="Send your message to the administrator">Send message</button>
    </form>
  </section>

  <div class="contact-info">
    <address class="info-card highlight">
      <svg class="icon" aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
      <div>
        <h3>Email</h3>
        <p><a href="mailto:support@rosstech.example">support@rosstech.example</a></p>
      </div>
    </address>

    <address class="info-card">
      <svg class="icon" aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
      <div>
        <h3>Services</h3>
        <p>Cloud, data and network support for businesses.</p>
      </div>
    </address>

    <address class="info-card">
      <svg class="icon" aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      <div>
        <h3>Support hours</h3>
        <p>Monday to Friday, 8:00 AM to 5:00 PM</p>
      </div>
    </address>

    <address class="info-card">
      <svg class="icon" aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
      <div>
        <h3>Response time</h3>
        <p>We reply within one business day.</p>
      </div>
    </address>
  </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>