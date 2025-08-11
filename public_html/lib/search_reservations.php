<?php
require_once 'db.php';

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    
    $sql = "
        SELECT r.*, 
               u.user_firstname, u.user_name, u.user_phone,
               p.product_name, p.product_price
        FROM reservations r
        JOIN users u ON r.user_id = u.user_id
        JOIN products p ON r.product_id = p.product_id
        WHERE CONCAT(u.user_firstname, ' ', u.user_name) LIKE ?
        ORDER BY 
            CASE r.reservation_status 
                WHEN 'не принят' THEN 1
                WHEN 'принят' THEN 2
                WHEN 'получен' THEN 3
            END,
            r.created_at DESC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$search%"]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $html = '';
    
    if (empty($reservations)) {
        $html = '<p class="no_orders">Заказы не найдены</p>';
    } else {
        foreach ($reservations as $reservation) {
            $html .= '
            <div class="order_item">
                <div class="order_info">
                    <p><strong>Заказ №'.$reservation['reservation_id'].'</strong></p>
                    <p><strong>Товар:</strong> '.htmlspecialchars($reservation['product_name']).'</p>
                    <p><strong>Пользователь:</strong> '.htmlspecialchars($reservation['user_firstname']).' '.htmlspecialchars($reservation['user_name']).'</p>
                    <p><strong>Телефон:</strong> '.htmlspecialchars($reservation['user_phone']).'</p>
                    <p><strong>Количество:</strong> '.$reservation['quantity'].'</p>
                    <p><strong>Адрес доставки:</strong> '.htmlspecialchars($reservation['delivery_address']).'</p>
                    <p><strong>Дата:</strong> '.date('d.m.Y H:i', strtotime($reservation['created_at'])).'</p>
                </div>
                <div class="order_status">
                    <form action="lib/update_reservation_status.php" method="POST">
                        <input type="hidden" name="reservation_id" value="'.$reservation['reservation_id'].'">
                        <select name="status" onchange="this.form.submit()">
                            <option value="не принят" '.($reservation['reservation_status'] === 'не принят' ? 'selected' : '').'>Не принят</option>
                            <option value="принят" '.($reservation['reservation_status'] === 'принят' ? 'selected' : '').'>Принят</option>
                            <option value="получен" '.($reservation['reservation_status'] === 'получен' ? 'selected' : '').'>Получен</option>
                        </select>
                    </form>
                </div>
            </div>';
        }
    }
    
    echo $html;
    exit;
}
?> 