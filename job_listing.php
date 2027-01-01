<?php
require_once 'config/init.php';
require 'module/jobListing/filterJobs/sortJobs.php';

$title = 'Вакансии';
require 'module/layouts/header.php';
require 'module/layouts/banner.php';
?>
<div class="job-listing-area page-body">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4">
                <button type="button" class="btn btn-block d-lg-none mb-30" data-toggle="collapse" data-target="#filters-box">Фильтры</button>
                <div id="filters-box" class="collapse d-lg-block">
                    <?php require 'module/jobListing/filterJobs/jobFilters.php'; ?>
                </div>
            </div>
            <div class="col-xl-9 col-lg-8 featured-job-area">
                <?php require 'module/jobListing/filterJobs/jobContent.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php require 'module/layouts/footer.php'; ?>
