<?php 
session_start();
if (isset($_SESSION['success_message'])) {
    echo "<script>alert('" . $_SESSION['success_message'] . "');</script>";
    unset($_SESSION['success_message']);
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <!-- Для всех страниц -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- font-family: "Roboto", serif; -->
     <link rel="stylesheet" href="styles/sign.css">
     <link rel="stylesheet" href="styles/rec_tovar.css">
</head>
<body class="body_color">
    <?php require_once 'blocks/header.php' ?>



    <main>
        <section class="form_rec">
            <div class="container">
                <div class="form_rec_content d-flex">
                    <form action="lib/login.php" method="POST" class="border back_color color_text">
                        <h2>Вход</h2>
                        <label for="email">Почта</label>
                        <input type="email" id="email" name="email" placeholder="e-mail..." class="border" required>
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password" placeholder="пароль..." class="border" required>
                        <a href="signup.php">Нет аккаунта? Зарегистрироваться</a>
                        <button type="submit" class="border color_text">Войти</button>
                        <?php
                            if (isset($_SESSION['error_message'])) {
                                echo "<div class='error'>{$_SESSION['error_message']}</div>";
                                unset($_SESSION['error_message']);
                            }

                            if (isset($_SESSION['success_message'])) {
                                echo "<div class='success'>{$_SESSION['success_message']}</div>";
                                unset($_SESSION['success_message']);
                            }
                        ?>
                    </form>
                    <div class="rec_tovar">
                        <h2 class="rec_tovar_title">Рекомендации</h2>

                        <?php require_once 'blocks/rec_sign.php' ?>
                    </div>
                    
                </div>
            </div>
        </section>

    </main>


    <?php 
    require_once 'blocks/change.php'
    ?>

    <?php require_once 'blocks/footer.php' ?>


    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>
</body>
</html>