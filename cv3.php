<?php
// Резюме: проверка всех полей и сохранение в базу. Здесь же резюме редактируется.
require_once 'config/init.php';
require_once 'module/resumeInput.php';
$user = Auth::requireUser('applicant');

$resume = Resume::ofUser($user);
$isNew = !$resume;
if ($isNew) {
    if (empty($_SESSION['cv'])) {
        redirect('cv1.php');
    }
    $resume = new Resume(['user_id' => $user->id] + $_SESSION['cv']);
}

$names = array_keys(Resume::FORM);
$errors = [];
if (isPost()) {
    $resume->fill(array_combine($names, array_map('post', $names)));
    try {
        $resume->save();
        unset($_SESSION['cv']);
        Session::flash('Резюме сохранено. Теперь можно откликаться на вакансии.');
        redirect('profile.php');
    } catch (ValidationException $e) {
        $errors = $e->getErrors();
    }
}

$title = 'Проверьте резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1><?= $isNew ? 'Проверьте резюме' : 'Изменить резюме' ?></h1>
        <?= Session::csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <div class="form-grid">
            <?php foreach ($names as $name) { if ($name !== 'info') { echo resumeInput($name, $resume->$name); } } ?>
        </div>
        <?= resumeInput('info', $resume->info) ?>
        <button type="submit" class="btn btn-block"><?= $isNew ? 'Опубликовать' : 'Сохранить' ?></button>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
