<?php
// Справочник специальностей
class Profession extends Model
{
    protected const TABLE = 'professions';
    protected const FIELDS = ['profession', 'icon'];

    public static function all(): array
    {
        return static::many('SELECT * FROM professions ORDER BY profession');
    }

    // Специальности, в которых больше всего вакансий
    public static function popular(int $limit): array
    {
        return static::many("SELECT p.id, p.profession, p.icon, COUNT(v.id) AS num
            FROM professions p LEFT JOIN vacancies v ON v.profession_id = p.id
            GROUP BY p.id, p.profession, p.icon ORDER BY num DESC, p.profession LIMIT $limit");
    }
}
