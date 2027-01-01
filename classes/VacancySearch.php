<?php
// Поиск вакансий: собирает запрос по фильтрам из адресной строки
class VacancySearch
{
    private const PER_PAGE = 8;

    private const SORTS = [
        'new' => 'v.created_at DESC, v.id DESC',
        'old' => 'v.created_at, v.id',
        'payment' => 'v.payment DESC, v.id DESC',
    ];

    private array $where = [];
    private array $params = [];

    public readonly array $jobs;
    public readonly int $total;
    public readonly int $page;
    public readonly int $pages;
    public readonly string $sort;

    public function __construct()
    {
        $this->addText(get('profession'));
        $this->addLists();
        $this->addNumbers();
        $this->run();
    }

    // Поиск слова в должности, компании и специальности
    private function addText(string $text): void
    {
        if ($text !== '') {
            $like = '%' . addcslashes(mb_strtolower($text), '%_\\') . '%';
            $this->where[] = '(LOWER(v.title) LIKE ? OR LOWER(v.company) LIKE ? OR LOWER(p.profession) LIKE ?)';
            array_push($this->params, $like, $like, $like);
        }
    }

    // Точное совпадение: параметр в адресе => [поле, допустимые значения]
    private function addLists(): void
    {
        $lists = [
            'jobStatus' => ['v.status', Vacancy::STATUSES],
            'education' => ['v.education', Vacancy::EDUCATIONS],
            'schedule' => ['v.schedule', Vacancy::SCHEDULES],
            'occupation' => ['v.occupation', Vacancy::OCCUPATIONS],
        ];
        foreach ($lists as $name => [$field, $allowed]) {
            if (in_array(get($name), $allowed, true)) {
                $this->where[] = "$field = ?";
                $this->params[] = get($name);
            }
        }
    }

    private function addNumbers(): void
    {
        $numbers = [
            'prof' => 'v.profession_id = ?',
            'region' => 'v.region_id = ?',
            'experience' => 'v.experience <= ?',
            'paymentFrom' => 'v.payment >= ?',
            'paymentTo' => 'v.payment <= ?',
        ];
        foreach ($numbers as $name => $condition) {
            $number = toNumber(get($name));
            if ($number !== null) {
                $this->where[] = $condition;
                $this->params[] = $number;
            }
        }
    }

    private function run(): void
    {
        $where = $this->where ? 'WHERE ' . implode(' AND ', $this->where) : '';
        $this->sort = isset(self::SORTS[get('sort')]) ? get('sort') : 'new';
        $this->total = Vacancy::count($where, $this->params);
        $this->pages = max(1, (int)ceil($this->total / self::PER_PAGE));
        $this->page = min(max(1, toNumber(get('page')) ?? 1), $this->pages);
        $this->jobs = Vacancy::select($where, $this->params, self::SORTS[$this->sort],
            self::PER_PAGE, ($this->page - 1) * self::PER_PAGE);
    }
}
