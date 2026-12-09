<?php
/**
 * includes/expense-table.php
 * Builds the user's filtered list of expenses and prints the table.
 * Needs these variables: $pdo, $userId, $search (string), $categoryId (int).
 * Used by expenses.php (first page load) and expenses-search.php (Ajax).
 * Every query is a prepared statement scoped to the logged-in user.
 */
$sql = 'SELECT e.id, e.description, e.amount, e.expense_date, c.name AS category
        FROM expenses e
        JOIN categories c ON c.id = e.category_id
        WHERE e.user_id = ?';
$params = [$userId];

if ($search !== '') {
    $sql .= ' AND e.description LIKE ?';
    // Escape % and _ so they are searched as normal characters
    $params[] = '%' . addcslashes($search, '%_\\') . '%';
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
?>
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
              <!-- Delete is a POST form with a CSRF token. expenses.js sends it with Ajax;
                   without JavaScript it still works as a normal form. -->
              <form method="post" action="expense-delete.php" class="delete-form"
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