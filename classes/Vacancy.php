<?php
// Вакансия
class Vacancy extends Model
{
    protected const TABLE = 'vacancies';
    protected const FIELDS = ['user_id', ...self::FORM_FIELDS];

    // Поля, которые заполняет работодатель
    public const FORM_FIELDS = ['title', 'company', 'profession_id', 'region_id', 'payment', 'experience',
        'status', 'education', 'schedule', 'occupation', 'info'];

    // Допустимые значения для списков в формах и фильтрах
    public const STATUSES = ['государственное', 'частное', 'межгосударственное'];
    public const EDUCATIONS = ['неполное среднее', 'среднее', 'техническое', 'высшее'];
    public const SCHEDULES = ['5/2', '6/1', '2/2', 'сменный', 'гибкий', 'на дому', 'другое'];
    public const OCCUPATIONS = ['полная', 'частичная', 'стажировка'];

    // Вакансия вместе с названиями города и специальности
    private const SELECT = 'SELECT v.*, r.locality, p.profession, p.icon FROM vacancies v
        JOIN regions r ON r.id = v.region_id
        JOIN professions p ON p.id = v.profession_id';

    // Переопределяет метод Model: добавляет город и специальность
    public static function find(?int $id): ?static
    {
        return static::one(self::SELECT . ' WHERE v.id = ?', [$id]);
    }

    // Вакансия, только если она принадлежит этому работодателю
    public static function findOwned(?int $id, User $owner): ?static
    {
        return static::one('SELECT * FROM vacancies WHERE id = ? AND user_id = ?', [$id, $owner->id]);
    }

    public static function newest(int $limit): array
    {
        return static::many(self::SELECT . " ORDER BY v.created_at DESC, v.id DESC LIMIT $limit");
    }

    // Переопределяет метод Model: добавляет имя автора
    public static function latest(int $limit): array
    {
        return static::many("SELECT v.*, u.fullname FROM vacancies v JOIN users u ON u.id = v.user_id
            ORDER BY v.created_at DESC, v.id DESC LIMIT $limit");
    }

    // Вакансии работодателя с числом откликов
    public static function ofEmployer(User $employer): array
    {
        return static::many('SELECT v.*, r.locality,
                (SELECT COUNT(*) FROM applications a WHERE a.vacancy_id = v.id) AS num
            FROM vacancies v JOIN regions r ON r.id = v.region_id
            WHERE v.user_id = ? ORDER BY v.created_at DESC, v.id DESC', [$employer->id]);
    }

    // Подходящие вакансии для VacancySearch
    public static function select(string $where, array $params, string $order, int $limit, int $offset): array
    {
        return static::many(self::SELECT . " $where ORDER BY $order LIMIT $limit OFFSET $offset", $params);
    }

    public static function count(string $where, array $params): int
    {
        return (int)self::db()->query('SELECT COUNT(*) FROM vacancies v
            JOIN professions p ON p.id = v.profession_id ' . $where, $params)->fetchColumn();
    }

    // Числа для страницы "О нас"
    public static function statistics(): array
    {
        return self::db()->query('SELECT COUNT(*) AS vacancies, COUNT(DISTINCT company) AS companies,
            COUNT(DISTINCT region_id) AS cities FROM vacancies')->fetch();
    }

    // Переопределяет метод Model: правила проверки вакансии
    protected function validate(): void
    {
        $form = new Validator();
        $form->length($this->title, 150, 'Должность: заполните поле (до 150 символов).');
        $form->length($this->company, 150, 'Компания: заполните поле (до 150 символов).');
        $form->length($this->info, 5000, 'Описание: заполните поле (до 5000 символов).');
        $form->check((bool)toNumber($this->payment), 'Оплата: укажите сумму в сомони.');
        $form->check(toNumber($this->experience) !== null && $this->experience <= 60,
            'Опыт: укажите число лет от 0 до 60.');
        $form->check(Profession::find(toNumber($this->profession_id)) && Region::find(toNumber($this->region_id))
            && in_array($this->status, self::STATUSES, true) && in_array($this->education, self::EDUCATIONS, true)
            && in_array($this->schedule, self::SCHEDULES, true) && in_array($this->occupation, self::OCCUPATIONS, true),
            'Выберите значения во всех списках.');
        $form->finish();
    }
}
