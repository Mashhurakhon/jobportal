<?php
// Поля резюме и их проверка. Используются в пошаговой анкете (cv2.php) и в итоговой форме (cv3.php).

// поле => [подпись, тип, максимальная длина / максимум / список значений]
const RESUME_FIELDS = [
    'lastname' => ['Фамилия', 'text', 50],
    'firstname' => ['Имя', 'text', 50],
    'middlename' => ['Отчество (если есть)', 'optional', 50],
    'age' => ['Возраст', 'number', 100],
    'gender' => ['Пол', 'select', GENDERS],
    'city' => ['Город', 'text', 100],
    'address' => ['Точный адрес (проспект, улица, номер)', 'text', 200],
    'phone' => ['Номер телефона', 'text', 30],
    'prof' => ['Профессия', 'text', 100],
    'education' => ['Образование', 'select', EDUCATIONS],
    'experience' => ['Стаж работы, лет', 'number', 60],
    'info' => ['Дополнительная информация: навыки, опыт, достижения', 'textarea', 3000],
];

// Шаги анкеты
const RESUME_STEPS = [
    ['Как вас зовут?', ['lastname', 'firstname', 'middlename']],
    ['Немного о вас', ['age', 'gender']],
    ['Где вы живёте?', ['city', 'address']],
    ['Как с вами связаться?', ['phone']],
    ['Работа и образование', ['prof', 'education', 'experience']],
    ['Расскажите о себе', ['info']],
];

// Возвращает текст ошибки или пустую строку
function resumeError($name, $value)
{
    [$label, $type, $limit] = RESUME_FIELDS[$name];
    $ok = match ($type) {
        'optional' => mb_strlen($value) <= $limit,
        'number' => toNumber($value) !== null && $value <= $limit && ($name !== 'age' || $value >= 14),
        'select' => in_array($value, $limit, true),
        default => $value !== '' && mb_strlen($value) <= $limit,
    };
    return $ok ? '' : "Проверьте поле «{$label}».";
}

function resumeInput($name, $value)
{
    [$label, $type, $limit] = RESUME_FIELDS[$name];
    $selected = $value;
    $value = e($value);
    $input = match ($type) {
        'select' => "<select name=\"$name\">" . options($limit, $selected) . '</select>',
        'textarea' => "<textarea name=\"$name\" rows=\"6\" maxlength=\"$limit\" required>$value</textarea>",
        'number' => "<input type=\"number\" name=\"$name\" min=\"" . ($name === 'age' ? 14 : 0) . "\" max=\"$limit\" value=\"$value\" required>",
        'optional' => "<input type=\"text\" name=\"$name\" maxlength=\"$limit\" value=\"$value\">",
        default => "<input type=\"text\" name=\"$name\" maxlength=\"$limit\" value=\"$value\" required>",
    };
    return "<label>$label $input</label>";
}
