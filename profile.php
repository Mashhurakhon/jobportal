<?php
require_once 'config/init.php';
$user = Auth::requireUser();
if ($user->isAdmin()) {
    redirect('admin.php');
}
$isEmployer = $user->isEmployer();

if (isPost()) {
    $id = toNumber(post('id'));
    if ($isEmployer && post('action') === 'deleteVacancy') {
        Vacancy::findOwned($id, $user)?->delete();
        Session::flash('Вакансия удалена.');
    }
    if ($isEmployer && post('action') === 'setStatus' && in_array(post('status'), Application::STATUSES, true)) {
        $application = Application::findReceived($id, $user);
        $application?->fill(['status' => post('status')]);
        $application?->save();
        Session::flash('Статус отклика обновлён.');
    }
    if (!$isEmployer && post('action') === 'cancelApplication') {
        Application::findSent($id, $user)?->delete();
        Session::flash('Отклик отозван.');
    }
    redirect('profile.php');
}

if ($isEmployer) {
    $vacancies = Vacancy::ofEmployer($user);
    $applications = Application::ofEmployer($user);
} else {
    $resume = Resume::ofUser($user);
    $applications = Application::ofUser($user);
}

$title = 'Личный кабинет';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <div class="page-head">
        <div>
            <h1>Личный кабинет</h1>
            <p><?= e($user->fullname) ?>, <?= mb_strtolower($user->roleName()) ?>, <?= e($user->email) ?></p>
        </div>
        <?php if ($isEmployer) { ?>
            <a href="vacancy_form.php" class="btn">Добавить вакансию</a>
        <?php } ?>
    </div>

    <?php if ($isEmployer) { ?>
        <h3>Мои вакансии</h3>
        <?php if (!$vacancies) { ?><p class="empty">Вы ещё не добавили ни одной вакансии.</p><?php } else { ?>
        <div class="table-responsive"><table class="table">
            <tr><th>Вакансия</th><th>Город</th><th>Оплата</th><th>Откликов</th><th>Дата</th><th></th></tr>
            <?php foreach ($vacancies as $row) { ?>
                <tr>
                    <td><a href="job_details.php?id=<?= $row->id ?>"><?= e($row->title) ?></a></td>
                    <td><?= e($row->locality) ?></td>
                    <td><?= money($row->payment) ?></td>
                    <td><?= $row->num ?></td>
                    <td><?= dateText($row->created_at) ?></td>
                    <td class="actions">
                        <a href="vacancy_form.php?id=<?= $row->id ?>">Изменить</a>
                        <form method="post" onsubmit="return confirm('Удалить вакансию и все отклики на неё?')">
                            <?= Session::csrfField() ?>
                            <input type="hidden" name="action" value="deleteVacancy">
                            <input type="hidden" name="id" value="<?= $row->id ?>">
                            <button type="submit" class="link-button">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table></div>
        <?php } ?>

        <h3>Отклики</h3>
        <?php if (!$applications) { ?><p class="empty">Откликов пока нет.</p><?php } else { ?>
        <div class="table-responsive"><table class="table">
            <tr><th>Кандидат</th><th>Вакансия</th><th>Письмо</th><th>Дата</th><th>Статус</th></tr>
            <?php foreach ($applications as $row) { ?>
                <tr>
                    <td><a href="cv_view.php?application=<?= $row->id ?>"><?= e($row->lastname . ' ' . $row->firstname) ?></a><br><small><?= e($row->prof) ?></small></td>
                    <td><?= e($row->title) ?></td>
                    <td class="letter"><?= nl2br(e($row->message)) ?></td>
                    <td><?= dateText($row->created_at) ?></td>
                    <td>
                        <form method="post">
                            <?= Session::csrfField() ?>
                            <input type="hidden" name="action" value="setStatus">
                            <input type="hidden" name="id" value="<?= $row->id ?>">
                            <select name="status" aria-label="Статус отклика" onchange="this.form.submit()"><?= options(Application::STATUSES, $row->status) ?></select>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table></div>
        <?php } ?>
    <?php } else { ?>
        <h3>Моё резюме</h3>
        <?php if ($resume) { ?>
            <p><?= e($resume->lastname . ' ' . $resume->firstname . ', ' . $resume->prof) ?></p>
            <p class="actions"><a href="cv_view.php">Посмотреть</a> <a href="cv3.php">Изменить</a></p>
        <?php } else { ?>
            <p>Резюме ещё не заполнено. Без него нельзя откликаться на вакансии.</p>
            <a href="cv1.php" class="btn">Создать резюме</a>
        <?php } ?>

        <h3>Мои отклики</h3>
        <?php if (!$applications) { ?>
            <p class="empty">Вы ещё никуда не откликались. <a href="job_listing.php">Посмотреть вакансии</a></p>
        <?php } else { ?>
        <div class="table-responsive"><table class="table">
            <tr><th>Вакансия</th><th>Компания</th><th>Дата</th><th>Статус</th><th></th></tr>
            <?php foreach ($applications as $row) { ?>
                <tr>
                    <td><a href="job_details.php?id=<?= $row->vacancy_id ?>"><?= e($row->title) ?></a></td>
                    <td><?= e($row->company) ?></td>
                    <td><?= dateText($row->created_at) ?></td>
                    <td><b><?= e($row->status) ?></b></td>
                    <td>
                        <form method="post">
                            <?= Session::csrfField() ?>
                            <input type="hidden" name="action" value="cancelApplication">
                            <input type="hidden" name="id" value="<?= $row->id ?>">
                            <button type="submit" class="link-button">Отозвать</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table></div>
        <?php } ?>
    <?php } ?>
</div>
<?php require 'module/layouts/footer.php'; ?>
