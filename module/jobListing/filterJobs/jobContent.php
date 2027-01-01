<div class="count-job mb-35">
    <span>Найдено вакансий: <?= $total ?></span>
    <label class="sort">Сортировка
        <select name="sort" form="filters" onchange="this.form.submit()">
            <?php foreach (['new' => 'новые', 'old' => 'старые', 'payment' => 'высокооплачиваемые'] as $key => $name) { ?>
                <option value="<?= $key ?>" <?= $sort === $key ? 'selected' : '' ?>><?= $name ?></option>
            <?php } ?>
        </select>
    </label>
</div>
<?php
foreach ($jobs as $job) {
    require 'module/layouts/jobCard.php';
}
if (!$jobs) { ?>
    <p class="empty">По вашему запросу ничего не найдено. Попробуйте изменить или <a href="job_listing.php">сбросить фильтры</a>.</p>
<?php }

if ($pages > 1) { ?>
    <ul class="pagination justify-content-center mt-50">
        <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?<?= e(http_build_query(['page' => $i] + $_GET)) ?>"><?= $i ?></a>
            </li>
        <?php } ?>
    </ul>
<?php } ?>
