<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Для добавления товара в корзину необходимо авторизоваться';
    header("Location: /signin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    
    try {
        // Проверяем, есть ли уже этот товар в корзине
        $stmt = $pdo->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $_SESSION['cart_status'] = 'exists';
        } else {
            // Если товара нет, добавляем новую запись
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->execute([$user_id, $product_id]);
            $_SESSION['cart_status'] = 'added';
        }
        
    } catch (PDOException $e) {
        $_SESSION['cart_status'] = 'error';
    }
    
    // Возвращаемся на страницу товара
    header("Location: /product.php?id=" . $product_id);
    exit;
}
?> 