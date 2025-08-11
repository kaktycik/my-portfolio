<?php 
session_start();
require_once 'lib/db.php';
 
// Функция для склонения
function declOfNum($number, $titles) {
    $cases = array(2, 0, 1, 1, 1, 2);
    return $number . ' ' . $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}

// Получаем топ-3 популярных товара по количеству отзывов
$popular_sql = "SELECT p.*, 
                COUNT(r.review_id) as review_count,
                COALESCE(AVG(r.review_rating), 0) as avg_rating
                FROM products p
                LEFT JOIN reviews r ON p.product_id = r.product_id
                GROUP BY p.product_id
                ORDER BY review_count DESC, avg_rating DESC
                LIMIT 3";
$popular_stmt = $pdo->query($popular_sql);
$popular_products = $popular_stmt->fetchAll(PDO::FETCH_ASSOC);

// Получаем параметры фильтрации и сортировки
$categories = isset($_GET['categories']) ? $_GET['categories'] : [];
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Формируем SQL запрос
$sql = "SELECT p.*, 
        COALESCE(AVG(r.review_rating), 0) as avg_rating,
        COUNT(r.review_id) as review_count
        FROM products p
        LEFT JOIN reviews r ON p.product_id = r.product_id";

if (!empty($categories)) {
    $sql .= " WHERE p.product_category IN (" . str_repeat('?,', count($categories) - 1) . '?)';
}

$sql .= " GROUP BY p.product_id";

// Добавляем сортировку
switch ($sort) {
    case 'rating':
        $sql .= " ORDER BY avg_rating DESC";
        break;
    case 'price_asc':
        $sql .= " ORDER BY p.product_price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY p.product_price DESC";
        break;
    case 'newest':
    default:
        $sql .= " ORDER BY p.created_at DESC";
        break;
}

try {
    $stmt = $pdo->prepare($sql);
    if (!empty($categories)) {
        $stmt->execute($categories);
    } else {
        $stmt->execute();
    }
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}

// Получаем список всех категорий
$all_categories = $pdo->query("SELECT DISTINCT product_category FROM products")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров</title>
    <!-- Для всех страниц -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- font-family: "Roboto", serif; -->
    <link rel="stylesheet" href="styles/catalog.css">
</head>
<body class="body_color">
    
    <?php require_once 'blocks/header.php' ?>

    <main>
        <section class="popular-slider">
            <div class="container">
                <h2>Популярные товары</h2>
                <div class="slider-container border">
                    <div class="slider-wrapper ">
                        <?php foreach ($popular_products as $product): ?>
                            <div class="slider-slide">
                                <div class="slide-background" style="background-image: url('<?= htmlspecialchars($product['product_image']) ?>')"></div>
                                <div class="slide-content">
                                    <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                                    <div class="rating-wrapper">
                                        <div class="stars">
                                            <?php
                                            $rating = round($product['avg_rating'] * 2) / 2;
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($rating >= $i) {
                                                    echo '★';
                                                } elseif ($rating > $i - 1) {
                                                    echo '⯨';
                                                } else {
                                                    echo '☆';
                                                }
                                            }
                                            ?>
                                        </div>
                                        <span class="review-count">(<?= declOfNum($product['review_count'], ['отзыв', 'отзыва', 'отзывов']) ?>)</span>
                                    </div>
                                    <a href="product.php?id=<?= $product['product_id'] ?>" class="slide-button back_color border color_text" target="_blank">Подробнее</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="slider-button prev">❮</button>
                    <button class="slider-button next">❯</button>
                </div>
            </div>
        </section>

        <section class="catalog">
            <div class="container">
                <div class="catalog_content">
                    <!-- Фильтр -->
                    <div class="filter">
                        <h2>Фильтры</h2>
                        <form action="" method="GET">
                            <div class="filter_group">
                                <label>Категории:</label>
                                <div class="categories-list">
                                    <?php foreach ($all_categories as $cat): ?>
                                        <label class="category-checkbox">
                                            <input type="checkbox" 
                                                   name="categories[]" 
                                                   value="<?= htmlspecialchars($cat) ?>"
                                                   <?= in_array($cat, $categories) ? 'checked' : '' ?>>
                                            <?= htmlspecialchars($cat) ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="filter_group">
                                <label>Сортировка:</label>
                                <select name="sort" class="border">
                                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Сначала новые</option>
                                    <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>По рейтингу</option>
                                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>По цене ↑</option>
                                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>По цене ↓</option>
                                </select>
                            </div>
                            
                            <div class="filter_buttons">
                                <button type="submit" class="back_color border color_text">Применить</button>
                                <a href="catalog.php" class="border">Сбросить</a>
                            </div>
                        </form>
                    </div>

                    <!-- Товары -->
                    <div class="products">
                        <?php foreach ($products as $product): ?>
                            <div class="products_item">
                                <img src="<?= htmlspecialchars($product['product_image']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
                                <div class="product_info">
                                    <div>
                                        <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                                        <p><?= htmlspecialchars($product['product_description']) ?></p>
                                        <div class="rating">
                                            <div class="stars">
                                                <?php
                                                $rating = round($product['avg_rating'] * 2) / 2;
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($rating >= $i) {
                                                        echo '★';
                                                    } elseif ($rating > $i - 1) {
                                                        echo '⯨';
                                                    } else {
                                                        echo '☆';
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <span class="review-counts">(<?= declOfNum($product['review_count'], ['отзыв', 'отзыва', 'отзывов']) ?>)</span>
                                        </div>
                                    </div>
                                    <div class="product_bottom">
                                        <div class="price"><?= number_format($product['product_price'], 0, '', ' ') ?> ₽</div>
                                        <a href="product.php?id=<?= $product['product_id'] ?>" class="back_color border color_text" target="_blank">Подробнее</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <?php require_once 'blocks/change.php' ?>
    <?php require_once 'blocks/footer.php' ?>

    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>
    <script src="js/slider.js"></script>
</body>
</html>