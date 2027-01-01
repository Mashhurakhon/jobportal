<?php
// Отклик соискателя на вакансию
class Application extends Model
{
    protected const TABLE = 'applications';
    protected const FIELDS = ['vacancy_id', 'user_id', 'message', 'status'];

    public const STATUSES = ['новый', 'приглашение', 'отказ'];

    public static function ofUser(User $user): array
    {
        return static::many('SELECT a.*, v.title, v.company FROM applications a JOIN vacancies v ON v.id = a.vacancy_id
            WHERE a.user_id = ? ORDER BY a.created_at DESC, a.id DESC', [$user->id]);
    }

    public static function ofEmployer(User $employer): array
    {
        return static::many('SELECT a.*, v.title, c.firstname, c.lastname, c.prof
            FROM applications a JOIN vacancies v ON v.id = a.vacancy_id JOIN resumes c ON c.user_id = a.user_id
            WHERE v.user_id = ? ORDER BY a.created_at DESC, a.id DESC', [$employer->id]);
    }

    public static function findByVacancy(Vacancy $vacancy, User $user): ?static
    {
        return static::one('SELECT * FROM applications WHERE vacancy_id = ? AND user_id = ?', [$vacancy->id, $user->id]);
    }

    // Отклик, который отправил этот соискатель
    public static function findSent(?int $id, User $user): ?static
    {
        return static::one('SELECT * FROM applications WHERE id = ? AND user_id = ?', [$id, $user->id]);
    }

    // Отклик на вакансию этого работодателя
    public static function findReceived(?int $id, User $employer): ?static
    {
        return static::one('SELECT a.* FROM applications a JOIN vacancies v ON v.id = a.vacancy_id
            WHERE a.id = ? AND v.user_id = ?', [$id, $employer->id]);
    }

    protected function validate(): void
    {
        $form = new Validator();
        $form->check(in_array($this->status, self::STATUSES, true), 'Неизвестный статус отклика.');
        $form->finish();
    }
}
