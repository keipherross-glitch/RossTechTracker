<?php
/**
 * setup.php: TEMPORARY. Creates the tables in the database set in config.php.
 * Runs on localhost only. Delete this file after using it.
 *   http://localhost/RossTechTracker/setup.php
 *   http://localhost/RossTechTracker/setup.php?admin=you@email.com   (makes that user an admin)
 */
require_once __DIR__ . '/includes/db.php';

if (!in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
    http_response_code(403);
    exit('Setup only runs on localhost.');
}

header('Content-Type: text/plain; charset=utf-8');

// Optional: promote a registered user to admin
if (!empty($_GET['admin'])) {
    $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
    $stmt->execute([$_GET['admin']]);
    exit('Rows updated: ' . $stmt->rowCount() . "\n(1 means it worked. Delete setup.php now.)");
}

$statements = [
    'users' => "CREATE TABLE IF NOT EXISTS users (
        id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name          VARCHAR(100) NOT NULL,
        email         VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role          ENUM('staff','admin') NOT NULL DEFAULT 'staff',
        created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    'categories' => "CREATE TABLE IF NOT EXISTS categories (
        id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(80) NOT NULL UNIQUE
    ) ENGINE=InnoDB",

    'expenses' => "CREATE TABLE IF NOT EXISTS expenses (
        id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id      INT UNSIGNED NOT NULL,
        category_id  INT UNSIGNED NOT NULL,
        description  VARCHAR(255) NOT NULL,
        amount       DECIMAL(10,2) NOT NULL,
        expense_date DATE NOT NULL,
        created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
    ) ENGINE=InnoDB",

    'messages' => "CREATE TABLE IF NOT EXISTS messages (
        id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100) NOT NULL,
        email      VARCHAR(150) NOT NULL,
        topic      VARCHAR(30) NOT NULL DEFAULT 'General',
        body       TEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    'starter categories' => "INSERT IGNORE INTO categories (name) VALUES
        ('Cloud Services'), ('Network Equipment'), ('Data & Storage'),
        ('Hardware'), ('Software Licences'), ('Client Project Costs'), ('Other')",
];

foreach ($statements as $label => $sql) {
    try {
        $pdo->exec($sql);
        echo "OK:     $label\n";
    } catch (PDOException $e) {
        echo "FAILED: $label: " . $e->getMessage() . "\n";
    }
}

echo "\nTables now in " . DB_NAME . ":\n";
foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
    echo " - $table\n";
}