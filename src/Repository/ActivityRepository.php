<?php

declare(strict_types=1);


final class ActivityRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(int $user_id, ActionType $action, ?string $target = null): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO activities (user_id, action, target) VALUES (?, ?, ?)'
        );
        $statement->execute([$user_id, $action->value, $target]);
    }

    public function getAll(?int $userId = null, ?ActionType $action = null, ?string $date = null): array
    {
        [$where, $params] = $this->filters($userId, $action, $date);

        $sql = 'SELECT users.email, activities.action, activities.target, activities.created_at, activities.id
                FROM activities
                INNER JOIN users ON users.id = activities.user_id
                WHERE ' . $where . '
                ORDER BY activities.created_at DESC, activities.id DESC';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    private function filters(?int $userId, ?ActionType $action, ?string $date): array
    {
        $where = '1 = 1';
        $params = [];

        if ($userId !== null) {
            $where .= ' AND activities.user_id = ?';
            $params[] = $userId;
        }

        if ($action !== null) {
            $where .= ' AND activities.action = ?';
            $params[] = $action->value;
        }

        if ($date !== null) {
            $where .= ' AND activities.created_at >= ? AND activities.created_at < ?';
            $params[] = $date . ' 00:00:00';
            $params[] = (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
        }

        return [$where, $params];
    }

    public function countsByDay(): array
    {
        $statement = $this->pdo->query(
            'WITH RECURSIVE days AS (
                SELECT CURDATE() - INTERVAL 6 DAY AS day
                UNION ALL
                SELECT day + INTERVAL 1 DAY FROM days WHERE day < CURDATE()
             )
             SELECT days.day AS day,
                    COALESCE(SUM(CASE WHEN activities.action = \'view-page\' AND activities.target = \'page-a\' THEN 1 ELSE 0 END), 0) AS view_a,
                    COALESCE(SUM(CASE WHEN activities.action = \'view-page\' AND activities.target = \'page-b\' THEN 1 ELSE 0 END), 0) AS view_b,
                    COALESCE(SUM(CASE WHEN activities.action = \'button-click\' AND activities.target = \'buy-cow\' THEN 1 ELSE 0 END), 0) AS buy_cow,
                    COALESCE(SUM(CASE WHEN activities.action = \'button-click\' AND activities.target = \'download\' THEN 1 ELSE 0 END), 0) AS download_count
             FROM days
             LEFT JOIN activities
               ON activities.created_at >= days.day
              AND activities.created_at < days.day + INTERVAL 1 DAY
             GROUP BY days.day
             ORDER BY days.day'
        );

        return $statement->fetchAll();
    }

    public function getAllActions(): array
    {
        $statement = $this->pdo->query(
            'SELECT DISTINCT action FROM activities'
        );
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }
}