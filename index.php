<?php
require_once 'config/init.php';

$categories = query('SELECT p.id, p.profession, p.icon, COUNT(v.id) AS num
    FROM professions p LEFT JOIN vacancies v ON v.profession_id = p.id
    GROUP BY p.id, p.profession, p.icon ORDER BY num DESC, p.profession LIMIT 8')->fetchAll();

$jobs = query('SELECT v.*, r.locality, p.icon FROM vacancies v
    JOIN regions r ON r.id = v.region_id JOIN professions p ON p.id = v.profession_id
    ORDER BY v.created_at DESC, v.id DESC LIMIT 5')->fetchAll();

$title = 'Поиск работы';
require 'module/layouts/header.php';
?>
<!-- Поиск -->
<div class="slider-area">
    <div class="slider-active">
        <div class="single-slider slider-height d-flex align-items-center" data-background="assets/img/hero/h2_hero.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-9 col-md-10">
                        <!-- На широком экране заголовок нарисован на фоновой картинке, текст виден только на телефоне -->
                        <div class="hero__caption"><h1><span class="hero-title">Найди работу своей мечты</span></h1></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-8">
                        <form action="job_listing.php" method="get" class="search-box">
                            <div class="input-form">
                                <input type="text" name="profession" placeholder="Должность или компания" aria-label="Должность или компания">
                            </div>
                            <div class="select-form">
                                <div class="select-itms">
                                    <select name="region" aria-label="Город">
                                        <option value="">Все города</option>
                                        <?= optionsFromTable(regions(), 'locality', '') ?>
                                    </select>
                                </div>
                            </div>
                            <div class="search-form"><button type="submit">Найти</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Категории -->
<div class="our-services section-tight">
    <div class="container">
        <div class="section-tittle text-center">
            <span>Категории</span>
            <h2>Вакансии по специальностям</h2>
        </div>
        <div class="row">
            <?php foreach ($categories as $category) { ?>
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <div class="single-services text-center mb-30">
                        <div class="services-ion"><span class="<?= e($category['icon']) ?>"></span></div>
                        <div class="services-cap">
                            <h5><a href="job_listing.php?prof=<?= $category['id'] ?>"><?= e($category['profession']) ?></a></h5>
                            <span>(<?= $category['num'] ?>)</span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="text-center mt-30"><a href="job_listing.php" class="border-btn2">Все вакансии</a></div>
    </div>
</div>
<!-- Резюме -->
<div class="online-cv cv-bg section-overly pt-90 pb-120" data-background="assets/img/gallery/cv_bg.jpg">
    <div class="container">
        <div class="cv-caption text-center">
            <p class="pera1">Резюме онлайн</p>
            <p class="pera2">Ответьте на несколько вопросов, и резюме готово</p>
            <a href="cv1.php" class="border-btn2 border-btn4">Создать резюме</a>
        </div>
    </div>
</div>
<!-- Новые вакансии -->
<section class="featured-job-area section-tight">
    <div class="container">
        <div class="section-tittle text-center">
            <span>Недавно добавлены</span>
            <h2>Новые вакансии</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <?php foreach ($jobs as $job) { require 'module/layouts/jobCard.php'; } ?>
            </div>
        </div>
    </div>
</section>
<!-- Как это работает -->
<div class="apply-process-area apply-bg section-tight" data-background="assets/img/gallery/how-applybg.png">
    <div class="container">
        <div class="section-tittle white-text text-center">
            <span>Три шага</span>
            <h2>Как это работает</h2>
        </div>
        <div class="row">
            <?php
            $steps = [
                ['flaticon-search', '1. Найдите вакансию', 'Ищите по должности и городу, уточняйте зарплату, график и опыт с помощью фильтров.'],
                ['flaticon-curriculum-vitae', '2. Откликнитесь', 'Заполните резюме один раз и отправляйте его работодателям вместе с откликом.'],
                ['flaticon-tour', '3. Получите ответ', 'Решение работодателя появится в вашем личном кабинете.'],
            ];
            foreach ($steps as [$icon, $name, $text]) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="single-process text-center mb-30">
                        <div class="process-ion"><span class="<?= $icon ?>"></span></div>
                        <div class="process-cap"><h5><?= $name ?></h5><p><?= $text ?></p></div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- Работодателям -->
<div class="support-company-area section-tight fix">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="right-caption">
                    <div class="section-tittle section-tittle2">
                        <span>Работодателям</span>
                        <h2>Ищете сотрудников?</h2>
                    </div>
                    <div class="support-caption">
                        <p class="pera-top">Зарегистрируйтесь как работодатель и разместите вакансию бесплатно.</p>
                        <p>Отклики и резюме кандидатов собираются в личном кабинете. Там же можно пригласить человека или отказать.</p>
                        <a href="vacancy_form.php" class="btn post-btn">Разместить вакансию</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="support-location-img"><img src="assets/img/service/support-img.jpg" alt=""></div>
            </div>
        </div>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
