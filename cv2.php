<?php
// Резюме: пошаговая анкета. Ответы хранятся в сессии до сохранения в cv3.php.
require_once 'config/init.php';
require_once 'module/resumeInput.php';
Auth::requireUser('applicant');

$answers = $_SESSION['cv'] ?? [];

// Нельзя перескочить через незаполненный шаг
$firstEmpty = count(Resume::STEPS);
foreach (Resume::STEPS as $i => [, $names]) {
    if (array_diff($names, array_keys($answers))) {
        $firstEmpty = $i;
        break;
    }
}
$step = min(toNumber(get('step')) ?? 0, $firstEmpty, count(Resume::STEPS) - 1);
[$question, $names] = Resume::STEPS[$step];

$errors = [];
if (isPost()) {
    $values = array_combine($names, array_map('post', $names));
    $answers = array_merge($answers, $values);
    try {
        (new Resume($values))->checkFields($names);
        $_SESSION['cv'] = $answers;
        redirect($step + 1 < count(Resume::STEPS) ? 'cv2.php?step=' . ($step + 1) : 'cv3.php');
    } catch (ValidationException $e) {
        $errors = $e->getErrors();
    }
}

$title = 'Создание резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" action="cv2.php?step=<?= $step ?>" class="form-card narrow">
        <p class="form-note">Шаг <?= $step + 1 ?> из <?= count(Resume::STEPS) ?></p>
        <h1><?= $question ?></h1>
        <?= Session::csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <?php foreach ($names as $name) { echo resumeInput($name, $answers[$name] ?? ''); } ?>
        <button type="submit" class="btn btn-block">Дальше</button>
        <?php if ($step > 0) { ?><p class="form-note"><a href="cv2.php?step=<?= $step - 1 ?>">Назад</a></p><?php } ?>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
