<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = min(2, max(1, (int)$_POST['quantity'])); // Ограничиваем количество от 1 до 2

    try {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
        
        echo json_success();
    } catch (PDOException $e) {
        echo json_error("Ошибка при обновлении количества");
    }
}

function json_success() {
    return json_encode(['success' => true]);
}

function json_error($message) {
    return json_encode(['success' => false, 'message' => $message]);
}
?> 