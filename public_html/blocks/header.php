<?php 
session_start();
?>

<header class="header back_color">
    <div class="container">
        <div class="header_content d-flex">
            <img src="logo.webp" alt="logo" class="logo">
            <ul class="nav color_text">
                <li><a href="index.php" class="">Главная</a></li>
                <li><a href="catalog.php" class="">Каталог</a></li>
            </ul>
            <form action="" method="get" class="d-flex">
                <input type="text" name="query" placeholder="Поиск..." class="border" autocomplete="off">
                <button type="submit" class="border">&#128269;</button>
                <div class="search-results"></div>
            </form>
            <ul class="nav color_text">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="admin.php">Админ панель</a></li>
                    <?php endif; ?>
                    <li><a href="profile.php">Личный кабинет</a></li>
                    <li><a href="lib/logout.php">Выйти</a></li>
                    
                <?php else: ?>
                    <li><a href="signin.php">Войти</a></li>
                <?php endif; ?>
            </ul>
            <div class="burger color_text">
                <span>≡</span>
            </div>
        </div>
        <div class="burger_menu">
            <div class="nav_burger color_text">
                <a href="index.php" class="">Главная</a>
                <a href="catalog.php" class="">Каталог</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="">Личный кабинет</a>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin.php" class="">Админ панель</a>
                    <?php endif; ?>
                    <a href="lib/logout.php" class="">Выйти</a>
                    
                <?php else: ?>
                    <a href="signin.php" class="">Войти</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<script src="js/search.js"></script>