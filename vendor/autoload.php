<?php
function customAutoload($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
}
spl_autoload_register('customAutoload');

// Подключаем нужные классы вручную
require_once __DIR__ . '/../ApiClient.php';
require_once __DIR__ . '/../UserInfo.php';
?>