<?php
require_once 'config/init.php';
if (currentUser()) {
    redirect('profile.php');
}

$error = '';
if (isPost()) {
    $name = post('username');
    $found = query('SELECT * FROM users WHERE fullname = ? OR email = ?', [$name, mb_strtolower($name)])->fetch();
    if ($found && password_verify($_POST['pass'] ?? '', $found['password'])) {
        login($found['id']);
        redirect('profile.php');
    }
    $error = 'Неверный логин или пароль.';
}

$title = 'Вход';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card narrow">
        <h1>Вход</h1>
        <?= csrfField() ?>
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <label>Имя пользователя или email
            <input type="text" name="username" value="<?= e(post('username')) ?>" autocomplete="username" required>
        </label>
        <label>Пароль
            <input type="password" name="pass" autocomplete="current-password" required>
        </label>
        <button type="submit" class="btn btn-block">Войти</button>
        <p class="form-note">Нет аккаунта? <a href="signup.php">Зарегистрироваться</a></p>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
