<?php
// Просмотр резюме: соискатель видит своё, работодатель - только тех, кто откликнулся на его вакансии
require_once 'config/init.php';
$user = Auth::requireUser();
$resume = $user->isEmployer()
    ? Resume::ofApplication(toNumber(get('application')), $user)
    : Resume::ofUser($user);
if (!$resume) {
    notFound('Резюме не найдено');
}

$title = 'Резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <div class="form-card resume">
        <h1><?= e($resume->fullName()) ?></h1>
        <p class="resume-prof"><?= e($resume->prof) ?></p>
        <dl>
            <dt>Возраст</dt><dd><?= e($resume->age) ?></dd>
            <dt>Пол</dt><dd><?= e($resume->gender) ?></dd>
            <dt>Город</dt><dd><?= e($resume->city) ?></dd>
            <dt>Адрес</dt><dd><?= e($resume->address) ?></dd>
            <dt>Телефон</dt><dd><?= e($resume->phone) ?></dd>
            <dt>Email</dt><dd><?= e($resume->email) ?></dd>
            <dt>Образование</dt><dd><?= e($resume->education) ?></dd>
            <dt>Стаж, лет</dt><dd><?= e($resume->experience) ?></dd>
        </dl>
        <h4>О себе</h4>
        <p><?= nl2br(e($resume->info)) ?></p>
        <button type="button" class="btn no-print" onclick="window.print()">Распечатать</button>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
