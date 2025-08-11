<?php
session_start();
require 'db.php'; // Подключаем файл с настройками БД

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Проверка на существование пользователя с такой почтой
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['user_password'])) {
        // Успешная авторизация
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_email'] = $user['user_email'];
        $_SESSION['user_role'] = $user['user_role'];
        $_SESSION['user_name'] = $user['user_name'];
        $_SESSION['user_firstname'] = $user['user_firstname'];
        
        // Добавляем сообщение об успешном входе
        $_SESSION['success_message'] = 'Вы успешно вошли в систему!';
        header("Location: /index.php");
        exit;
    } else {
        if (!$user) {
            $_SESSION['error_message'] = 'Пользователь с таким email не найден!';
        } else {
            $_SESSION['error_message'] = 'Неверный пароль!';
        }
        header("Location: /signin.php");
        exit;
    }
}
?>
