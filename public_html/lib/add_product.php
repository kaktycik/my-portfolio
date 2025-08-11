<?php
session_start();
require_once 'db.php';

// Проверка авторизации и прав доступа
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name']);
    $product_description = trim($_POST['product_description']);
    $product_price = floatval($_POST['product_price']);
    $product_image = trim($_POST['product_image']);
    $product_category = $_POST['product_category'];
    $product_video = isset($_POST['product_video']) ? trim($_POST['product_video']) : null;

    try {
        $stmt = $pdo->prepare("INSERT INTO products (product_name, product_description, product_price, product_image, product_video, product_category) VALUES (:name, :description, :price, :image, :video, :category)");
        
        $stmt->execute([
            'name' => $product_name,
            'description' => $product_description,
            'price' => $product_price,
            'image' => $product_image,
            'video' => $product_video,
            'category' => $product_category
        ]);

        $_SESSION['success_message'] = 'Товар успешно добавлен!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при добавлении товара: ' . $e->getMessage();
    }

    header("Location: /admin.php");
    exit;
}
?> 