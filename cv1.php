<?php
// Резюме, начало: приветствие
require_once 'config/init.php';
$user = requireUser('applicant');
if (query('SELECT id FROM resumes WHERE user_id = ?', [$user['id']])->fetch()) {
    redirect('cv3.php');
}
unset($_SESSION['cv']);

$title = 'Создание резюме';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <div class="form-card narrow text-center">
        <h1>Здравствуйте!</h1>
        <p>Заполните несколько полей, и программа соберёт ваше резюме.</p>
        <a class="btn btn-block" href="cv2.php">Поехали!</a>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
