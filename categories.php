<?php
/**
 * categories.php: admin page to add, rename and delete expense categories.
 * Only users whose role is 'admin' may open it.
 * A category that still has expenses cannot be deleted.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/db.php';

// Role check: logged-in staff users are refused
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    $pageTitle = 'Access denied';
    require __DIR__ . '/includes/header.php';
    echo '<section><h1>Access denied</h1><p>This page is for administrators only.</p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// One-time message after a successful action
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';
        $id     = (int) ($_POST['id'] ?? 0);
        $name   = trim($_POST['name'] ?? '');

        // Add and rename share the same name checks
        if ($action === 'add' || $action === 'rename') {
            if ($name === '' || mb_strlen($name) > 80) {
                $errors[] = 'Category name is required (up to 80 characters).';
            } else {
                // Is another category already using this name?
                $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND id <> ?');
                $stmt->execute([$name, $action === 'rename' ? $id : 0]);
                if ($stmt->fetch()) {
                    $errors[] = 'A category with that name already exists.';
                }
            }
        }

        if (!$errors) {
            if ($action === 'add') {
                $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
                $stmt->execute([$name]);
                $_SESSION['flash'] = 'Category added.';
                header('Location: categories.php');
                exit;
            }

            if ($action === 'rename' && $id > 0) {
                $stmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
                $stmt->execute([$name, $id]);
                $_SESSION['flash'] = 'Category renamed.';
                header('Location: categories.php');
                exit;
            }

            if ($action === 'delete' && $id > 0) {
                // Refuse to delete a category that expenses still use
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM expenses WHERE category_id = ?');
                $stmt->execute([$id]);
                if ((int) $stmt->fetchColumn() > 0) {
                    $errors[] = 'That category still has expenses, so it cannot be deleted.';
                } else {
                    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
                    $stmt->execute([$id]);
                    $_SESSION['flash'] = 'Category deleted.';
                    header('Location: categories.php');
                    exit;
                }
            }
        }
    }
}

// Every category with the number of expenses that use it
$categories = $pdo->query('SELECT c.id, c.name, COUNT(e.id) AS uses
                           FROM categories c
                           LEFT JOIN expenses e ON e.category_id = c.id
                           GROUP BY c.id, c.name
                           ORDER BY c.name')->fetchAll();

$pageTitle = 'Categories';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Categories</h1>
  <p>Manage how expenses are grouped</p>
</div>

<?php if ($flash): ?>
  <div class="alert alert-success" role="status"><?= e($flash) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
  <div class="alert alert-error" role="alert">
    <ul>
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<section>
  <h2>Add a category</h2>
  <form method="post" action="categories.php" class="inline-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <label for="new-name" class="visually-hidden">New category name</label>
    <input type="text" id="new-name" name="name" maxlength="80" placeholder="e.g. Security Tools" required>
    <button type="submit" class="btn btn-small">Add</button>
  </form>
</section>

<section>
  <h2>All categories</h2>
  <div class="table-wrap">
    <table>
      <caption>Categories and how many expenses use each one</caption>
      <thead>
        <tr>
          <th scope="col">Name</th>
          <th scope="col" class="num">Expenses</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td>
              <!-- Rename form -->
              <form method="post" action="categories.php" class="inline-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="rename">
                <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                <label for="name-<?= (int) $cat['id'] ?>" class="visually-hidden">
                  Name for <?= e($cat['name']) ?>
                </label>
                <input type="text" id="name-<?= (int) $cat['id'] ?>" name="name" maxlength="80"
                       value="<?= e($cat['name']) ?>" required>
                <button type="submit" class="btn btn-small" title="Save the new name">Save</button>
              </form>
            </td>
            <td class="num"><?= (int) $cat['uses'] ?></td>
            <td class="table-actions">
              <!-- Delete form (disabled while the category is in use) -->
              <form method="post" action="categories.php"
                    onsubmit="return confirm('Delete this category?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                <button type="submit" class="btn btn-small btn-danger"
                        <?= (int) $cat['uses'] > 0 ? 'disabled' : '' ?>
                        title="<?= (int) $cat['uses'] > 0 ? 'In use, so it cannot be deleted' : 'Delete this category' ?>">
                  Delete
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>