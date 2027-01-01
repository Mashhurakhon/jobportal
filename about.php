<?php
require_once 'config/init.php';
$counts = query("SELECT (SELECT COUNT(*) FROM vacancies) AS vacancies,
    (SELECT COUNT(DISTINCT company) FROM vacancies) AS companies,
    (SELECT COUNT(DISTINCT region_id) FROM vacancies) AS cities")->fetch();

$title = 'О нас';
require 'module/layouts/header.php';
require 'module/layouts/banner.php';
?>
<div class="container page-body">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-30">
            <h2>Career Finder</h2>
            <p>Платформа, на которой соискатели и работодатели Таджикистана находят друг друга. Соискатель составляет резюме онлайн, ищет вакансии по городу, специальности и зарплате и отправляет отклик. Работодатель размещает вакансии и отвечает кандидатам в личном кабинете.</p>
            <p>Сайт сделан как учебный проект по дисциплине PHP. Вакансии и компании, добавленные при запуске, демонстрационные.</p>
            <div class="counts">
                <div><b><?= $counts['vacancies'] ?></b> вакансий</div>
                <div><b><?= $counts['companies'] ?></b> компаний</div>
                <div><b><?= $counts['cities'] ?></b> городов</div>
            </div>
        </div>
        <div class="col-lg-6"><img class="img-fluid" src="assets/img/service/support-img.jpg" alt=""></div>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
