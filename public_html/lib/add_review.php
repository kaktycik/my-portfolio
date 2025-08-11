<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Для добавления отзыва необходимо авторизоваться';
    header("Location: /product.php?id=" . $_POST['product_id']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    
    // Проверяем, есть ли уже отзыв от этого пользователя
    $stmt = $pdo->prepare("SELECT review_id FROM reviews WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$product_id, $user_id]);
    
    if ($stmt->fetch()) {
        $_SESSION['error_message'] = 'Вы уже оставили отзыв на этот товар. Вы можете отредактировать существующий отзыв.';
        header("Location: /product.php?id=$product_id");
        exit;
    }

    $review_text = trim($_POST['review_text']);
    $rating = (int)$_POST['rating'];

    if (empty($review_text)) {
        $_SESSION['error_message'] = 'Текст отзыва не может быть пустым';
        header("Location: /product.php?id=$product_id");
        exit;
    }

    if ($rating < 1 || $rating > 5) {
        $_SESSION['error_message'] = 'Оценка должна быть от 1 до 5';
        header("Location: /product.php?id=$product_id");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, review_text, review_rating) VALUES (?, ?, ?, ?)");
        $stmt->execute([$product_id, $user_id, $review_text, $rating]);
        $_SESSION['success_message'] = 'Отзыв успешно добавлен!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при добавлении отзыва: ' . $e->getMessage();
    }

    header("Location: /product.php?id=$product_id");
    exit;
}
?> 