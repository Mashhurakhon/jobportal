<?php
// Общий файл: подключается в начале каждой страницы.

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || !empty($_SERVER['HTTPS']),
]);
session_start();

require_once __DIR__ . '/db.php';

// Допустимые значения для списков в формах и фильтрах
const STATUSES = ['государственное', 'частное', 'межгосударственное'];
const EDUCATIONS = ['неполное среднее', 'среднее', 'техническое', 'высшее'];
const SCHEDULES = ['5/2', '6/1', '2/2', 'сменный', 'гибкий', 'на дому', 'другое'];
const OCCUPATIONS = ['полная', 'частичная', 'стажировка'];
const GENDERS = ['мужской', 'женский'];
const APPLICATION_STATUSES = ['новый', 'приглашение', 'отказ'];
const ROLES = ['applicant' => 'Соискатель', 'employer' => 'Работодатель'];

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
    return is_string($value) && preg_match('/^\d{1,9}$/', $value) ? (int)$value : null;
}

// Запрос с параметрами (защита от SQL-инъекций)
function query($sql, $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Сообщение, которое покажется на следующей странице
function flash($text, $type = 'success')
{
    $_SESSION['flash'] = ['text' => $text, 'type' => $type];
}

// Защита форм от подделки запросов (CSRF)
function csrfField()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function isPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf'))) {
        http_response_code(400);
        exit('Форма устарела. Вернитесь назад, обновите страницу и отправьте её ещё раз.');
    }
    return true;
}

// Текущий пользователь или null
function currentUser()
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $user = query('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch() ?: null;
        }
    }
    return $user;
}

// Пускает на страницу только вошедших (и только с нужной ролью)
function requireUser($role = null)
{
    $user = currentUser();
    if (!$user) {
        flash('Сначала войдите в аккаунт.', 'warning');
        redirect('signin.php');
    }
    if ($role && $user['role'] !== $role) {
        flash('Эта страница недоступна для вашего типа аккаунта.', 'warning');
        redirect('profile.php');
    }
    return $user;
}

function login($userId)
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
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
        $html .= '<option value="' . $row['id'] . '"' . ((string)$row['id'] === (string)$selected ? ' selected' : '') . '>'
               . e($row[$field]) . '</option>';
    }
    return $html;
}

function professions()
{
    return query('SELECT * FROM professions ORDER BY profession')->fetchAll();
}

function regions()
{
    return query('SELECT * FROM regions ORDER BY locality')->fetchAll();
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
