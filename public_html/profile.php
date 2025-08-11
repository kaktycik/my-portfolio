<?php 
session_start();
require_once 'lib/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: /signin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <!-- Для всех страниц -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- font-family: "Roboto", serif; -->
    <link rel="stylesheet" href="styles/profile.css">
</head>
<body class="body_color">
    <?php require_once 'blocks/header.php' ?>

    <main>
        <section class="profile">
            <div class="container">
                <h2>Личный кабинет</h2>
                <div class="profile_content d-flex">                
                    <div class="user_info">
                        <h3>Личные данные</h3>
                        <p>Фамилия: <?php echo htmlspecialchars($_SESSION['user_firstname']); ?></p>
                        <p>Имя: <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                        <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    </div>
                       
                    
                    
                    <div class="reservations_cart">
                        <div class="reservations">
                            <h3>Забронированные товары</h3>
                            <div class="reservations_items">
                                <?php
                                // Получаем забронированные товары пользователя
                                $stmt = $pdo->prepare("
                                    SELECT r.*, p.product_name, p.product_price, p.product_image 
                                    FROM reservations r 
                                    JOIN products p ON r.product_id = p.product_id 
                                    WHERE r.user_id = ?
                                ");
                                $stmt->execute([$_SESSION['user_id']]);
                                $reservations = $stmt->fetchAll();

                                if (empty($reservations)) {
                                    echo '<p class="empty-reservations">У вас нет забронированных товаров</p>';
                                } else {
                                    foreach ($reservations as $item) {
                                        $totalPrice = $item['quantity'] * $item['product_price'];
                                        ?>
                                        <div class="reservations_item d-flex">
                                            <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                            <div class="reservations_item_info">
                                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                                <p>Количество: <?php echo $item['quantity']; ?></p>
                                                <p>Адрес доставки: <?php echo htmlspecialchars($item['delivery_address']); ?></p>
                                                <p>Дата бронирования: <?php echo date('d.m.Y', strtotime($item['created_at'])); ?></p>
                                                <p>Сумма: <?php echo number_format($totalPrice, 0, '', ' '); ?> ₽</p>
                                                <p>Статус: <span class="status"><?php echo htmlspecialchars($item['reservation_status']); ?></span></p>
                                            </div>
                                            <div class="reservations_item_btn" style="text-align: center;">
                                                <button class="back_color color_text border bron_btn" data-reservation-id="<?php echo $item['reservation_id']; ?>">Отменить бронирование</button><br>
                                                <a href="product.php?id=<?php echo $item['product_id']; ?>">Страница товара</a>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="cart">
                            <h3>Корзина</h3>
                            <div class="cart_items">
                                <?php
                                // Получаем товары из корзины пользователя
                                $stmt = $pdo->prepare("
                                    SELECT c.*, p.product_name, p.product_price, p.product_image 
                                    FROM cart c 
                                    JOIN products p ON c.product_id = p.product_id 
                                    WHERE c.user_id = ?
                                ");
                                $stmt->execute([$_SESSION['user_id']]);
                                $cartItems = $stmt->fetchAll();

                                if (empty($cartItems)) {
                                    echo '<p class="empty-cart">Ваша корзина пуста</p>';
                                } else {
                                    foreach ($cartItems as $item) {
                                        $totalPrice = $item['quantity'] * $item['product_price'];
                                        ?>
                                        <div class="cart_item d-flex">
                                            <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                            <div class="cart_item_info">                                            
                                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                                <p>Цена: <?php echo number_format($item['product_price'], 0, '', ' '); ?> ₽</p>
                                                
                                                <p>Сумма: <span class="total-price"><?php echo number_format($totalPrice, 0, '', ' '); ?></span> ₽</p>
                                                <div class="quantity-controls">
                                                    <button class="quantity-btn minus back_color color_text border" data-cart-id="<?php echo $item['cart_id']; ?>">-</button>
                                                    <span class="quantity"><?php echo $item['quantity']; ?></span>
                                                    <button class="quantity-btn plus back_color color_text border" data-cart-id="<?php echo $item['cart_id']; ?>">+</button>

                                                </div>      
                                                <button class="delete_btn" data-cart-id="<?php echo $item['cart_id']; ?>">Удалить</button>

                                            </div>
                                            <div class="bron_str" style="text-align: center;">
                                                <button class="back_color color_text border bron_btn">Забронировать</button><br>
                                                <a href="product.php?id=<?php echo $item['product_id']; ?>">Страница товара</a>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>

                    </div>

                    
                    


                </div>
            </div>
        </section>
    </main>



    <?php require_once 'blocks/footer.php' ?>
    <?php require_once 'blocks/change.php' ?>

    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>
    <script src="js/quantity.js"></script>
    <script src="js/cart.js"></script>
    <script src="js/reservation.js"></script>
    <script src="js/cancel_reservation.js"></script>

    <!-- Добавьте перед закрывающим тегом body -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Подтверждение удаления</h3>
            <p>Вы точно хотите удалить товар из корзины?</p>
            <div class="modal-buttons">
                <button id="confirmDelete" class="back_color color_text border">Да</button>
                <button id="cancelDelete" class="back_color color_text border">Нет</button>
            </div>
        </div>
    </div>

    <!-- Модальное окно для бронирования -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <h3>Оформление бронирования</h3>
            <p>Выберите адрес для получения заказа:</p>
            <div class="address-selection">
                <select id="deliveryAddress" class="delivery-select">
                    <option value="Сибирский переулок, 5а">Сибирский переулок, 5а</option>
                    <option value="Улица Чернышевского, 118а">Улица Чернышевского, 118а</option>
                </select>
            </div>
            <p class="payment-info">Оплата производится при получении товара</p>
            <div class="modal-buttons">
                <button id="confirmReservation" class="back_color color_text border">Подтвердить</button>
                <button id="cancelReservation" class="back_color color_text border">Отмена</button>
            </div>
        </div>
    </div>

    <!-- Модальное окно для отмены бронирования -->
    <div id="cancelReservationModal" class="modal">
        <div class="modal-content">
            <h3>Подтверждение отмены бронирования</h3>
            <p>Вы уверены, что хотите отменить бронирование? Товар будет перемещен в корзину.</p>
            <div class="modal-buttons">
                <button id="confirmCancelReservation" class="back_color color_text border">Да</button>
                <button id="cancelCancelReservation" class="back_color color_text border">Нет</button>
            </div>
        </div>
    </div>
</body>
</html>