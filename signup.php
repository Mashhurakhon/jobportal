<?php
require_once 'config/init.php';
if (Auth::user()) {
    redirect('profile.php');
}

$errors = [];
if (isPost()) {
    $password = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    $repeat = is_string($_POST['cp'] ?? null) ? $_POST['cp'] : '';
    try {
        $user = User::register(post('username'), mb_strtolower(post('email')), $password, $repeat, post('role'));
        Auth::login($user);
        Session::flash('Аккаунт создан. Добро пожаловать!');
        redirect('profile.php');
    } catch (ValidationException $e) {
        $errors = $e->getErrors();
    }
}

$title = 'Регистрация';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card narrow">
        <h1>Регистрация</h1>
        <?= Session::csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <label>Кто вы
            <select name="role">
                <?php foreach (User::ROLES as $key => $name) { ?>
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
