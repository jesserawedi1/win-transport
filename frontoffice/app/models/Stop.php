<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Stop extends Model
{
    protected string $table = 'stops';
    protected string $primaryKey = 'id';

    public function findByLineId(int $lineId): array
    {
        $stmt = $this->query(
            "SELECT * FROM stops WHERE line_id = :line_id ORDER BY stop_order ASC, id ASC",
            ['line_id' => $lineId]
        );

        return $stmt->fetchAll();
    }
}