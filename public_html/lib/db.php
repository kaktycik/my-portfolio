<?php
$user = 'h923348r_gs';
$password = '913782@Aa';
$db = 'h923348r_gs';
$host = 'localhost';
$port = 3306;

try {
    // Создаем DSN (Data Source Name)
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

    // Создаем новое соединение с базой данных
    $pdo = new PDO($dsn, $user, $password);

    // Устанавливаем режим обработки ошибок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Обработка ошибок подключения
    echo "Ошибка подключения: " . $e->getMessage();
}
?>