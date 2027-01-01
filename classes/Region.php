<?php
// Справочник городов
class Region extends Model
{
    protected const TABLE = 'regions';
    protected const FIELDS = ['locality'];

    public static function all(): array
    {
        return static::many('SELECT * FROM regions ORDER BY locality');
    }
}
