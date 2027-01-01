<?php
// Подключение к базе данных через PDO.
// Локально (XAMPP / OpenServer) используется MySQL, база "employment".
// На хостинге адрес базы PostgreSQL передаётся в переменной окружения DATABASE_URL.

$databaseUrl = getenv('DATABASE_URL');

if ($databaseUrl) {
    $db = parse_url($databaseUrl);
    $dsn = 'pgsql:host=' . $db['host'] . ';port=' . ($db['port'] ?? 5432)
         . ';dbname=' . ltrim($db['path'], '/')
         . ';sslmode=' . (getenv('DB_SSLMODE') ?: 'require');
    $user = urldecode($db['user']);
    $password = urldecode($db['pass'] ?? '');
} else {
    $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost')
         . ';dbname=' . (getenv('DB_NAME') ?: 'employment') . ';charset=utf8mb4';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
}

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    error_log('Ошибка подключения к БД: ' . $e->getMessage());
    http_response_code(503);
    exit('Не удалось подключиться к базе данных. Попробуйте обновить страницу через минуту.');
}
