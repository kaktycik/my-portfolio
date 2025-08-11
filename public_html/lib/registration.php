<?php
session_start();
require 'db.php'; // Подключаем файл с настройками БД

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $email = trim($_POST['email']);
    $f_name = trim($_POST['f_name']);
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $r_password = trim($_POST['r_password']);

    // Добавляем валидацию email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = 'Неверный формат email!';
        header("Location: /signup.php");
        exit;
    }

    // Проверка длины пароля
    if (strlen($password) < 6) {
        $_SESSION['error_message'] = 'Пароль должен содержать минимум 6 символов!';
        header("Location: /signup.php");
        exit;
    }

    // Проверка формата телефона
    if (!preg_match('/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/', $phone)) {
        $_SESSION['error_message'] = 'Неверный формат номера телефона!';
        header("Location: /signup.php");
        exit;
    }

    // Проверка на совпадение паролей
    if ($password !== $r_password) {
        $_SESSION['error_message'] = 'Пароли не совпадают!';
        header("Location: /signup.php"); // Перенаправление обратно на страницу регистрации
        exit;
    }

    // Хешируем пароль
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Проверка на существование пользователя с такой почтой или номером телефона
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_email = :email OR user_phone = :phone");
    $stmt->execute(['email' => $email, 'phone' => $phone]);
    $existingUser  = $stmt->fetch();

    if ($existingUser ) {
        $_SESSION['error_message'] = 'Пользователь с такой почтой или номером телефона уже зарегистрирован!';
        header("Location: /signup.php"); // Перенаправление обратно на страницу регистрации
        exit;
    }

    // Вставка нового пользователя в базу данных
    try {
        $stmt = $pdo->prepare("INSERT INTO users (user_email, user_name, user_firstname, user_password, user_phone, user_role) VALUES (:email, :name, :f_name, :password, :phone, 'user')");
        $stmt->execute([
            'email' => $email,
            'name' => $name,
            'f_name' => $f_name,
            'password' => $hashed_password,
            'phone' => $phone
        ]);
        
        $_SESSION['success_message'] = "Регистрация успешна, теперь можете авторизоваться.";
        header("Location: /signin.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Ошибка при регистрации. Попробуйте позже.';
        header("Location: /signup.php");
        exit;
    }
}
?>