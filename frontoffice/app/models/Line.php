<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Line extends Model
{
    protected string $table = 'lines';
    protected string $primaryKey = 'id';

    public function getAllWithWorks(): array
    {
        $sql = "SELECT l.*,
                       w.id AS work_id,
                       w.title AS work_title,
                       w.progress_pct AS work_progress,
                       w.planned_end AS work_end
                FROM `lines` l
                LEFT JOIN works w ON w.id = (
                    SELECT w2.id FROM works w2
                    WHERE w2.line_id = l.id
                    ORDER BY w2.planned_end ASC, w2.id DESC
                    LIMIT 1
                )
                ORDER BY l.id ASC";

        $rows = $this->query($sql)->fetchAll();

        return array_map(function (array $row): array {
            $row['works'] = null;
            if (!empty($row['work_id'])) {
                $row['works'] = [
                    'id' => (int) $row['work_id'],
                    'title' => $row['work_title'],
                    'progress_pct' => (int) $row['work_progress'],
                    'planned_end' => $row['work_end'],
                ];
            }
            unset($row['work_id'], $row['work_title'], $row['work_progress'], $row['work_end']);

            return $row;
        }, $rows);
    }

    public function getGovernorates(): array
    {
        $stmt = $this->query("SELECT DISTINCT governorate FROM `lines` ORDER BY governorate ASC");

        return array_column($stmt->fetchAll(), 'governorate');
    }
}