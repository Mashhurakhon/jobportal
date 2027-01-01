<?php
// Перед подключением страница задаёт $title; $hero = true убирает отступ под прозрачное меню.
$user = currentUser();
$isHome = basename($_SERVER['SCRIPT_NAME']) === 'index.php';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Career Finder</title>
    <meta name="description" content="Career Finder: поиск вакансий и сотрудников в Таджикистане">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<header>
    <div class="header-area <?= $isHome ? 'header-transparrent' : '' ?>">
        <div class="headder-top header-sticky">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-2 col-md-2">
                        <div class="logo">
                            <a href="index.php"><img src="assets/img/logo/logo02.png" alt="Career Finder"></a>
                        </div>
                    </div>
                    <div class="col-lg-10 col-md-10">
                        <div class="menu-wrapper">
                            <div class="main-menu">
                                <nav class="d-none d-lg-block">
                                    <ul id="navigation">
                                        <li><a href="index.php">Главная</a></li>
                                        <li><a href="job_listing.php">Вакансии</a></li>
                                        <li><a href="about.php">О нас</a></li>
                                        <li><a href="contact.php">Контакты</a></li>
                                        <?php if ($user) { ?>
                                            <?php if ($user['role'] === 'admin') { ?>
                                                <li><a href="admin.php">Админ</a></li>
                                            <?php } ?>
                                            <li><a href="profile.php"><i class="far fa-user"></i> <?= e($user['fullname']) ?></a></li>
                                            <li><a href="logout.php">Выйти</a></li>
                                        <?php } else { ?>
                                            <li class="d-lg-none"><a href="signup.php">Регистрация</a></li>
                                            <li class="d-lg-none"><a href="signin.php">Войти</a></li>
                                        <?php } ?>
                                    </ul>
                                </nav>
                            </div>
                            <?php if (!$user) { ?>
                                <div class="header-btn d-none f-right d-lg-block">
                                    <a href="signup.php" class="btn head-btn1">Регистрация</a>
                                    <a href="signin.php" class="btn head-btn2">Войти</a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<main>
<?php if (!empty($_SESSION['flash'])) { ?>
    <div class="container flash">
        <div class="alert alert-<?= e($_SESSION['flash']['type']) ?>"><?= e($_SESSION['flash']['text']) ?></div>
    </div>
<?php unset($_SESSION['flash']); } ?>
