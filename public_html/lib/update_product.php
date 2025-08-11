<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = trim($_POST['product_name']);
    $product_description = trim($_POST['product_description']);
    $product_price = floatval($_POST['product_price']);
    $product_image = trim($_POST['product_image']);
    $product_category = $_POST['product_category'];
    $product_video = isset($_POST['product_video']) ? trim($_POST['product_video']) : null;

    try {
        $stmt = $pdo->prepare("UPDATE products SET 
            product_name = :name,
            product_description = :description,
            product_price = :price,
            product_image = :image,
            product_video = :video,
            product_category = :category
            WHERE product_id = :id");
        
        $stmt->execute([
            'name' => $product_name,
            'description' => $product_description,
            'price' => $product_price,
            'image' => $product_image,
            'video' => $product_video,
            'category' => $product_category,
            'id' => $product_id
        ]);

        $_SESSION['success_message'] = 'Товар успешно обновлен!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при обновлении товара: ' . $e->getMessage();
    }

    header("Location: /admin.php");
    exit;
}
?> 