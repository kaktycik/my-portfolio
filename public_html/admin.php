<?php
session_start();
// Проверка авторизации и прав доступа
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель</title>
    <!-- Для всех страниц -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/admin.css">
    <!-- font-family: "Roboto", serif; -->
</head>
<body class="body_color">
    <?php
    require_once 'blocks/header.php';
    ?>
    <main>
        <section class="admin_panel">
            <div class="container">
                <div class="admin_content">
                    <h1>Панель администратора</h1>
                    
                    <div class="admin_tabs d-flex">
                        <button class="products_button back_color color_text border" id="products_button">Товары</button>
                        <button class="users_button back_color color_text border" id="users_button">Пользователи</button>
                        <button class="orders_button back_color color_text border" id="orders_button">Заказы</button>

                    </div>

                    <div class="products_form">                        
                        <form action="lib/add_product.php" method="POST">
                                    <h2>Добавить товар</h2>                            
                                    <label for="product_name">Название товара:</label>
                                    <input type="text" id="product_name" name="product_name" required class="border">                            
                                    <label for="product_description">Описание товара:</label>
                                    <textarea id="product_description" name="product_description" required class="border"></textarea>
                                    <label for="product_price">Цена:</label>
                                    <input type="number" id="product_price" name="product_price" step="0.01" required class="border">
                                    <label for="product_image">Ссылка на изображение:</label>
                                    <input type="url" id="product_image" name="product_image" required class="border">
                                    <label for="product_category">Категория:</label>
                                    <select id="product_category" name="product_category" required class="border">
                                        <option value="">Выберите категорию</option>
                                        <option value="PlayStation геймпад">PlayStation геймпад</option>
                                        <option value="PlayStation 4 Slim">PlayStation 4 Slim</option>
                                        <option value="PlayStation 4 Pro">PlayStation 4 Pro</option>
                                        <option value="PlayStation 5 Digital Edition">PlayStation 5 Digital Edition</option>
                                        <option value="PlayStation 5 Standard Edition">PlayStation 5 Standard Edition</option>
                                        <option value="Xbox геймпад">Xbox геймпад</option>
                                        <option value="Xbox One">Xbox One</option>
                                        <option value="Xbox Series X">Xbox Series X</option>
                                        <option value="Xbox Series S">Xbox Series S</option>
                                        <option value="Игра для PlayStation">Игра для PlayStation</option>
                                        <option value="Игра для Xbox">Игра для Xbox</option>
                                    </select>
                                    <label for="product_video">Ссылка на видео:</label>
                                    <input type="text" id="product_video" name="product_video" class="border">
                                
                                    <button type="submit" class="submit_button back_color color_text border">Добавить товар</button>
                        </form>
                        <div class="products_list">
                                <h2>Список товаров</h2>
                                <div class="category_filter">
                                    <select id="category_filter" class="border">
                                        <option value="">Все категории</option>
                                        <option value="PlayStation геймпад">PlayStation геймпад</option>
                                        <option value="PlayStation 4 Slim">PlayStation 4 Slim</option>
                                        <option value="PlayStation 4 Pro">PlayStation 4 Pro</option>
                                        <option value="PlayStation 5 Digital Edition">PlayStation 5 Digital Edition</option>
                                        <option value="PlayStation 5 Standard Edition">PlayStation 5 Standard Edition</option>
                                        <option value="Xbox геймпад">Xbox геймпад</option>
                                        <option value="Xbox One">Xbox One</option>
                                        <option value="Xbox Series X">Xbox Series X</option>
                                        <option value="Xbox Series S">Xbox Series S</option>
                                        <option value="Игра для PlayStation">Игра для PlayStation</option>
                                        <option value="Игра для Xbox">Игра для Xbox</option>
                                    </select>
                                </div>
                                <div class="product_table d-flex">
                                        <?php
                                        require_once 'lib/get_products.php';
                                        $products = getProducts();
                                        foreach ($products as $product): 
                                        ?>
                                            <div class="product_item" data-category="<?= htmlspecialchars($product['product_category']) ?>">
                                                <img src="<?= htmlspecialchars($product['product_image']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
                                                <div class="name_price_btn">
                                                    <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                                                    <p><?= number_format($product['product_price'], 2) ?> ₽</p>

                                                    <div class="btn_edit_delete">
                                                        <button class="edit_button back_color color_text border" onclick="openEditModal(<?= htmlspecialchars(json_encode($product)) ?>)">Редактировать</button>
                                                        <form action="lib/delete_product.php" method="POST" style="display: inline;">
                                                            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                                            <button type="submit" class="delete_button back_color color_text border" onclick="return confirm('Вы уверены, что хотите удалить этот товар?')">Удалить</button>
                                                        </form>
                                                    </div>
                                                    <a href="product.php?id=<?= $product['product_id'] ?>" class="">Перейти к товару</a>


                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                </div>
                        </div>
                        
                                             
                        
                    </div>
                    <div class="edit_product_modal">
                        <div id="editModal" class="edit_modal">
                            <div class="modal_content">
                                <span class="close">&times;</span>
                                <h2>Редактировать товар</h2>
                                <form id="editForm" action="lib/update_product.php" method="POST">
                                    <input type="hidden" id="edit_product_id" name="product_id">
                                    <label for="edit_product_name">Название товара:</label>
                                    <input type="text" id="edit_product_name" name="product_name" required class="border">
                                    
                                    <label for="edit_product_description">Описание товара:</label>
                                    <textarea id="edit_product_description" name="product_description" required class="border"></textarea>
                                    
                                    <label for="edit_product_price">Цена:</label>
                                    <input type="number" id="edit_product_price" name="product_price" step="0.01" required class="border">
                                    
                                    <label for="edit_product_image">Ссылка на изображение:</label>
                                    <input type="url" id="edit_product_image" name="product_image" required class="border">
                                    
                                    <label for="edit_product_category">Категория:</label>
                                    <select id="edit_product_category" name="product_category" required class="border">
                                        <option value="PlayStation геймпад">PlayStation геймпад</option>
                                        <option value="PlayStation 4 Slim">PlayStation 4 Slim</option>
                                        <option value="PlayStation 4 Pro">PlayStation 4 Pro</option>
                                        <option value="PlayStation 5 Digital Edition">PlayStation 5 Digital Edition</option>
                                        <option value="PlayStation 5 Standard Edition">PlayStation 5 Standard Edition</option>
                                        <option value="Xbox геймпад">Xbox геймпад</option>
                                        <option value="Xbox One">Xbox One</option>
                                        <option value="Xbox Series X">Xbox Series X</option>
                                        <option value="Xbox Series S">Xbox Series S</option>
                                        <option value="Игра для PlayStation">Игра для PlayStation</option>
                                        <option value="Игра для Xbox">Игра для Xbox</option>
                                    </select>
                                    
                                    <label for="edit_product_video">Ссылка на видео:</label>
                                    <input type="text" id="edit_product_video" name="product_video" class="border">
                                        
                                    <button type="submit" class="submit_button back_color color_text border">Сохранить изменения</button>
                                </form>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="users_form">
                        <div class="users_stats">
                            <div class="stat_block">
                                <h3>Всего пользователей</h3>
                                <p class="stat_number">
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                                    echo $stmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                            <div class="stat_block">
                                <h3>Администраторов</h3>
                                <p class="stat_number">
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE user_role = 'admin'");
                                    echo $stmt->fetchColumn();
                                    ?>
                                </p>
                            </div>
                        </div>

                        <div class="users_lists">
                            <div class="admins_list">
                                <h3>Администраторы</h3>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM users WHERE user_role = 'admin'");
                                $admins = $stmt->fetchAll();
                                foreach ($admins as $admin): ?>
                                    <div class="user_item admin_item">
                                        <div class="user_info">
                                            <p class="user_name"><?= htmlspecialchars($admin['user_firstname']) ?> <?= htmlspecialchars($admin['user_name']) ?></p>
                                            <p class="user_email"><?= htmlspecialchars($admin['user_email']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="users_list">
                                <h3>Пользователи</h3>
                                
                                <div class="user_list_flex d-flex">
                                    <?php
                                    $stmt = $pdo->query("SELECT * FROM users WHERE user_role = 'user'");
                                    $users = $stmt->fetchAll();
                                    foreach ($users as $user): ?>
                                    <div class="user_item">
                                        <div class="user_info">
                                            <p class="user_name"><?= htmlspecialchars($user['user_firstname']) ?> <?= htmlspecialchars($user['user_name']) ?></p>
                                            <p class="user_email"><?= htmlspecialchars($user['user_email']) ?></p>
                                        </div>
                                        <div class="user_actions">
                                            <form action="lib/update_user_role.php" method="POST" class="role_form">
                                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                                <button type="submit" name="make_admin" class="border back_color color_text">Сделать администратором</button>
                                            </form>
                                            <form action="lib/delete_user.php" method="POST" class="delete_form">
                                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                                <button type="submit" class="">Удалить</button>
                                            </form>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                    
                            </div>
                        </div>
                    </div>



                    <div class="orders_form">
                        <h2>Заказы</h2>
                        <div class="search_orders">
                            <input type="text" id="searchReservations" placeholder="Поиск по имени пользователя" class="border">
                        </div>
                        <div class="orders_list">
                            <?php
                            require_once 'lib/get_reservations.php';
                            $reservations = getReservations();
                            foreach ($reservations as $reservation): ?>
                            <div class="order_item">
                                <div class="order_info">
                                    <p><strong>Заказ №<?= $reservation['reservation_id'] ?></strong></p>
                                    <p><strong>Товар:</strong> <?= htmlspecialchars($reservation['product_name']) ?></p>
                                    <p><strong>Пользователь:</strong> <?= htmlspecialchars($reservation['user_firstname']) ?> <?= htmlspecialchars($reservation['user_name']) ?></p>
                                    <p><strong>Телефон:</strong> <?= htmlspecialchars($reservation['user_phone']) ?></p>
                                    <p><strong>Количество:</strong> <?= $reservation['quantity'] ?></p>
                                    <p><strong>Адрес доставки:</strong> <?= htmlspecialchars($reservation['delivery_address']) ?></p>
                                    <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($reservation['created_at'])) ?></p>
                                </div>
                                <div class="order_status">
                                    <form action="lib/update_reservation_status.php" method="POST">
                                        <input type="hidden" name="reservation_id" value="<?= $reservation['reservation_id'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="не принят" <?= $reservation['reservation_status'] === 'не принят' ? 'selected' : '' ?>>Не принят</option>
                                            <option value="принят" <?= $reservation['reservation_status'] === 'принят' ? 'selected' : '' ?>>Принят</option>
                                            <option value="получен" <?= $reservation['reservation_status'] === 'получен' ? 'selected' : '' ?>>Получен</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main> 

    <?php require_once 'blocks/change.php'?>
    <?php require_once 'blocks/footer.php' ?>
    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>

    
    <script src="js/admin.js"></script>
    
</body>
</html>