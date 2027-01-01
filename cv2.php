<?php
// Резюме: пошаговая анкета. Ответы хранятся в сессии до сохранения в cv3.php.
require_once 'config/init.php';
require_once 'module/resumeFields.php';
requireUser('applicant');

$answers = $_SESSION['cv'] ?? [];

// Нельзя перескочить через незаполненный шаг
$firstEmpty = count(RESUME_STEPS);
foreach (RESUME_STEPS as $i => [, $names]) {
    if (array_diff($names, array_keys($answers))) {
        $firstEmpty = $i;
        break;
    }
}
$step = min(toNumber(get('step')) ?? 0, $firstEmpty, count(RESUME_STEPS) - 1);
[$question, $names] = RESUME_STEPS[$step];

$errors = [];
if (isPost()) {
    $values = [];
    foreach ($names as $name) {
        $values[$name] = post($name);
        if ($error = resumeError($name, $values[$name])) {
            $errors[] = $error;
        }
    }
    $answers = array_merge($answers, $values);
    if (!$errors) {
        $_SESSION['cv'] = $answers;
        redirect($step + 1 < count(RESUME_STEPS) ? 'cv2.php?step=' . ($step + 1) : 'cv3.php');
    }
}

$title = 'Создание резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" action="cv2.php?step=<?= $step ?>" class="form-card narrow">
        <p class="form-note">Шаг <?= $step + 1 ?> из <?= count(RESUME_STEPS) ?></p>
        <h1><?= $question ?></h1>
        <?= csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <?php foreach ($names as $name) { echo resumeInput($name, $answers[$name] ?? ''); } ?>
        <button type="submit" class="btn btn-block">Дальше</button>
        <?php if ($step > 0) { ?><p class="form-note"><a href="cv2.php?step=<?= $step - 1 ?>">Назад</a></p><?php } ?>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
