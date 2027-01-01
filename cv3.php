<?php
// Резюме: проверка всех полей и сохранение в базу. Здесь же резюме редактируется.
require_once 'config/init.php';
require_once 'module/resumeFields.php';
$user = requireUser('applicant');

$saved = query('SELECT * FROM resumes WHERE user_id = ?', [$user['id']])->fetch();
$resume = $saved ?: ($_SESSION['cv'] ?? []);
if (!$resume) {
    redirect('cv1.php');
}

$names = array_keys(RESUME_FIELDS);
$errors = [];
if (isPost()) {
    foreach ($names as $name) {
        $resume[$name] = post($name);
        if ($error = resumeError($name, $resume[$name])) {
            $errors[] = $error;
        }
    }
    if (!$errors) {
        $values = array_map(fn($name) => $resume[$name], $names);
        if ($saved) {
            $set = implode(', ', array_map(fn($name) => "$name = ?", $names));
            query("UPDATE resumes SET $set WHERE user_id = ?", [...$values, $user['id']]);
        } else {
            $marks = implode(', ', array_fill(0, count($names) + 1, '?'));
            query('INSERT INTO resumes (' . implode(', ', $names) . ", user_id) VALUES ($marks)", [...$values, $user['id']]);
        }
        unset($_SESSION['cv']);
        flash('Резюме сохранено. Теперь можно откликаться на вакансии.');
        redirect('profile.php');
    }
}

$title = 'Проверьте резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1><?= $saved ? 'Изменить резюме' : 'Проверьте резюме' ?></h1>
        <?= csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <div class="form-grid">
            <?php foreach ($names as $name) { if ($name !== 'info') { echo resumeInput($name, $resume[$name] ?? ''); } } ?>
        </div>
        <?= resumeInput('info', $resume['info'] ?? '') ?>
        <button type="submit" class="btn btn-block"><?= $saved ? 'Сохранить' : 'Опубликовать' ?></button>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
