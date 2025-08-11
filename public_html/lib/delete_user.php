<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    // Проверяем, не пытается ли админ удалить сам себя
    if ($_POST['user_id'] == $_SESSION['user_id']) {
        $_SESSION['error_message'] = 'Вы не можете удалить свой собственный аккаунт!';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$_POST['user_id']]);
            $_SESSION['success_message'] = 'Пользователь успешно удален!';
        } catch (PDOException $e) {
            $_SESSION['error_message'] = 'Ошибка при удалении пользователя: ' . $e->getMessage();
        }
    }
}

header("Location: /admin.php");
exit;
?> 