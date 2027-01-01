<?php
// Просмотр резюме: соискатель видит своё, работодатель - только тех, кто откликнулся на его вакансии
require_once 'config/init.php';
$user = requireUser();

if ($user['role'] === 'employer') {
    $resume = query('SELECT c.*, u.email FROM applications a
        JOIN vacancies v ON v.id = a.vacancy_id
        JOIN resumes c ON c.user_id = a.user_id
        JOIN users u ON u.id = a.user_id
        WHERE a.id = ? AND v.user_id = ?', [toNumber(get('application')), $user['id']])->fetch();
} else {
    $resume = query('SELECT c.*, u.email FROM resumes c JOIN users u ON u.id = c.user_id WHERE c.user_id = ?', [$user['id']])->fetch();
}
if (!$resume) {
    notFound('Резюме не найдено');
}

$title = 'Резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <div class="form-card resume">
        <h1><?= e(trim($resume['lastname'] . ' ' . $resume['firstname'] . ' ' . $resume['middlename'])) ?></h1>
        <p class="resume-prof"><?= e($resume['prof']) ?></p>
        <dl>
            <dt>Возраст</dt><dd><?= e($resume['age']) ?></dd>
            <dt>Пол</dt><dd><?= e($resume['gender']) ?></dd>
            <dt>Город</dt><dd><?= e($resume['city']) ?></dd>
            <dt>Адрес</dt><dd><?= e($resume['address']) ?></dd>
            <dt>Телефон</dt><dd><?= e($resume['phone']) ?></dd>
            <dt>Email</dt><dd><?= e($resume['email']) ?></dd>
            <dt>Образование</dt><dd><?= e($resume['education']) ?></dd>
            <dt>Стаж, лет</dt><dd><?= e($resume['experience']) ?></dd>
        </dl>
        <h4>О себе</h4>
        <p><?= nl2br(e($resume['info'])) ?></p>
        <button type="button" class="btn no-print" onclick="window.print()">Распечатать</button>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
