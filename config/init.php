<?php
// Общий файл: подключается в начале каждой страницы.

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/functions.php';

Session::start();
Database::get(); // если база недоступна, сообщение появится до вывода страницы
