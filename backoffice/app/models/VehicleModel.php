<?php

declare(strict_types=1);

final class VehicleModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM vehicles')->fetchColumn();
    }

    public function getAllWithLine(): array
    {
        $sql = 'SELECT v.*, l.code AS line_code, l.name AS line_name
                FROM vehicles v
                INNER JOIN `lines` l ON l.id = v.line_id
                ORDER BY v.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM vehicles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO vehicles
             (line_id, label, route_key, next_stop, speed_kmh, distance_km, progress_t, direction)
             VALUES
             (:line_id, :label, :route_key, :next_stop, :speed_kmh, :distance_km, :progress_t, :direction)'
        );
        $stmt->execute([
            'line_id' => $data['line_id'],
            'label' => $data['label'],
            'route_key' => $data['route_key'],
            'next_stop' => $data['next_stop'],
            'speed_kmh' => $data['speed_kmh'],
            'distance_km' => $data['distance_km'],
            'progress_t' => $data['progress_t'],
            'direction' => $data['direction'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM vehicles WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
