<?php
require_once 'config/init.php';
if (Auth::user()) {
    redirect('profile.php');
}

$error = '';
if (isPost()) {
    $password = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    if (Auth::attempt(post('username'), $password)) {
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
        <?= Session::csrfField() ?>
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
