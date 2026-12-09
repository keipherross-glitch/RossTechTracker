<?php
/**
 * expenses.php: list the logged-in user's expenses (READ).
 * The table comes from includes/expense-table.php. js/expenses.js (jQuery)
 * reloads it with Ajax while the user types, so the page never refreshes.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

$userId = $_SESSION['user_id'];

// One-time message set by the add/edit/delete pages
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Categories for the filter dropdown
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

// Filters from the URL (?q=...&category=...)
$search     = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);

$pageTitle = 'Expenses';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Expenses</h1>
  <p>Search, filter and manage your spending</p>
</div>

<?php if ($flash): ?>
  <div class="alert alert-success" role="status"><?= e($flash) ?></div>
<?php endif; ?>

<section>
  <form method="get" action="expenses.php" class="filter-bar" id="filterForm">
    <div>
      <label for="q">Search description</label>
      <input type="search" id="q" name="q" value="<?= e($search) ?>" placeholder="e.g. Azure" autocomplete="off">
    </div>
    <div>
      <label for="category">Category</label>
      <select id="category" name="category">
        <option value="0">All categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
            <?= e($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-small">Filter</button>
    <a href="expenses.php" class="btn btn-small" id="resetFilter">Reset</a>
  </form>

  <p><a href="expense-form.php" class="btn btn-small">+ Add expense</a></p>

  <!-- Messages from Ajax actions (for example "Expense deleted.") appear here -->
  <div id="ajax-message" role="status" aria-live="polite"></div>

  <!-- The table is loaded here, and replaced by Ajax when the filters change -->
  <div id="expense-results">
    <?php require __DIR__ . '/includes/expense-table.php'; ?>
  </div>
</section>

<?php
$extraScripts = ['js/expenses.js'];   // footer.php loads these after jQuery
require __DIR__ . '/includes/footer.php';
?>