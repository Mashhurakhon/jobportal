<?php
// Вход, выход и проверка прав
class Auth
{
    private static ?User $user = null;

    // Текущий пользователь или null
    public static function user(): ?User
    {
        if (!self::$user && !empty($_SESSION['user_id'])) {
            self::$user = User::find($_SESSION['user_id']);
        }
        return self::$user;
    }

    // Проверяет логин и пароль. Возвращает true, если вход выполнен.
    public static function attempt(string $login, string $password): bool
    {
        $user = User::findByLogin($login);
        if (!$user || !$user->checkPassword($password)) {
            return false;
        }
        self::login($user);
        return true;
    }

    public static function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        self::$user = $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
    }

    // Пускает на страницу только вошедших (и только с нужной ролью)
    public static function requireUser(?string $role = null): User
    {
        $user = self::user();
        if (!$user) {
            Session::flash('Сначала войдите в аккаунт.', 'warning');
            redirect('signin.php');
        }
        if ($role && $user->role !== $role) {
            Session::flash('Эта страница недоступна для вашего типа аккаунта.', 'warning');
            redirect('profile.php');
        }
        return $user;
    }
}
