<?php 
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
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
                <form id="registrationForm" action="lib/registration.php" class="border back_color color_text" method="POST" onsubmit="return validateForm()">
                    <h2>Регистрация</h2>
                    <label for="email">Почта</label>
                    <input type="email" id="email" name="email" placeholder="e-mail..." class="border" required>

                    <label for="f_name">Фамилия</label>
                    <input type="text" id="f_name" name="f_name" placeholder="Фамилия.." class="border" required minlength="2" pattern="^[А-Яа-яЁё]{2,}$" title="На кириллице без пробелов не менее 2 символов">

                    <label for="name">Имя</label>
                    <input type="text" id="name" name="name" placeholder="Имя.." class="border" required minlength="2" pattern="^[А-Яа-яЁё]{2,}$" title="На кириллице без пробелов не менее 2 символов">

                    <label for="phone">Введите номер телефона:</label>
                    <input type="text" id="phone" name="phone" placeholder="+7 (___) ___-__-__" maxlength="18" oninput="formatPhone(this)"  class="border" required>
                    
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="пароль..." class="border" required minlength="6" title="Минимальная длина пароля 6 символов">
                    
                    <label for="r_password">Повторите пароль</label>
                    <input type="password" id="r_password" name="r_password" placeholder="повторите пароль..." class="border" required minlength="6" title="Минимальная длина пароля 6 символов">
                    
                    <a href="signin.php">Уже есть аккаунт? Войти</a>
                    <button type="submit" class="border color_text">Зарегистрироваться</button>
                    <?php
                        session_start();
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
        </section>

    </main>


    <?php 
    require_once 'blocks/change.php'
    ?>

    <?php require_once 'blocks/footer.php' ?>


    <script>
            function formatPhone(input) {
            // Удаляем все символы, кроме цифр
            let value = input.value.replace(/\D/g, '');

            // Ограничиваем до 11 цифр (включая код страны)
            if (value.length > 11) {
                value = value.slice(0, 11);
            }

            // Форматируем номер в виде +7 (XXX) XXX-XX-XX
            let formattedValue = '';
            if (value.length > 0) {
                formattedValue = '+7 ';
            }
            if (value.length > 1) {
                formattedValue += '(' + value.slice(1, 4);
            }
            if (value.length >= 4) {
                formattedValue += ') ' + value.slice(4, 7);
            }
            if (value.length >= 7) {
                formattedValue += '-' + value.slice(7, 9);
            }
            if (value.length >= 9) {
                formattedValue += '-' + value.slice(9, 11);
            }

            input.value = formattedValue;
        }
        function validateForm() {
            const fName = document.getElementById('f_name').value;
            const name = document.getElementById('name').value;
            const password = document.getElementById('password').value;
            const rPassword = document.getElementById('r_password').value;
            
            const namePattern = /^[А-Яа-яЁё]{2,}$/; // Проверка на фамилию и имя

            if (!namePattern.test(fName)) {
                alert("Фамилия должна содержать не менее 2 символов кириллицы без пробелов.");
                return false; // Остановить отправку формы
            }

            if (!namePattern.test(name)) {
                alert("Имя должно содержать не менее 2 символов кириллицы без пробелов.");
                return false; // Остановить отправку формы
            }

            if (password.length < 6) {
                alert("Пароль должен содержать не менее 6 символов.");
                return false; // Остановить отправку формы
            }

            if (password !== rPassword) {
                alert("Пароли не совпадают.");
                return false; // Остановить отправку формы
            }

            return true; // Разрешить отправку формы
        }

    </script>
    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>
</body>
</html>