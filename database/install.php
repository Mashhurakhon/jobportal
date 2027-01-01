<?php
// Запускается на хостинге при старте сервера: если база пустая, создаёт таблицы и демонстрационные данные.
// Пароли демо-аккаунтов и администратора берутся из переменных DEMO_PASSWORD и ADMIN_PASSWORD.
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../config/db.php';

if (!getenv('DATABASE_URL') || $pdo->query("SELECT to_regclass('public.users')")->fetchColumn()) {
    exit;
}
if (!getenv('DEMO_PASSWORD') || !getenv('ADMIN_PASSWORD')) {
    fwrite(STDERR, "Задайте DEMO_PASSWORD и ADMIN_PASSWORD\n");
    exit(1);
}

$pdo->beginTransaction();
$pdo->exec(file_get_contents(__DIR__ . '/employment.pgsql.sql'));
$update = $pdo->prepare("UPDATE users SET password = ? WHERE fullname = ?");
$update->execute([password_hash(getenv('ADMIN_PASSWORD'), PASSWORD_DEFAULT), 'admin']);
foreach (['demo_employer', 'demo_applicant'] as $name) {
    $update->execute([password_hash(getenv('DEMO_PASSWORD'), PASSWORD_DEFAULT), $name]);
}
$pdo->commit();
echo "База данных создана\n";
