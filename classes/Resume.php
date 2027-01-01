<?php
// Резюме соискателя
class Resume extends Model
{
    protected const TABLE = 'resumes';
    protected const FIELDS = ['user_id', 'lastname', 'firstname', 'middlename', 'age', 'gender', 'city',
        'address', 'phone', 'prof', 'education', 'experience', 'info'];

    public const GENDERS = ['мужской', 'женский'];

    // Поля анкеты: поле => [подпись, тип, максимальная длина / максимум / список значений]
    public const FORM = [
        'lastname' => ['Фамилия', 'text', 50],
        'firstname' => ['Имя', 'text', 50],
        'middlename' => ['Отчество (если есть)', 'optional', 50],
        'age' => ['Возраст', 'number', 100],
        'gender' => ['Пол', 'select', self::GENDERS],
        'city' => ['Город', 'text', 100],
        'address' => ['Точный адрес (проспект, улица, номер)', 'text', 200],
        'phone' => ['Номер телефона', 'text', 30],
        'prof' => ['Профессия', 'text', 100],
        'education' => ['Образование', 'select', Vacancy::EDUCATIONS],
        'experience' => ['Стаж работы, лет', 'number', 60],
        'info' => ['Дополнительная информация: навыки, опыт, достижения', 'textarea', 3000],
    ];

    // Шаги анкеты
    public const STEPS = [
        ['Как вас зовут?', ['lastname', 'firstname', 'middlename']],
        ['Немного о вас', ['age', 'gender']],
        ['Где вы живёте?', ['city', 'address']],
        ['Как с вами связаться?', ['phone']],
        ['Работа и образование', ['prof', 'education', 'experience']],
        ['Расскажите о себе', ['info']],
    ];

    public static function ofUser(User $user): ?static
    {
        return static::one('SELECT c.*, u.email FROM resumes c JOIN users u ON u.id = c.user_id WHERE c.user_id = ?', [$user->id]);
    }

    // Резюме кандидата, который откликнулся на вакансию этого работодателя
    public static function ofApplication(?int $applicationId, User $employer): ?static
    {
        return static::one('SELECT c.*, u.email FROM applications a
            JOIN vacancies v ON v.id = a.vacancy_id
            JOIN resumes c ON c.user_id = a.user_id
            JOIN users u ON u.id = a.user_id
            WHERE a.id = ? AND v.user_id = ?', [$applicationId, $employer->id]);
    }

    public function fullName(): string
    {
        return trim($this->lastname . ' ' . $this->firstname . ' ' . $this->middlename);
    }

    // Проверяет только указанные поля: один шаг анкеты или всю форму
    public function checkFields(array $names): void
    {
        $form = new Validator();
        foreach ($names as $name) {
            [$label, $type, $limit] = self::FORM[$name];
            $value = (string)$this->$name;
            $ok = match ($type) {
                'optional' => mb_strlen($value) <= $limit,
                'number' => toNumber($value) !== null && $value <= $limit && ($name !== 'age' || $value >= 14),
                'select' => in_array($value, $limit, true),
                default => $value !== '' && mb_strlen($value) <= $limit,
            };
            $form->check($ok, "Проверьте поле «{$label}».");
        }
        $form->finish();
    }

    // Переопределяет метод Model: перед сохранением проверяется вся анкета
    protected function validate(): void
    {
        $this->checkFields(array_keys(self::FORM));
    }
}
