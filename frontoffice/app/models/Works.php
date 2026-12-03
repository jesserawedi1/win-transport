<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Works extends Model
{
    protected string $table = 'works';
    protected string $primaryKey = 'id';

    public function findByLineId(int $lineId): ?array
    {
        $stmt = $this->query(
            "SELECT * FROM works WHERE line_id = :line_id LIMIT 1",
            ['line_id' => $lineId]
        );
        $row = $stmt->fetch();

        return $row ?: null;
    }
}