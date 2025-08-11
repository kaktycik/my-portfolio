<?php
require_once 'db.php';

if (isset($_GET['query'])) {
    $search = '%' . trim($_GET['query']) . '%';
    
    try {
        $stmt = $pdo->prepare("
            SELECT product_id, product_name, product_image, product_price 
            FROM products 
            WHERE product_name LIKE :search 
            LIMIT 5
        ");
        $stmt->execute(['search' => $search]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode($results);
    } catch (PDOException $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?> 