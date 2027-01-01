<?php
require_once 'config/init.php';
if (currentUser()) {
    redirect('profile.php');
}

$errors = [];
if (isPost()) {
    $name = post('username');
    $email = mb_strtolower(post('email'));
    $pass = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    $role = post('role');

    if (mb_strlen($name) < 3 || mb_strlen($name) > 50 || str_contains($name, '@')) {
        $errors[] = 'Имя пользователя: от 3 до 50 символов, без знака @.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Укажите правильный email.';
    }
    if (strlen($pass) < 8 || strlen($pass) > 72) {
        $errors[] = 'Пароль должен быть не короче 8 символов и не длиннее 72.';
    }
    if ($pass !== ($_POST['cp'] ?? '')) {
        $errors[] = 'Пароли не совпадают.';
    }
    if (!isset(ROLES[$role])) {
        $errors[] = 'Выберите, кто вы.';
    }
    if (!$errors && query('SELECT id FROM users WHERE fullname = ? OR email = ?', [$name, $email])->fetch()) {
        $errors[] = 'Пользователь с таким именем или email уже есть.';
    }

    if (!$errors) {
        query('INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)',
            [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
        login($pdo->lastInsertId());
        flash('Аккаунт создан. Добро пожаловать!');
        redirect('profile.php');
    }
}

$title = 'Регистрация';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card narrow">
        <h1>Регистрация</h1>
        <?= csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <label>Кто вы
            <select name="role">
                <?php foreach (ROLES as $key => $name) { ?>
                    <option value="<?= $key ?>" <?= post('role') === $key ? 'selected' : '' ?>><?= $name ?></option>
                <?php } ?>
            </select>
        </label>
        <label>Имя пользователя
            <input type="text" name="username" value="<?= e(post('username')) ?>" minlength="3" maxlength="50" autocomplete="username" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= e(post('email')) ?>" maxlength="100" autocomplete="email" required>
        </label>
        <label>Пароль (не короче 8 символов)
            <input type="password" name="pass" minlength="8" maxlength="72" autocomplete="new-password" required>
        </label>
        <label>Подтвердите пароль
            <input type="password" name="cp" minlength="8" maxlength="72" autocomplete="new-password" required>
        </label>
        <button type="submit" class="btn btn-block">Зарегистрироваться</button>
        <p class="form-note">Уже есть аккаунт? <a href="signin.php">Войти</a></p>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
