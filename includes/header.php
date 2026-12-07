<?php
/**
 * includes/header.php
 * Shared <head> and navigation bar. Set these BEFORE including it:
 *   $pageTitle    (string) title of the page
 *   $isPublicPage (bool)   true for login/register, which need no login
 * Every other page is protected automatically.
 */
require_once __DIR__ . '/auth.php';
$pageTitle    = $pageTitle ?? 'RossTech Expense Tracker';
$isPublicPage = $isPublicPage ?? false;
if (!$isPublicPage) {
    require_login();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | RossTech Expense Tracker</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header">
  <nav aria-label="Main navigation">
    <a class="logo" href="index.php">RossTech <span class="accent">Expense Tracker</span></a>
    <ul>
      <?php if (is_logged_in()): ?>
                <li><a href="index.php">Dashboard</a></li>
        <li><a href="expenses.php">Expenses</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
                  <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
          <li><a href="categories.php">Categories</a></li>
          <li><a href="admin-messages.php">Messages</a></li>
        <?php endif; ?>
        <li><span class="nav-user">Hi, <?= e($_SESSION['user_name']) ?></span></li>
        <li><a href="logout.php">Log out</a></li>
      <?php else: ?>
        <li><a href="login.php">Log in</a></li>
               <li><a class="nav-cta" href="register.php">Get started</a></li>
      <?php endif; ?>
      <li><button id="theme-toggle" type="button" aria-pressed="false">Light mode</button></li>
    </ul>
  </nav>
</header>

<main id="main">