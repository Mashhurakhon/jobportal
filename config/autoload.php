<?php
// Подключает файл класса при первом обращении: Vacancy -> classes/Vacancy.php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});
