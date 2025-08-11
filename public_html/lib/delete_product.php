<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$_POST['product_id']]);
        $_SESSION['success_message'] = 'Товар успешно удален!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при удалении товара: ' . $e->getMessage();
    }
}

header("Location: /admin.php");
exit;
?> 