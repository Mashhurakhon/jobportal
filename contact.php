<?php
require_once 'config/init.php';

$errors = [];
if (isPost()) {
    if (post('name') === '' || mb_strlen(post('name')) > 100) {
        $errors[] = 'Укажите имя.';
    }
    if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL) || strlen(post('email')) > 100) {
        $errors[] = 'Укажите правильный email.';
    }
    if (post('message') === '' || mb_strlen(post('message')) > 3000) {
        $errors[] = 'Напишите сообщение (до 3000 символов).';
    }
    if (!$errors) {
        query('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)', [post('name'), post('email'), post('message')]);
        flash('Сообщение отправлено. Спасибо!');
        redirect('contact.php');
    }
}

$title = 'Контакты';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1>Напишите нам</h1>
        <p>Вопрос, ошибка на сайте или предложение: сообщение получит администратор.</p>
        <?= csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <div class="form-grid">
            <label>Имя <input type="text" name="name" maxlength="100" value="<?= e(post('name')) ?>" required></label>
            <label>Email <input type="email" name="email" maxlength="100" value="<?= e(post('email')) ?>" required></label>
        </div>
        <label>Сообщение <textarea name="message" rows="6" maxlength="3000" required><?= e(post('message')) ?></textarea></label>
        <button type="submit" class="btn btn-block">Отправить</button>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
