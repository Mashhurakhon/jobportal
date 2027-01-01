<?php
require_once 'config/init.php';

$id = toNumber(get('id'));
$job = $id ? query('SELECT v.*, r.locality, p.profession, p.icon FROM vacancies v
    JOIN regions r ON r.id = v.region_id JOIN professions p ON p.id = v.profession_id
    WHERE v.id = ?', [$id])->fetch() : null;
if (!$job) {
    notFound('Такой вакансии нет');
}

$user = currentUser();
$isApplicant = $user && $user['role'] === 'applicant';
$resume = $application = null;
if ($isApplicant) {
    $resume = query('SELECT id FROM resumes WHERE user_id = ?', [$user['id']])->fetch();
    $application = query('SELECT * FROM applications WHERE vacancy_id = ? AND user_id = ?', [$id, $user['id']])->fetch();
}

// Отклик на вакансию
if (isPost()) {
    requireUser('applicant');
    if ($resume && !$application) {
        query('INSERT INTO applications (vacancy_id, user_id, message) VALUES (?, ?, ?)',
            [$id, $user['id'], mb_substr(post('message'), 0, 2000)]);
        flash('Отклик отправлен. Ответ работодателя появится в личном кабинете.');
    }
    redirect('job_details.php?id=' . $id);
}

$title = $job['title'];
require 'module/layouts/header.php';
require 'module/layouts/banner.php';
?>
<div class="job-post-company page-body">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-7 col-lg-8">
                <div class="single-job-items mb-50">
                    <div class="job-items">
                        <div class="company-img company-img-details">
                            <span class="job-icon <?= e($job['icon']) ?>"></span>
                        </div>
                        <div class="job-tittle">
                            <h4><?= e($job['title']) ?></h4>
                            <ul>
                                <li><?= e($job['company']) ?></li>
                                <li><i class="fas fa-map-marker-alt"></i><?= e($job['locality']) ?></li>
                                <li><?= money($job['payment']) ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="post-details1 mb-50">
                    <div class="small-section-tittle"><h4>Описание вакансии</h4></div>
                    <p><?= nl2br(e($job['info'])) ?></p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="post-details3 mb-50">
                    <div class="small-section-tittle"><h4>Условия</h4></div>
                    <ul>
                        <li>Специальность: <span><?= e($job['profession']) ?></span></li>
                        <li>Опыт: <span><?= experienceText($job['experience']) ?></span></li>
                        <li>Образование: <span><?= e($job['education']) ?></span></li>
                        <li>График: <span><?= e($job['schedule']) ?></span></li>
                        <li>Занятость: <span><?= e($job['occupation']) ?></span></li>
                        <li>Учреждение: <span><?= e($job['status']) ?></span></li>
                        <li>Опубликовано: <span><?= dateText($job['created_at']) ?></span></li>
                    </ul>
                    <?php if (!$user) { ?>
                        <a href="signin.php" class="btn btn-block">Войти и откликнуться</a>
                    <?php } elseif ($application) { ?>
                        <p class="mb-0">Вы уже откликнулись. Статус: <b><?= e($application['status']) ?></b></p>
                    <?php } elseif ($isApplicant && !$resume) { ?>
                        <p>Чтобы откликнуться, сначала заполните резюме.</p>
                        <a href="cv1.php" class="btn btn-block">Создать резюме</a>
                    <?php } elseif ($isApplicant) { ?>
                        <form method="post" class="plain-form">
                            <?= csrfField() ?>
                            <label>Сопроводительное письмо
                                <textarea name="message" rows="4" maxlength="2000" placeholder="Необязательно"></textarea>
                            </label>
                            <button type="submit" class="btn btn-block">Откликнуться</button>
                        </form>
                    <?php } elseif ($user['id'] == $job['user_id']) { ?>
                        <a href="vacancy_form.php?id=<?= $id ?>" class="btn btn-block">Изменить вакансию</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
