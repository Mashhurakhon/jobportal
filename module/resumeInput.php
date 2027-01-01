<?php
// Поле анкеты в HTML. Используется в пошаговой анкете (cv2.php) и в итоговой форме (cv3.php).
function resumeInput($name, $value)
{
    [$label, $type, $limit] = Resume::FORM[$name];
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
