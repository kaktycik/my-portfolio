<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    try {
        $stmt = $pdo->prepare("UPDATE users SET user_role = 'admin' WHERE user_id = ?");
        $stmt->execute([$_POST['user_id']]);
        $_SESSION['success_message'] = 'Роль пользователя успешно обновлена!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при обновлении роли: ' . $e->getMessage();
    }
}

header("Location: /admin.php");
exit;
?> 