<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'])) {
    $cart_id = (int)$_POST['cart_id'];
    $user_id = $_SESSION['user_id'];
    
    try {
        // Проверяем, принадлежит ли товар в корзине данному пользователю
        $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
        $result = $stmt->execute([$cart_id, $user_id]);
        
        if ($result) {
            echo 'success';
        } else {
            http_response_code(400);
            echo 'error';
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo 'error';
    }
}
?> 