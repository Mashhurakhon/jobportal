<?php
// Проверка формы: собирает ошибки и в конце сообщает обо всех сразу
class Validator
{
    private array $errors = [];

    public function check(bool $ok, string $error): void
    {
        if (!$ok) {
            $this->errors[] = $error;
        }
    }

    // Обязательное поле с ограничением длины
    public function length(string $value, int $max, string $error): void
    {
        $this->check($value !== '' && mb_strlen($value) <= $max, $error);
    }

    public function email(string $value): void
    {
        $this->check(filter_var($value, FILTER_VALIDATE_EMAIL) && strlen($value) <= 100, 'Укажите правильный email.');
    }

    public function finish(): void
    {
        if ($this->errors) {
            throw new ValidationException($this->errors);
        }
    }
}
