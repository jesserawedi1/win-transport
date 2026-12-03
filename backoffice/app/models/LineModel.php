<?php

declare(strict_types=1);

final class LineModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM `lines`')->fetchColumn();
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM `lines` ORDER BY id DESC')->fetchAll();
    }

    public function getSummaryList(): array
    {
        return $this->db->query('SELECT id, code, name FROM `lines` ORDER BY code ASC, name ASC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `lines` WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `lines`
             (code, name, transport_type, governorate, origin_stop, destination_stop, fare_tnd, frequency_min, status, per_seat, is_favorite)
             VALUES
             (:code, :name, :transport_type, :governorate, :origin_stop, :destination_stop, :fare_tnd, :frequency_min, :status, :per_seat, :is_favorite)'
        );
        $stmt->execute([
            'code' => $data['code'],
            'name' => $data['name'],
            'transport_type' => $data['transport_type'],
            'governorate' => $data['governorate'],
            'origin_stop' => $data['origin_stop'],
            'destination_stop' => $data['destination_stop'],
            'fare_tnd' => $data['fare_tnd'],
            'frequency_min' => $data['frequency_min'],
            'status' => $data['status'],
            'per_seat' => $data['per_seat'],
            'is_favorite' => $data['is_favorite'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE `lines` SET
             code = :code, name = :name, transport_type = :transport_type, governorate = :governorate,
             origin_stop = :origin_stop, destination_stop = :destination_stop, fare_tnd = :fare_tnd,
             frequency_min = :frequency_min, status = :status, per_seat = :per_seat, is_favorite = :is_favorite
             WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'code' => $data['code'],
            'name' => $data['name'],
            'transport_type' => $data['transport_type'],
            'governorate' => $data['governorate'],
            'origin_stop' => $data['origin_stop'],
            'destination_stop' => $data['destination_stop'],
            'fare_tnd' => $data['fare_tnd'],
            'frequency_min' => $data['frequency_min'],
            'status' => $data['status'],
            'per_seat' => $data['per_seat'],
            'is_favorite' => $data['is_favorite'],
        ]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE `lines` SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM `lines` WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}