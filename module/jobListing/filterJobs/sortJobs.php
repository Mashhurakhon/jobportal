<?php
// Собирает запрос по фильтрам из адресной строки.
// Результат: $jobs, $total, $page, $pages, $sort.

$where = [];
$params = [];

if (get('profession') !== '') {
    $like = '%' . addcslashes(mb_strtolower(get('profession')), '%_\\') . '%';
    $where[] = '(LOWER(v.title) LIKE ? OR LOWER(v.company) LIKE ? OR LOWER(p.profession) LIKE ?)';
    array_push($params, $like, $like, $like);
}

// Точное совпадение: параметр в адресе => [поле, допустимые значения]
$exact = [
    'jobStatus' => ['v.status', STATUSES],
    'education' => ['v.education', EDUCATIONS],
    'schedule' => ['v.schedule', SCHEDULES],
    'occupation' => ['v.occupation', OCCUPATIONS],
];
foreach ($exact as $name => [$field, $allowed]) {
    if (in_array(get($name), $allowed, true)) {
        $where[] = "$field = ?";
        $params[] = get($name);
    }
}

// Числовые фильтры
$numeric = [
    'prof' => 'v.profession_id = ?',
    'region' => 'v.region_id = ?',
    'experience' => 'v.experience <= ?',
    'paymentFrom' => 'v.payment >= ?',
    'paymentTo' => 'v.payment <= ?',
];
foreach ($numeric as $name => $condition) {
    $number = toNumber(get($name));
    if ($number !== null) {
        $where[] = $condition;
        $params[] = $number;
    }
}

$sorts = [
    'new' => 'v.created_at DESC, v.id DESC',
    'old' => 'v.created_at, v.id',
    'payment' => 'v.payment DESC, v.id DESC',
];
$sort = isset($sorts[get('sort')]) ? get('sort') : 'new';

$from = 'FROM vacancies v
    JOIN professions p ON p.id = v.profession_id
    JOIN regions r ON r.id = v.region_id'
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '');

$perPage = 8;
$total = (int)query("SELECT COUNT(*) $from", $params)->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, toNumber(get('page')) ?? 1), $pages);
$offset = ($page - 1) * $perPage;

$jobs = query("SELECT v.*, r.locality, p.icon $from ORDER BY {$sorts[$sort]} LIMIT $perPage OFFSET $offset", $params)->fetchAll();
