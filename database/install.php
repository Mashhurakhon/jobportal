<?php
// Запускается на хостинге при старте сервера: если база пустая, создаёт таблицы и демонстрационные данные.
// Пароли демо-аккаунтов и администратора берутся из переменных DEMO_PASSWORD и ADMIN_PASSWORD.
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../config/autoload.php';
$db = Database::get();

if (!getenv('DATABASE_URL') || $db->query("SELECT to_regclass('public.users')")->fetchColumn()) {
    exit;
}
if (!getenv('DEMO_PASSWORD') || !getenv('ADMIN_PASSWORD')) {
    fwrite(STDERR, "Задайте DEMO_PASSWORD и ADMIN_PASSWORD\n");
    exit(1);
}

$db->transaction(function (Database $db) {
    $db->runFile(__DIR__ . '/employment.pgsql.sql');
    $passwords = [
        'admin' => getenv('ADMIN_PASSWORD'),
        'demo_employer' => getenv('DEMO_PASSWORD'),
        'demo_applicant' => getenv('DEMO_PASSWORD'),
    ];
    foreach ($passwords as $name => $password) {
        $db->query('UPDATE users SET password = ? WHERE fullname = ?', [password_hash($password, PASSWORD_DEFAULT), $name]);
    }
});
echo "База данных создана\n";
