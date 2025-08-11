<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

if (!isset($_POST['reservation_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID бронирования не указан']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Получаем информацию о бронировании
    $stmt = $pdo->prepare("
        SELECT * FROM reservations 
        WHERE reservation_id = ? AND user_id = ?
    ");
    $stmt->execute([$_POST['reservation_id'], $_SESSION['user_id']]);
    $reservation = $stmt->fetch();

    if (!$reservation) {
        throw new Exception('Бронирование не найдено');
    }

    // Проверяем, есть ли товар уже в корзине
    $stmt = $pdo->prepare("
        SELECT * FROM cart 
        WHERE user_id = ? AND product_id = ?
    ");
    $stmt->execute([$_SESSION['user_id'], $reservation['product_id']]);
    $cartItem = $stmt->fetch();

    if ($cartItem) {
        // Если товар уже в корзине, увеличиваем количество
        $stmt = $pdo->prepare("
            UPDATE cart 
            SET quantity = quantity + ? 
            WHERE cart_id = ?
        ");
        $stmt->execute([$reservation['quantity'], $cartItem['cart_id']]);
    } else {
        // Если товара нет в корзине, добавляем его
        $stmt = $pdo->prepare("
            INSERT INTO cart (user_id, product_id, quantity) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $reservation['product_id'],
            $reservation['quantity']
        ]);
    }

    // Удаляем бронирование
    $stmt = $pdo->prepare("
        DELETE FROM reservations 
        WHERE reservation_id = ? AND user_id = ?
    ");
    $stmt->execute([$_POST['reservation_id'], $_SESSION['user_id']]);

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} 