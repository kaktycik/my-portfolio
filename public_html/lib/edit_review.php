<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Для редактирования отзыва необходимо авторизоваться';
    header("Location: /product.php?id=" . $_POST['product_id']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $review_id = (int)$_POST['review_id'];
    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    $review_text = trim($_POST['review_text']);
    $rating = (int)$_POST['rating'];

    // Проверяем, принадлежит ли отзыв текущему пользователю
    $stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE review_id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch();

    if (!$review || $review['user_id'] != $user_id) {
        $_SESSION['error_message'] = 'У вас нет прав на редактирование этого отзыва';
        header("Location: /product.php?id=$product_id");
        exit;
    }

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
        $stmt = $pdo->prepare("UPDATE reviews SET review_text = ?, review_rating = ? WHERE review_id = ? AND user_id = ?");
        $stmt->execute([$review_text, $rating, $review_id, $user_id]);
        $_SESSION['success_message'] = 'Отзыв успешно обновлен!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при обновлении отзыва';
    }

    header("Location: /product.php?id=$product_id");
    exit;
}
?> 