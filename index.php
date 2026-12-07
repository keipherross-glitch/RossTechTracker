<?php
/**
 * index.php: home page / dashboard (login required).
 * Shows the logged-in user's spending summary:
 *   - stat cards (total spent, this month, number of expenses)
 *   - spending by category
 *   - five most recent expenses
 * Every query is a prepared statement filtered by the user's id.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();                       // visitors who are not logged in go to login.php
require_once __DIR__ . '/includes/db.php';

$userId = $_SESSION['user_id'];

// 1. Overall total and number of expenses
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt, COALESCE(SUM(amount), 0) AS total
                       FROM expenses WHERE user_id = ?');
$stmt->execute([$userId]);
$overall = $stmt->fetch();

// 2. Total for the current month
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) AS total
                       FROM expenses
                       WHERE user_id = ? AND expense_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')");
$stmt->execute([$userId]);
$monthTotal = $stmt->fetch()['total'];

// 3. Spending per category (biggest first)
$stmt = $pdo->prepare('SELECT c.name, SUM(e.amount) AS total
                       FROM expenses e
                       JOIN categories c ON c.id = e.category_id
                       WHERE e.user_id = ?
                       GROUP BY c.id, c.name
                       ORDER BY total DESC');
$stmt->execute([$userId]);
$byCategory = $stmt->fetchAll();

// 4. Five most recent expenses
$stmt = $pdo->prepare('SELECT e.description, e.amount, e.expense_date, c.name AS category
                       FROM expenses e
                       JOIN categories c ON c.id = e.category_id
                       WHERE e.user_id = ?
                       ORDER BY e.expense_date DESC, e.id DESC
                       LIMIT 5');
$stmt->execute([$userId]);
$recent = $stmt->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Welcome, <?= e($_SESSION['user_name']) ?></h1>
  <p>Your IT spending at a glance</p>
</div>

<!-- Stat cards -->
<div class="stats">
  <div class="stat">
    <p class="stat-value">$<?= number_format((float) $overall['total'], 2) ?></p>
    <p class="stat-label">Total spent</p>
  </div>
  <div class="stat">
    <p class="stat-value">$<?= number_format((float) $monthTotal, 2) ?></p>
    <p class="stat-label">This month</p>
  </div>
  <div class="stat">
    <p class="stat-value"><?= (int) $overall['cnt'] ?></p>
    <p class="stat-label">Expenses logged</p>
  </div>
</div>

<?php if ((int) $overall['cnt'] === 0): ?>

  <!-- Empty state: shown until the first expense is added -->
  <section>
    <h2>No expenses yet</h2>
    <p>Once you add your first expense, your totals and category breakdown will appear here.</p>
    <p><a href="expense-form.php" class="btn btn-small">+ Add your first expense</a></p>
  </section>

<?php else: ?>

  <section>
    <h2>Spending by category</h2>
    <div class="table-wrap">
      <table>
        <caption>Total spent in each category</caption>
        <thead>
          <tr><th scope="col">Category</th><th scope="col" class="num">Total</th></tr>
        </thead>
        <tbody>
          <?php foreach ($byCategory as $row): ?>
            <tr>
              <td><?= e($row['name']) ?></td>
              <td class="num">$<?= number_format((float) $row['total'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section>
    <h2>Recent expenses</h2>
    <div class="table-wrap">
      <table>
        <caption>Your five most recent expenses</caption>
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Description</th>
            <th scope="col">Category</th>
            <th scope="col" class="num">Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $row): ?>
            <tr>
              <td><?= e(date('d M Y', strtotime($row['expense_date']))) ?></td>
              <td><?= e($row['description']) ?></td>
              <td><?= e($row['category']) ?></td>
              <td class="num">$<?= number_format((float) $row['amount'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p><a href="expenses.php" class="btn btn-small" title="See every expense with search and filters">View all expenses</a></p>
  </section>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>