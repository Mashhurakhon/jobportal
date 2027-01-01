<?php
// Добавление вакансии, а с параметром id - изменение существующей
require_once 'config/init.php';
$user = requireUser('employer');

$fields = ['title', 'company', 'profession_id', 'region_id', 'payment', 'experience',
           'status', 'education', 'schedule', 'occupation', 'info'];
$job = array_fill_keys($fields, '');

$id = toNumber(get('id'));
if (get('id') !== '') {
    $job = query('SELECT * FROM vacancies WHERE id = ? AND user_id = ?', [$id, $user['id']])->fetch();
    if (!$job) {
        notFound('Такой вакансии нет');
    }
}

$errors = [];
if (isPost()) {
    foreach ($fields as $field) {
        $job[$field] = post($field);
    }
    foreach (['title' => 'Должность', 'company' => 'Компания'] as $field => $name) {
        if ($job[$field] === '' || mb_strlen($job[$field]) > 150) {
            $errors[] = "$name: заполните поле (до 150 символов).";
        }
    }
    if ($job['info'] === '' || mb_strlen($job['info']) > 5000) {
        $errors[] = 'Описание: заполните поле (до 5000 символов).';
    }
    if (!toNumber($job['payment'])) {
        $errors[] = 'Оплата: укажите сумму в сомони.';
    }
    if (toNumber($job['experience']) === null || $job['experience'] > 60) {
        $errors[] = 'Опыт: укажите число лет от 0 до 60.';
    }
    $profession = query('SELECT id FROM professions WHERE id = ?', [toNumber($job['profession_id'])])->fetch();
    $region = query('SELECT id FROM regions WHERE id = ?', [toNumber($job['region_id'])])->fetch();
    if (!$profession || !$region
        || !in_array($job['status'], STATUSES, true) || !in_array($job['education'], EDUCATIONS, true)
        || !in_array($job['schedule'], SCHEDULES, true) || !in_array($job['occupation'], OCCUPATIONS, true)) {
        $errors[] = 'Выберите значения во всех списках.';
    }

    if (!$errors) {
        $values = array_map(fn($field) => $job[$field], $fields);
        if ($id) {
            $set = implode(', ', array_map(fn($field) => "$field = ?", $fields));
            query("UPDATE vacancies SET $set WHERE id = ? AND user_id = ?", [...$values, $id, $user['id']]);
            flash('Вакансия сохранена.');
        } else {
            $marks = implode(', ', array_fill(0, count($fields) + 1, '?'));
            query('INSERT INTO vacancies (' . implode(', ', $fields) . ", user_id) VALUES ($marks)", [...$values, $user['id']]);
            flash('Вакансия опубликована.');
        }
        redirect('profile.php');
    }
}

$title = $id ? 'Изменить вакансию' : 'Новая вакансия';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <form method="post" class="form-card">
        <h1><?= $title ?></h1>
        <?= csrfField() ?>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <label>Должность <input type="text" name="title" maxlength="150" value="<?= e($job['title']) ?>" required></label>
        <label>Компания <input type="text" name="company" maxlength="150" value="<?= e($job['company']) ?>" required></label>
        <div class="form-grid">
            <label>Специальность
                <select name="profession_id" required><option value="">Выберите</option><?= optionsFromTable(professions(), 'profession', $job['profession_id']) ?></select>
            </label>
            <label>Город
                <select name="region_id" required><option value="">Выберите</option><?= optionsFromTable(regions(), 'locality', $job['region_id']) ?></select>
            </label>
            <label>Оплата, сомони <input type="number" name="payment" min="1" max="999999999" value="<?= e($job['payment']) ?>" required></label>
            <label>Опыт, лет <input type="number" name="experience" min="0" max="60" value="<?= e($job['experience']) ?>" required></label>
            <label>Статус учреждения <select name="status"><?= options(STATUSES, $job['status']) ?></select></label>
            <label>Образование <select name="education"><?= options(EDUCATIONS, $job['education']) ?></select></label>
            <label>График работы <select name="schedule"><?= options(SCHEDULES, $job['schedule']) ?></select></label>
            <label>Занятость <select name="occupation"><?= options(OCCUPATIONS, $job['occupation']) ?></select></label>
        </div>
        <label>Описание, обязанности и требования
            <textarea name="info" rows="8" maxlength="5000" required><?= e($job['info']) ?></textarea>
        </label>
        <button type="submit" class="btn btn-block"><?= $id ? 'Сохранить' : 'Опубликовать' ?></button>
    </form>
</div>
<?php require 'module/layouts/footer.php'; ?>
