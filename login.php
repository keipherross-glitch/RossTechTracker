<?php
/**
 * login.php
 * Entry point of the site. Verifies email + password against the database.
 * Uses the same generic error for "no such user" and "wrong password"
 * so attackers cannot learn which emails are registered.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, role, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);          // prevents session fixation
            $_SESSION['user_id']   = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            header('Location: index.php');
            exit;
        }
        $error = 'Incorrect email or password.';
    }
}

$pageTitle = 'Log in';
$isPublicPage = true;
require __DIR__ . '/includes/header.php';
?>

<div class="auth-split">

  <!-- Left: hero text and photo -->
  <div class="auth-hero">
    <h1>Take control of your IT spending.</h1>
    <p>
      Log cloud, data and network costs in one secure place, and see exactly
      where the money goes.
    </p>
    <ul class="auth-points">
      <li>Log expenses in seconds</li>
      <li>See spending by category at a glance</li>
      <li>Your records stay private to your account</li>
    </ul>
    <img class="hero-img" src="images/Login-hero.avif"
         alt="Laptop showing a spending dashboard" width="560" height="360">
  </div>

  <!-- Right: login card -->
  <section class="auth-card">
    <h2>Log in</h2>

    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success" role="status">Account created. You can log in now.</div>
    <?php endif; ?>
    <?php if (isset($_GET['loggedout'])): ?>
      <div class="alert alert-success" role="status">You have been logged out.</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <?= csrf_field() ?>

      <label for="email">Email <span class="required">*</span></label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>

      <label for="password">Password <span class="required">*</span></label>
      <input type="password" id="password" name="password" required>

      <button type="submit" class="btn">Log in</button>
    </form>

    <p class="auth-note">New here? <a href="register.php">Create an account</a></p>
  </section>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>