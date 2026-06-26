<?php
require_once __DIR__ . '/jwt.php';

$user = requireAuth();
if ($user['role'] === 'admin') {
    header('Location: admin.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($subject) || empty($message)) {
        $error = 'Все поля обязательны для заполнения';
    } else {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO feedback (user_id, subject, message) VALUES (?, ?, ?)");
        $stmt->bindValue(1, $user['id'], PDO::PARAM_INT);
        $stmt->bindValue(2, $subject, PDO::PARAM_STR);
        $stmt->bindValue(3, $message, PDO::PARAM_STR);
        $stmt->execute();
        $success = 'Ваше обращение отправлено!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Форма обратной связи</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Форма обратной связи</h1>
        <p class="user-info">Привет, <?= htmlspecialchars($user['username']) ?>! <a href="logout.php">Выйти</a></p>

        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <?php if ($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

        <form method="POST">
            <input type="text" name="subject" placeholder="Тема" required>
            <textarea name="message" placeholder="Ваше сообщение..." rows="5" required></textarea>
            <button type="submit">Отправить</button>
        </form>
    </div>
</body>
</html>
