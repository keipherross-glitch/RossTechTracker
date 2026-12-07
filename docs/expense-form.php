<?php
/**
 * expense-form.php: add a new expense (CREATE) or edit one (UPDATE).
 * Adding:  expense-form.php
 * Editing: expense-form.php?id=5
 * An expense can only be edited by the user who owns it.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

$userId  = $_SESSION['user_id'];
$id      = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$editing = $id > 0;

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$validCategoryIds = array_map('intval', array_column($categories, 'id'));

// Default values for a blank form
$data = [
    'description'  => '',
    'amount'       => '',
    'expense_date' => date('Y-m-d'),
    'category_id'  => 0,
];

// Editing: load the existing row, but only if it belongs to this user
if ($editing) {
    $stmt = $pdo->prepare('SELECT description, amount, expense_date, category_id
                           FROM expenses WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    $row = $stmt->fetch();
    if (!$row) {
        $_SESSION['flash'] = 'Expense not found.';
        header('Location: expenses.php');
        exit;
    }
    $data = $row;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    $data['description']  = trim($_POST['description'] ?? '');
    $data['amount']       = trim($_POST['amount'] ?? '');
    $data['expense_date'] = trim($_POST['expense_date'] ?? '');
    $data['category_id']  = (int) ($_POST['category_id'] ?? 0);

    // Server-side validation (never trust the browser alone)
    if ($data['description'] === '' || mb_strlen($data['description']) > 255) {
        $errors[] = 'Description is required (up to 255 characters).';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $data['amount']) || (float) $data['amount'] <= 0) {
        $errors[] = 'Amount must be a positive number with up to 2 decimal places.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $data['expense_date']);
    if (!$date || $date->format('Y-m-d') !== $data['expense_date']) {
        $errors[] = 'Please enter a valid date.';
    }
    if (!in_array($data['category_id'], $validCategoryIds, true)) {
        $errors[] = 'Please choose a category.';
    }

    if (!$errors) {
        if ($editing) {
            $stmt = $pdo->prepare('UPDATE expenses
                                   SET category_id = ?, description = ?, amount = ?, expense_date = ?
                                   WHERE id = ? AND user_id = ?');
            $stmt->execute([$data['category_id'], $data['description'], $data['amount'],
                            $data['expense_date'], $id, $userId]);
            $_SESSION['flash'] = 'Expense updated.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO expenses (user_id, category_id, description, amount, expense_date)
                                   VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $data['category_id'], $data['description'],
                            $data['amount'], $data['expense_date']]);
            $_SESSION['flash'] = 'Expense added.';
        }
        header('Location: expenses.php');
        exit;
    }
}

$pageTitle = $editing ? 'Edit expense' : 'Add expense';
require __DIR__ . '/includes/header.php';
?>

<section class="auth-card">
  <h1><?= $editing ? 'Edit expense' : 'Add expense' ?></h1>

  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
      <ul>
        <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="expense-form.php">
    <?= csrf_field() ?>
    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= $id ?>">
    <?php endif; ?>

    <label for="description">Description <span class="required">*</span></label>
    <input type="text" id="description" name="description" maxlength="255"
           value="<?= e($data['description']) ?>" required>

    <div class="form-row">
      <div>
        <label for="amount">Amount ($) <span class="required">*</span></label>
        <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="99999999.99"
               value="<?= e((string) $data['amount']) ?>" required>
      </div>
      <div>
        <label for="expense_date">Date <span class="required">*</span></label>
        <input type="date" id="expense_date" name="expense_date"
               value="<?= e($data['expense_date']) ?>" required>
      </div>
    </div>

    <label for="category_id">Category <span class="required">*</span></label>
    <select id="category_id" name="category_id" required>
      <option value="">Choose a category</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= (int) $cat['id'] ?>"
                <?= (int) $data['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
          <?= e($cat['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <button type="submit" class="btn"><?= $editing ? 'Save changes' : 'Add expense' ?></button>
  </form>

  <p class="auth-note"><a href="expenses.php">Cancel and go back</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>