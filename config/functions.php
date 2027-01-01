<?php
// Вспомогательные функции для страниц: чтение форм, вывод HTML, форматирование.

// Экранирование при выводе в HTML (защита от XSS)
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Строка из формы без пробелов по краям
function post($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function get($name)
{
    $value = $_GET[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Целое неотрицательное число или null. Ограничено размером INT в базе.
function toNumber($value)
{
    return is_scalar($value) && preg_match('/^\d{1,9}$/', (string)$value) ? (int)$value : null;
}

// Форма отправлена и прошла проверку CSRF
function isPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    Session::checkCsrf();
    return true;
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function notFound($text)
{
    http_response_code(404);
    $title = 'Не найдено';
    require __DIR__ . '/../module/layouts/header.php';
    echo '<div class="container page-body text-center"><h2>' . e($text) . '</h2>'
       . '<a class="btn mt-30" href="job_listing.php">Все вакансии</a></div>';
    require __DIR__ . '/../module/layouts/footer.php';
    exit;
}

// Пункты <option> для списка простых значений
function options($values, $selected)
{
    $html = '';
    foreach ($values as $value) {
        $html .= '<option value="' . e($value) . '"' . ((string)$value === (string)$selected ? ' selected' : '') . '>'
               . e($value) . '</option>';
    }
    return $html;
}

// Пункты <option> для справочника из базы
function optionsFromTable($rows, $field, $selected)
{
    $html = '';
    foreach ($rows as $row) {
        $html .= '<option value="' . $row->id . '"' . ((string)$row->id === (string)$selected ? ' selected' : '') . '>'
               . e($row->$field) . '</option>';
    }
    return $html;
}

function money($value)
{
    return number_format($value, 0, '', ' ') . ' сомони';
}

function experienceText($years)
{
    return $years > 0 ? 'от ' . $years . ' ' . ($years == 1 ? 'года' : 'лет') : 'без опыта';
}

function dateText($value)
{
    return date('d.m.Y', strtotime($value));
}
