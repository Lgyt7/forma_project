<?php
require_once __DIR__ . '/config.php';

$db = getDB();

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$db->exec("CREATE TABLE IF NOT EXISTS feedback (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bindValue(1, 'admin', PDO::PARAM_STR);
$stmt->execute();
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    $stmt = $db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bindValue(1, 'admin', PDO::PARAM_STR);
    $stmt->bindValue(2, 'admin@example.com', PDO::PARAM_STR);
    $stmt->bindValue(3, password_hash('admin123', PASSWORD_DEFAULT), PDO::PARAM_STR);
    $stmt->bindValue(4, 'admin', PDO::PARAM_STR);
    $stmt->execute();
    echo "Администратор создан.\n";
} else {
    echo "Администратор уже существует.\n";
}

echo "База данных готова!\n";
