<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['cart_id']) || !isset($_POST['delivery_address'])) {
    echo json_encode(['success' => false, 'message' => 'Недостаточно данных']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Получаем информацию о товаре в корзине
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$_POST['cart_id'], $_SESSION['user_id']]);
    $cartItem = $stmt->fetch();

    if (!$cartItem) {
        throw new Exception('Товар не найден в корзине');
    }

    // Добавляем запись в таблицу бронирований
    $stmt = $pdo->prepare("
        INSERT INTO reservations (user_id, product_id, quantity, delivery_address)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $cartItem['product_id'],
        $cartItem['quantity'],
        $_POST['delivery_address']
    ]);

    // Удаляем товар из корзины
    $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$_POST['cart_id'], $_SESSION['user_id']]);

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?> 