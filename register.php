<?php
/**
 * register.php
 * Creates a new staff account. Validates input on the server,
 * checks the email is unused, hashes the password, then inserts.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter your name (up to 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        // Is the email already registered? (prepared statement)
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'That email is already registered.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT); // never store the plain password
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hash]);
        header('Location: login.php?registered=1');
        exit;
    }
}

$pageTitle = 'Register';
$isPublicPage = true;
require __DIR__ . '/includes/header.php';
?>

<section class="auth-card">
  <h1>Create your account</h1>

  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
      <ul>
        <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="register.php" id="registerForm">
    <?= csrf_field() ?>

    <div class="form-row">
      <div>
        <label for="name">Full name <span class="required">*</span></label>
        <input type="text" id="name" name="name" maxlength="100" value="<?= e($name) ?>" required>
      </div>
      <div>
        <label for="email">Email <span class="required">*</span></label>
        <input type="email" id="email" name="email" maxlength="150" value="<?= e($email) ?>" required>
      </div>
    </div>

    <div class="form-row">
      <div>
        <label for="password">Password <span class="required">*</span></label>
        <input type="password" id="password" name="password" minlength="8" required aria-describedby="pwHelp">
        <p id="pwHelp" class="field-hint">At least 8 characters.</p>
      </div>
      <div>
        <label for="confirm">Confirm password <span class="required">*</span></label>
        <input type="password" id="confirm" name="confirm" required aria-describedby="confirm-error">
        <p id="confirm-error" class="field-error" aria-live="polite"></p>
      </div>
    </div>

    <button type="submit" class="btn">Register</button>
  </form>

  <p class="auth-note">Already have an account? <a href="login.php">Log in</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>