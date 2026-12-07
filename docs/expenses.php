<?php
/**
 * expenses.php: list the logged-in user's expenses (READ).
 * Supports searching by description and filtering by category.
 * All queries are prepared statements scoped to the user's id.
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

// Build the query step by step, adding a condition only when a filter is used
$sql = 'SELECT e.id, e.description, e.amount, e.expense_date, c.name AS category
        FROM expenses e
        JOIN categories c ON c.id = e.category_id
        WHERE e.user_id = ?';
$params = [$userId];

if ($search !== '') {
    $sql .= ' AND e.description LIKE ?';
    $params[] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $sql .= ' AND e.category_id = ?';
    $params[] = $categoryId;
}
$sql .= ' ORDER BY e.expense_date DESC, e.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll();

$total = array_sum(array_map('floatval', array_column($expenses, 'amount')));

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
  <form method="get" action="expenses.php" class="filter-bar">
    <div>
      <label for="q">Search description</label>
      <input type="search" id="q" name="q" value="<?= e($search) ?>" placeholder="e.g. Azure">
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
    <a href="expenses.php" class="btn btn-small">Reset</a>
  </form>

  <p><a href="expense-form.php" class="btn btn-small">+ Add expense</a></p>

  <?php if (!$expenses): ?>
    <p>No expenses found.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <caption>Showing <?= count($expenses) ?> expense(s), total $<?= number_format($total, 2) ?></caption>
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Description</th>
            <th scope="col">Category</th>
            <th scope="col" class="num">Amount</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($expenses as $row): ?>
            <tr>
              <td><?= e(date('d M Y', strtotime($row['expense_date']))) ?></td>
              <td><?= e($row['description']) ?></td>
              <td><?= e($row['category']) ?></td>
              <td class="num">$<?= number_format((float) $row['amount'], 2) ?></td>
              <td class="table-actions">
                <a href="expense-form.php?id=<?= (int) $row['id'] ?>" class="btn btn-small"
                   title="Edit this expense">Edit</a>
                <!-- Delete is a POST form with a CSRF token, never a plain link -->
                <form method="post" action="expense-delete.php"
                      onsubmit="return confirm('Delete this expense?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button type="submit" class="btn btn-small btn-danger" title="Delete this expense">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>