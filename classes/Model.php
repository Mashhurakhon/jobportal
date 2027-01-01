<?php
// Родительский класс для всех таблиц. Один объект - одна запись.
// Потомок задаёт таблицу, поля и правила проверки, остальное получает по наследству.
abstract class Model
{
    protected const TABLE = '';
    protected const FIELDS = [];

    protected array $data;

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    // Чтение поля записи: $vacancy->title
    public function __get(string $name): mixed
    {
        return $this->data[$name] ?? null;
    }

    public function fill(array $values): void
    {
        $this->data = array_merge($this->data, $values);
    }

    // Проверка перед сохранением. Потомки переопределяют этот метод.
    protected function validate(): void
    {
    }

    // Добавляет новую запись или обновляет существующую
    public function save(): void
    {
        $this->validate();
        $values = array_map(fn($field) => $this->data[$field] ?? '', static::FIELDS);
        if ($this->id) {
            $set = implode(', ', array_map(fn($field) => "$field = ?", static::FIELDS));
            self::db()->query('UPDATE ' . static::TABLE . " SET $set WHERE id = ?", [...$values, $this->id]);
        } else {
            $fields = implode(', ', static::FIELDS);
            $marks = implode(', ', array_fill(0, count($values), '?'));
            self::db()->query('INSERT INTO ' . static::TABLE . " ($fields) VALUES ($marks)", $values);
            $this->data['id'] = self::db()->lastId();
        }
    }

    public function delete(): void
    {
        self::db()->query('DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$this->id]);
    }

    public static function find(?int $id): ?static
    {
        return static::one('SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id]);
    }

    // Последние записи для страницы администратора
    public static function latest(int $limit): array
    {
        return static::many('SELECT * FROM ' . static::TABLE . " ORDER BY created_at DESC, id DESC LIMIT $limit");
    }

    // Первая найденная запись как объект или null
    protected static function one(string $sql, array $params = []): ?static
    {
        $row = self::db()->query($sql, $params)->fetch();
        return $row ? new static($row) : null;
    }

    // Все найденные записи как массив объектов
    protected static function many(string $sql, array $params = []): array
    {
        return array_map(fn($row) => new static($row), self::db()->query($sql, $params)->fetchAll());
    }

    protected static function db(): Database
    {
        return Database::get();
    }
}
