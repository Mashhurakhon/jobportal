<?php
require_once 'config/init.php';
requireUser('admin');

if (isPost()) {
    $id = toNumber(post('id'));
    if (post('action') === 'deleteVacancy') {
        query('DELETE FROM vacancies WHERE id = ?', [$id]);
        flash('Вакансия удалена.');
    }
    if (post('action') === 'deleteMessage') {
        query('DELETE FROM messages WHERE id = ?', [$id]);
        flash('Сообщение удалено.');
    }
    redirect('admin.php');
}

$messages = query('SELECT * FROM messages ORDER BY created_at DESC, id DESC LIMIT 200')->fetchAll();
$vacancies = query('SELECT v.id, v.title, v.company, v.created_at, u.fullname FROM vacancies v
    JOIN users u ON u.id = v.user_id ORDER BY v.created_at DESC, v.id DESC LIMIT 200')->fetchAll();
$users = query('SELECT fullname, email, role, created_at FROM users ORDER BY created_at DESC, id DESC LIMIT 200')->fetchAll();

function deleteButton($action, $id)
{
    return '<form method="post" onsubmit="return confirm(\'Удалить?\')">' . csrfField()
        . '<input type="hidden" name="action" value="' . $action . '"><input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="link-button">Удалить</button></form>';
}

$title = 'Администрирование';
require 'module/layouts/header.php';
?>
<div class="container page-body">
    <h1>Администрирование</h1>

    <h3>Сообщения</h3>
    <?php if (!$messages) { ?><p class="empty">Сообщений нет.</p><?php } else { ?>
    <div class="table-responsive"><table class="table">
        <tr><th>От кого</th><th>Сообщение</th><th>Дата</th><th></th></tr>
        <?php foreach ($messages as $row) { ?>
            <tr>
                <td><?= e($row['name']) ?><br><small><?= e($row['email']) ?></small></td>
                <td class="letter"><?= nl2br(e($row['message'])) ?></td>
                <td><?= dateText($row['created_at']) ?></td>
                <td><?= deleteButton('deleteMessage', $row['id']) ?></td>
            </tr>
        <?php } ?>
    </table></div>
    <?php } ?>

    <h3>Вакансии</h3>
    <div class="table-responsive"><table class="table">
        <tr><th>Вакансия</th><th>Компания</th><th>Автор</th><th>Дата</th><th></th></tr>
        <?php foreach ($vacancies as $row) { ?>
            <tr>
                <td><a href="job_details.php?id=<?= $row['id'] ?>"><?= e($row['title']) ?></a></td>
                <td><?= e($row['company']) ?></td>
                <td><?= e($row['fullname']) ?></td>
                <td><?= dateText($row['created_at']) ?></td>
                <td><?= deleteButton('deleteVacancy', $row['id']) ?></td>
            </tr>
        <?php } ?>
    </table></div>

    <h3>Пользователи</h3>
    <div class="table-responsive"><table class="table">
        <tr><th>Имя</th><th>Email</th><th>Роль</th><th>Регистрация</th></tr>
        <?php foreach ($users as $row) { ?>
            <tr>
                <td><?= e($row['fullname']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= ROLES[$row['role']] ?? 'Администратор' ?></td>
                <td><?= dateText($row['created_at']) ?></td>
            </tr>
        <?php } ?>
    </table></div>
</div>
<?php require 'module/layouts/footer.php'; ?>
