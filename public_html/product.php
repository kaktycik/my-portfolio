<?php 
session_start();
require_once 'lib/db.php';

// Получаем ID товара из URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем информацию о товаре и средний рейтинг
try {
    $stmt = $pdo->prepare("
        SELECT p.*, 
        ROUND(AVG(r.review_rating), 1) as avg_rating,
        COUNT(r.review_id) as review_count
        FROM products p
        LEFT JOIN reviews r ON p.product_id = r.product_id
        WHERE p.product_id = ?
        GROUP BY p.product_id
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        header("Location: index.php");
        exit();
    }
} catch (PDOException $e) {
    echo "Ошибка при получении данных о товаре";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - GameShop24</title>

    <!-- Общие стили -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- Стили страницы товара -->
    <link rel="stylesheet" href="styles/product.css">

    <link rel="stylesheet" href="styles/rec_tovar.css">
</head>
<body class="body_color"></body>
    <?php require_once 'blocks/header.php' ?>

    <main>
        <section class="product">
            <div class="container">
                <div class="product_content">
                    <div class="img_name">
                        <img src="<?php echo htmlspecialchars($product['product_image']); ?>" 
                            alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                            class="product_image">
                        <div class="product_info">
                            <h1 class="product_title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                            


                            <p class="product_description"><?php echo nl2br(htmlspecialchars($product['product_description'])); ?></p>
                            <p class="product_category">Категория: <?php echo htmlspecialchars($product['product_category']); ?></p>

                            <div class="product_rating">
                                <div class="rating_stars">
                                    <?php
                                    $rating = $product['avg_rating'] ?: 0;
                                    $fullStars = floor($rating);
                                    $hasHalfStar = $rating - $fullStars >= 0.5;
                                    
                                    // Выводим полные звезды
                                    for ($i = 0; $i < $fullStars; $i++) {
                                        echo '<span class="star filled">★</span>';
                                    }
                                    
                                    // Выводим половину звезды если нужно
                                    if ($hasHalfStar) {
                                        echo '<span class="star half">★</span>';
                                        $i++;
                                    }
                                    
                                    // Выводим пустые звезды
                                    while ($i < 5) {
                                        echo '<span class="star">★</span>';
                                        $i++;
                                    }
                                    ?>
                                </div>
                                <span class="rating_value"><?= number_format($rating, 1) ?></span>
                                <span class="review_count">(<?= $product['review_count'] ?> <?= declension($product['review_count'], ['отзыв', 'отзыва', 'отзывов']) ?>)</span>
                            </div>

                            <div class="price_add">
                                <p class="product_price color_text">Цена: <?php echo number_format($product['product_price'], 0, ',', ' '); ?> ₽</p>

                                <?php if (isset($_SESSION['user_id'])): 
                                    // Проверяем, есть ли товар уже в корзине
                                    $stmt = $pdo->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?");
                                    $stmt->execute([$_SESSION['user_id'], $product['product_id']]);
                                    $inCart = $stmt->fetch();
                                    
                                    if ($inCart): ?>
                                    <div class="in_cart">
                                        <a href="profile.php" class="in_cart_message">Товар уже в корзине</a>
                                    </div>
                                    <?php else: ?>
                                        <form action="lib/add_to_cart.php" method="POST" class="add_to_cart_form">
                                            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                            <button type="submit" class="add_to_cart_btn back_color color_text border">В корзину</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="login_prompt">Чтобы добавить товар в корзину, необходимо <a href="signin.php">войти</a></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    
                                      
                </div>
                <?php if (!empty($product['product_video'])): ?>
                    <?php 
                    // Получаем ID видео из URL
                    $video_id = basename($product['product_video']);
                    ?>
                    <div class="product_video_container">
                        <h2 class="product_video_title">Трейлер</h2>
                        <iframe 
                            class="product_video"
                            src="https://rutube.ru/play/embed/<?php echo $video_id; ?>"
                            allow="autoplay; fullscreen"
                            frameborder="0"
                            webkitallowfullscreen
                            mozallowfullscreen
                            allowfullscreen>
                        </iframe>
                    </div>
                <?php endif; ?>

                


            </div>
           
        </section>

        <section class="reviews_and_recommendations">
            <div class="container">
                <div class="content_wrapper">
                    <section class="reviews">
                        <h2 class="reviews_title">Отзывы</h2>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="add_review">
                                

                                <?php
                                // Проверяем, есть ли уже отзыв от этого пользователя
                                $stmt = $pdo->prepare("SELECT review_id FROM reviews WHERE product_id = ? AND user_id = ?");
                                $stmt->execute([$product_id, $_SESSION['user_id']]);
                                $existingReview = $stmt->fetch();
                                
                                if (!$existingReview):
                                ?>
                                    <form action="/lib/add_review.php" method="POST" class="review_form">
                                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                        <div class="rating_select">
                                            <label>Оценка:</label>
                                            <select name="rating" required>
                                                <option value="5">5 - Отлично</option>
                                                <option value="4">4 - Хорошо</option>
                                                <option value="3">3 - Нормально</option>
                                                <option value="2">2 - Плохо</option>
                                                <option value="1">1 - Ужасно</option>
                                            </select>
                                        </div>
                                        <div class="review_text">
                                            <label>Ваш отзыв:</label>
                                            <textarea name="review_text" required></textarea>
                                        </div>
                                        <button type="submit" class="submit_review">Отправить отзыв</button>
                                    </form>
                                <?php else: ?>
                                    <div class="review_exists_message">
                                        Вы уже оставили отзыв на этот товар. Вы можете отредактировать существующий отзыв.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="reviews_content">
                            <?php
                            // Сначала проверяем, есть ли у текущего пользователя отзыв
                            $userReview = null;
                            if (isset($_SESSION['user_id'])) {
                                $stmt = $pdo->prepare("
                                    SELECT r.*, u.user_name, u.user_firstname 
                                    FROM reviews r 
                                    JOIN users u ON r.user_id = u.user_id 
                                    WHERE r.product_id = ? AND r.user_id = ?
                                ");
                                $stmt->execute([$product_id, $_SESSION['user_id']]);
                                $userReview = $stmt->fetch();
                            }

                            // Если у пользователя есть отзыв, показываем его первым
                            if ($userReview): 
                            ?>
                                <div class="reviews_item my_review border">
                                    <div class="reviews_item_header">
                                        <div class="reviews_item_header_left">
                                            <div class="reviewer_name">
                                                Ваш отзыв
                                            </div>
                                            <div class="review_rating">
                                                <?php 
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $userReview['review_rating'] ? '★' : '☆';
                                                }
                                                ?>
                                            </div>
                                            <div class="review_date">
                                                <?php echo date('d.m.Y', strtotime($userReview['created_at'])); ?>
                                            </div>
                                        </div>
                                        <button class="edit_review_btn" onclick="document.getElementById('edit_form_<?php echo $userReview['review_id']; ?>').style.display = 'block';">
                                            Редактировать
                                        </button>
                                    </div>
                                    <div class="review_text">
                                        <?php echo nl2br(htmlspecialchars($userReview['review_text'])); ?>
                                    </div>
                                    
                                    <!-- Форма редактирования (скрыта по умолчанию) -->
                                    <form id="edit_form_<?php echo $userReview['review_id']; ?>" 
                                          action="/lib/edit_review.php" 
                                          method="POST" 
                                          class="edit_review_form" 
                                          style="display: none;">
                                        <input type="hidden" name="review_id" value="<?php echo $userReview['review_id']; ?>">
                                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                        <div class="rating_select">
                                            <label>Оценка:</label>
                                            <select name="rating" required>
                                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                                    <option value="<?php echo $i; ?>" <?php echo ($userReview['review_rating'] == $i) ? 'selected' : ''; ?>>
                                                        <?php echo $i; ?> - <?php echo $i == 5 ? 'Отлично' : ($i == 4 ? 'Хорошо' : ($i == 3 ? 'Нормально' : ($i == 2 ? 'Плохо' : 'Ужасно'))); ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="review_text">
                                            <label>Ваш отзыв:</label>
                                            <textarea name="review_text" required><?php echo htmlspecialchars($userReview['review_text']); ?></textarea>
                                        </div>
                                        <div class="edit_review_buttons">
                                            <button type="submit" class="submit_review">Сохранить</button>
                                            <button type="button" class="cancel_edit" onclick="document.getElementById('edit_form_<?php echo $userReview['review_id']; ?>').style.display = 'none';">
                                                Отмена
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php
                            // Получаем все остальные отзывы, кроме отзыва текущего пользователя
                            $stmt = $pdo->prepare("
                                SELECT r.*, u.user_name, u.user_firstname 
                                FROM reviews r 
                                JOIN users u ON r.user_id = u.user_id 
                                WHERE r.product_id = ? 
                                " . (isset($_SESSION['user_id']) ? "AND r.user_id != " . $_SESSION['user_id'] : "") . "
                                ORDER BY r.created_at DESC
                            ");
                            $stmt->execute([$product_id]);
                            $reviews = $stmt->fetchAll();

                            if ($reviews || $userReview): 
                                foreach ($reviews as $review):
                            ?>
                                <div class="reviews_item">
                                    <div class="reviews_item_header">
                                        <div class="reviews_item_header_left">
                                            <div class="reviewer_name">
                                                <?php echo htmlspecialchars($review['user_name'] . ' ' . $review['user_firstname']); ?>
                                            </div>
                                            <div class="review_rating">
                                                <?php 
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $review['review_rating'] ? '★' : '☆';
                                                }
                                                ?>
                                            </div>
                                            <div class="review_date">
                                                <?php echo date('d.m.Y', strtotime($review['created_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review_text">
                                        <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            else:
                            ?>
                                <p class="no_reviews">Пока нет отзывов. Будьте первым!</p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="rec">
                        <h2 class="rec_title">Рекомендованные товары</h2>
                        <?php require_once 'blocks/rec_tovar.php' ?>
                    </section>
                </div>
            </div>
        </section>
    </main>

    <?php require_once 'blocks/change.php' ?>
    <?php require_once 'blocks/footer.php' ?>

    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>

</body>
</html>

<?php
// Добавить в конец файла функцию склонения
function declension($number, $titles) {
    $cases = array(2, 0, 1, 1, 1, 2);
    return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}
?> 