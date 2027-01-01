<?php
// Добавление вакансии, а с параметром id - изменение существующей
require_once 'config/init.php';
$user = Auth::requireUser('employer');

$job = new Vacancy(['user_id' => $user->id]);
if (get('id') !== '') {
    $job = Vacancy::findOwned(toNumber(get('id')), $user);
    if (!$job) {
        notFound('Такой вакансии нет');
    }
}
$isNew = !$job->id;

$errors = [];
if (isPost()) {
    foreach (Vacancy::FORM_FIELDS as $field) {
        $job->fill([$field => post($field)]);
    }
    try {
        $job->save();
        Session::flash($isNew ? 'Вакансия опубликована.' : 'Вакансия сохранена.');
        redirect('profile.php');
    } catch (ValidationException $e) {
        $errors = $e->getErrors();
    }
}

$title = $isNew ? 'Новая вакансия' : 'Изменить вакансию';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1><?= $title ?></h1>
        <?= Session::csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <label>Должность <input type="text" name="title" maxlength="150" value="<?= e($job->title) ?>" required></label>
        <label>Компания <input type="text" name="company" maxlength="150" value="<?= e($job->company) ?>" required></label>
        <div class="form-grid">
            <label>Специальность
                <select name="profession_id" required><option value="">Выберите</option><?= optionsFromTable(Profession::all(), 'profession', $job->profession_id) ?></select>
            </label>
            <label>Город
                <select name="region_id" required><option value="">Выберите</option><?= optionsFromTable(Region::all(), 'locality', $job->region_id) ?></select>
            </label>
            <label>Оплата, сомони <input type="number" name="payment" min="1" max="999999999" value="<?= e($job->payment) ?>" required></label>
            <label>Опыт, лет <input type="number" name="experience" min="0" max="60" value="<?= e($job->experience) ?>" required></label>
            <label>Статус учреждения <select name="status"><?= options(Vacancy::STATUSES, $job->status) ?></select></label>
            <label>Образование <select name="education"><?= options(Vacancy::EDUCATIONS, $job->education) ?></select></label>
            <label>График работы <select name="schedule"><?= options(Vacancy::SCHEDULES, $job->schedule) ?></select></label>
            <label>Занятость <select name="occupation"><?= options(Vacancy::OCCUPATIONS, $job->occupation) ?></select></label>
        </div>
        <label>Описание, обязанности и требования
            <textarea name="info" rows="8" maxlength="5000" required><?= e($job->info) ?></textarea>
        </label>
        <button type="submit" class="btn btn-block"><?= $isNew ? 'Опубликовать' : 'Сохранить' ?></button>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
