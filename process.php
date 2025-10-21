<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Получаем данные из формы
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');

// Очищаем предыдущие ошибки
unset($_SESSION['errors']);

// Проверка данных
$errors = [];

if (empty($username)) {
    $errors[] = "Имя не может быть пустым";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Некорректный email";
}

// Если есть ошибки - возвращаем на главную
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: index.php");
    exit();
}

// Сохраняем в сессию
$_SESSION['username'] = htmlspecialchars($username);
$_SESSION['email'] = htmlspecialchars($email);

// Сохраняем в файл
$line = $username . ";" . $email . "\n";
file_put_contents("data.txt", $line, FILE_APPEND | LOCK_EX);

// === ДОБАВЛЯЕМ ВЫЗОВ API ===
require_once 'ApiClient.php';
$api = new ApiClient();
$apiData = $api->request();
$_SESSION['api_data'] = $apiData;

// === COOKIE ===
setcookie("last_submission", date('Y-m-d H:i:s'), time() + 3600, "/");

// Перенаправляем на главную
header("Location: index.php");
exit();
?>