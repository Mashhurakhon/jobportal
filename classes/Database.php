<?php
// Подключение к базе данных. На весь сайт создаётся один объект: Database::get().
// Локально (XAMPP / OpenServer) используется MySQL, база "employment".
// На хостинге адрес базы PostgreSQL передаётся в переменной окружения DATABASE_URL.
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        [$dsn, $user, $password] = $this->settings();
        $this->pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function get(): Database
    {
        try {
            return self::$instance ??= new Database();
        } catch (PDOException $e) {
            error_log('Ошибка подключения к БД: ' . $e->getMessage());
            http_response_code(503);
            exit('Не удалось подключиться к базе данных. Попробуйте обновить страницу через минуту.');
        }
    }

    // Запрос с параметрами (защита от SQL-инъекций)
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Несколько команд SQL из файла
    public function runFile(string $path): void
    {
        $this->pdo->exec(file_get_contents($path));
    }

    public function lastId(): int
    {
        return (int)$this->pdo->lastInsertId();
    }

    // Выполняет действия как одно целое: при ошибке все изменения отменяются
    public function transaction(callable $action): void
    {
        $this->pdo->beginTransaction();
        try {
            $action($this);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function settings(): array
    {
        $url = getenv('DATABASE_URL');
        if ($url) {
            $db = parse_url($url);
            $dsn = 'pgsql:host=' . $db['host'] . ';port=' . ($db['port'] ?? 5432)
                 . ';dbname=' . ltrim($db['path'], '/')
                 . ';sslmode=' . (getenv('DB_SSLMODE') ?: 'require');
            return [$dsn, urldecode($db['user']), urldecode($db['pass'] ?? '')];
        }
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost')
             . ';dbname=' . (getenv('DB_NAME') ?: 'employment') . ';charset=utf8mb4';
        return [$dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: ''];
    }
}
