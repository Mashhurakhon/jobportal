<?php
// Пользователь: соискатель, работодатель или администратор
class User extends Model
{
    protected const TABLE = 'users';
    protected const FIELDS = ['fullname', 'email', 'password', 'role'];

    public const ROLES = ['applicant' => 'Соискатель', 'employer' => 'Работодатель'];

    public function isApplicant(): bool
    {
        return $this->role === 'applicant';
    }

    public function isEmployer(): bool
    {
        return $this->role === 'employer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function roleName(): string
    {
        return self::ROLES[$this->role] ?? 'Администратор';
    }

    public function checkPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public static function findByLogin(string $login): ?static
    {
        return static::one('SELECT * FROM users WHERE fullname = ? OR email = ?', [$login, mb_strtolower($login)]);
    }

    // Регистрация: проверяет форму и сохраняет пароль в виде хеша
    public static function register(string $name, string $email, string $password, string $repeat, string $role): static
    {
        $form = new Validator();
        $form->check(mb_strlen($name) >= 3 && mb_strlen($name) <= 50 && !str_contains($name, '@'),
            'Имя пользователя: от 3 до 50 символов, без знака @.');
        $form->email($email);
        $form->check(strlen($password) >= 8 && strlen($password) <= 72,
            'Пароль должен быть не короче 8 символов и не длиннее 72.');
        $form->check($password === $repeat, 'Пароли не совпадают.');
        $form->check(isset(self::ROLES[$role]), 'Выберите, кто вы.');
        $form->finish();

        $busy = static::one('SELECT id FROM users WHERE fullname = ? OR email = ?', [$name, $email]);
        $form->check(!$busy, 'Пользователь с таким именем или email уже есть.');
        $form->finish();

        $user = new static([
            'fullname' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        $user->save();
        return $user;
    }
}
