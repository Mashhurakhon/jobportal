<?php
require_once 'config/init.php';

$errors = [];
if (isPost()) {
    $message = new Message(['name' => post('name'), 'email' => post('email'), 'message' => post('message')]);
    try {
        $message->save();
        Session::flash('Сообщение отправлено. Спасибо!');
        redirect('contact.php');
    } catch (ValidationException $e) {
        $errors = $e->getErrors();
    }
}

$title = 'Контакты';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1>Напишите нам</h1>
        <p>Вопрос, ошибка на сайте или предложение: сообщение получит администратор.</p>
        <?= Session::csrfField() ?>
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
