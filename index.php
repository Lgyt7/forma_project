<?php
require_once __DIR__ . '/jwt.php';

$user = getUser();

if ($user) {
    if ($user['role'] === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: dashboard.php');
    }
} else {
    header('Location: login.php');
}
exit;
