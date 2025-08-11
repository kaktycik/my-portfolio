<?php
require_once 'db.php';

function getReservations() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT r.*, 
               u.user_firstname, u.user_name, u.user_phone,
               p.product_name, p.product_price
        FROM reservations r
        JOIN users u ON r.user_id = u.user_id
        JOIN products p ON r.product_id = p.product_id
        ORDER BY 
            CASE r.reservation_status 
                WHEN 'не принят' THEN 1
                WHEN 'принят' THEN 2
                WHEN 'получен' THEN 3
            END,
            r.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>