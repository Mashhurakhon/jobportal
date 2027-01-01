<?php // Карточка вакансии в списке. Ожидает $job. ?>
<div class="single-job-items mb-30">
    <div class="job-items">
        <div class="company-img">
            <a aria-hidden="true" tabindex="-1" href="job_details.php?id=<?= $job['id'] ?>"><span class="job-icon <?= e($job['icon']) ?>"></span></a>
        </div>
        <div class="job-tittle job-tittle2">
            <a href="job_details.php?id=<?= $job['id'] ?>"><h4><?= e($job['title']) ?></h4></a>
            <ul>
                <li><?= e($job['company']) ?></li>
                <li><i class="fas fa-map-marker-alt"></i><?= e($job['locality']) ?></li>
                <li><?= money($job['payment']) ?></li>
            </ul>
        </div>
    </div>
    <div class="items-link items-link2 f-right">
        <a href="job_details.php?id=<?= $job['id'] ?>">Посмотреть</a>
        <span><?= dateText($job['created_at']) ?></span>
    </div>
</div>
