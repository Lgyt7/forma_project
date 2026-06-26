<?php
require_once __DIR__ . '/jwt.php';

$user = requireAdmin();

$db = getDB();
$result = $db->query("SELECT f.*, u.username FROM feedback f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC");
$feedbackList = [];
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $feedbackList[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Админ-панель</h1>
        <p class="user-info">Привет, <?= htmlspecialchars($user['username']) ?>! <a href="logout.php">Выйти</a></p>

        <h2>Все заявки с формы обратной связи</h2>
        <?php if (empty($feedbackList)): ?>
            <p class="empty">Пока нет ни одной заявки.</p>
        <?php else: ?>
            <?php foreach ($feedbackList as $fb): ?>
                <div class="feedback-item">
                    <div class="feedback-header">
                        <strong><?= htmlspecialchars($fb['subject']) ?></strong>
                        <span class="feedback-meta">от <?= htmlspecialchars($fb['username']) ?>, <?= $fb['created_at'] ?></span>
                    </div>
                    <div class="feedback-body"><?= nl2br(htmlspecialchars($fb['message'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
