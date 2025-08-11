<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservation_id = $_POST['reservation_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE reservations SET reservation_status = ? WHERE reservation_id = ?");
    $stmt->execute([$status, $reservation_id]);
    
    header('Location: /admin.php');
    exit;
}
?> 