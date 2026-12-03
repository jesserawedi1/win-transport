<?php

declare(strict_types=1);

final class WorkModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM works')->fetchColumn();
    }

    public function getAllWithLine(): array
    {
        $sql = 'SELECT w.*, l.code AS line_code, l.name AS line_name
                FROM works w
                INNER JOIN `lines` l ON l.id = w.line_id
                ORDER BY w.planned_end ASC, w.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM works WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO works (line_id, title, progress_pct, planned_end)
             VALUES (:line_id, :title, :progress_pct, :planned_end)'
        );
        $stmt->execute([
            'line_id' => $data['line_id'],
            'title' => $data['title'],
            'progress_pct' => $data['progress_pct'],
            'planned_end' => $data['planned_end'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProgress(int $id, int $progressPct): bool
    {
        $stmt = $this->db->prepare('UPDATE works SET progress_pct = :pct WHERE id = :id');
        return $stmt->execute(['id' => $id, 'pct' => $progressPct]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM works WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
