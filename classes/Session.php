<?php
// Сессия: сообщения между страницами и защита форм от подделки запросов (CSRF)
class Session
{
    public static function start(): void
    {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || !empty($_SERVER['HTTPS']),
        ]);
        session_start();
    }

    // Сообщение, которое покажется на следующей странице
    public static function flash(string $text, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['text' => $text, 'type' => $type];
    }

    // Возвращает сообщение и сразу удаляет его
    public static function takeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    public static function csrfField(): string
    {
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
    }

    public static function checkCsrf(): void
    {
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf'))) {
            http_response_code(400);
            exit('Форма устарела. Вернитесь назад, обновите страницу и отправьте её ещё раз.');
        }
    }
}
