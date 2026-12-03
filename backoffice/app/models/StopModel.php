<?php

declare(strict_types=1);

final class StopModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM stops')->fetchColumn();
    }

    public function getAllWithLine(): array
    {
        $sql = 'SELECT s.*, l.code AS line_code, l.name AS line_name
                FROM stops s
                INNER JOIN `lines` l ON l.id = s.line_id
                ORDER BY l.code ASC, s.stop_order ASC, s.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM stops WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO stops (line_id, name, stop_order, pos_x, pos_y)
             VALUES (:line_id, :name, :stop_order, :pos_x, :pos_y)'
        );
        $stmt->execute([
            'line_id' => $data['line_id'],
            'name' => $data['name'],
            'stop_order' => $data['stop_order'],
            'pos_x' => $data['pos_x'],
            'pos_y' => $data['pos_y'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE stops SET
             line_id = :line_id, name = :name, stop_order = :stop_order,
             pos_x = :pos_x, pos_y = :pos_y
             WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'line_id' => $data['line_id'],
            'name' => $data['name'],
            'stop_order' => $data['stop_order'],
            'pos_x' => $data['pos_x'],
            'pos_y' => $data['pos_y'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM stops WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
