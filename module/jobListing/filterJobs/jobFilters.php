<form action="job_listing.php" method="get" id="filters" class="job-category-listing filters mb-50">
    <h4>Фильтры</h4>
    <label>Должность или компания
        <input type="text" name="profession" value="<?= e(get('profession')) ?>">
    </label>
    <label>Специальность
        <select name="prof">
            <option value="">Все</option>
            <?= optionsFromTable(Profession::all(), 'profession', get('prof')) ?>
        </select>
    </label>
    <label>Город
        <select name="region">
            <option value="">Все</option>
            <?= optionsFromTable(Region::all(), 'locality', get('region')) ?>
        </select>
    </label>
    <label>Статус учреждения
        <select name="jobStatus"><option value="">Любой</option><?= options(Vacancy::STATUSES, get('jobStatus')) ?></select>
    </label>
    <label>Образование
        <select name="education"><option value="">Любое</option><?= options(Vacancy::EDUCATIONS, get('education')) ?></select>
    </label>
    <label>График работы
        <select name="schedule"><option value="">Любой</option><?= options(Vacancy::SCHEDULES, get('schedule')) ?></select>
    </label>
    <label>Занятость
        <select name="occupation"><option value="">Любая</option><?= options(Vacancy::OCCUPATIONS, get('occupation')) ?></select>
    </label>
    <label>Ваш опыт, лет
        <input type="number" name="experience" min="0" max="60" value="<?= e(get('experience')) ?>">
    </label>
    <div class="filters-pair">
        <label>Оплата от <input type="number" name="paymentFrom" min="0" value="<?= e(get('paymentFrom')) ?>"></label>
        <label>до <input type="number" name="paymentTo" min="0" value="<?= e(get('paymentTo')) ?>"></label>
    </div>
    <button type="submit" class="btn btn-block">Поиск</button>
    <a class="reset" href="job_listing.php">Сбросить фильтры</a>
</form>
