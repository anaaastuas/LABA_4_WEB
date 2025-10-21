<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа №4</title>
</head>
<body>
    <h1>Лабораторная работа №4</h1>
    
    <!-- Вывод ошибок -->
    <?php if(isset($_SESSION['errors'])): ?>
        <ul style="color:red;">
            <?php foreach($_SESSION['errors'] as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
    <!-- Вывод данных из сессии -->
    <?php if(isset($_SESSION['username'])): ?>
        <h3>Данные из сессии:</h3>
        <ul>
            <li>Имя: <?= $_SESSION['username'] ?></li>
            <li>Email: <?= $_SESSION['email'] ?></li>
        </ul>
    <?php else: ?>
        <p>Данных в сессии пока нет.</p>
    <?php endif; ?>
    
    <!-- Информация о пользователе -->
    <?php
    require_once 'UserInfo.php';
    $info = UserInfo::getInfo();
    echo "<h3>Информация о пользователе:</h3>";
    foreach ($info as $key => $val) {
        echo htmlspecialchars($key) . ': ' . htmlspecialchars($val) . '<br>';
    }
    ?>
    
    <!-- Данные из API -->
    <?php if (isset($_SESSION['api_data'])): ?>
        <h3>Данные из API (первые 3 репозитория GitHub):</h3>
        <?php $repos = array_slice($_SESSION['api_data'], 0, 3); ?>
        <?php foreach ($repos as $repo): ?>
            <strong><?= htmlspecialchars($repo['name'] ?? '') ?></strong><br>
            URL: <?= htmlspecialchars($repo['html_url'] ?? '') ?><br><br>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Cookie -->
    <?php if (isset($_COOKIE['last_submission'])): ?>
        <p>Последняя отправка формы: <?= htmlspecialchars($_COOKIE['last_submission']) ?></p>
    <?php endif; ?>
    
    <br>
    <a href="form.html">Заполнить форму</a> | 
    <a href="view.php">Посмотреть все данные</a>
</body>
</html>