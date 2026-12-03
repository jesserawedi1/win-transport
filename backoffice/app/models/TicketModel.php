<?php

declare(strict_types=1);

final class TicketModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM tickets')->fetchColumn();
    }

    public function sumRevenueTnd(): float
    {
        $val = $this->db->query("SELECT COALESCE(SUM(total_tnd), 0) FROM tickets WHERE status != 'C'")->fetchColumn();
        return (float) $val;
    }

    public function getStats(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_tickets,
                    COALESCE(SUM(quantity), 0) AS total_passengers,
                    COALESCE(SUM(CASE WHEN status != 'C' THEN total_tnd ELSE 0 END), 0) AS revenue_tnd,
                    COALESCE(SUM(CASE WHEN status = 'V' THEN 1 ELSE 0 END), 0) AS valid_count,
                    COALESCE(SUM(CASE WHEN status = 'U' THEN 1 ELSE 0 END), 0) AS used_count,
                    COALESCE(SUM(CASE WHEN status = 'C' THEN 1 ELSE 0 END), 0) AS cancelled_count
                FROM tickets";
        $row = $this->db->query($sql)->fetch();

        return [
            'total_tickets'    => (int) ($row['total_tickets'] ?? 0),
            'total_passengers' => (int) ($row['total_passengers'] ?? 0),
            'revenue_tnd'      => (float) ($row['revenue_tnd'] ?? 0.0),
            'valid_count'      => (int) ($row['valid_count'] ?? 0),
            'used_count'       => (int) ($row['used_count'] ?? 0),
            'cancelled_count'  => (int) ($row['cancelled_count'] ?? 0),
        ];
    }

    public function getRecent(int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, l.name AS line_name, l.code AS line_code
             FROM tickets t
             LEFT JOIN `lines` l ON l.id = t.line_id
             ORDER BY t.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllWithLine(int $limit = 100): array
    {
        return $this->getRecent($limit);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tickets WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateStatusByCode(string $code, string $status): bool
    {
        if (!in_array($status, ['V', 'U', 'C'], true)) {
            return false;
        }

        $stmt = $this->db->prepare('UPDATE tickets SET status = :status WHERE ticket_code = :code');
        $stmt->execute(['status' => $status, 'code' => trim($code)]);

        // rowCount() vaut 0 si le statut etait deja identique : on verifie l'existence du billet
        if ($stmt->rowCount() > 0) {
            return true;
        }
        $check = $this->db->prepare('SELECT 1 FROM tickets WHERE ticket_code = :code LIMIT 1');
        $check->execute(['code' => trim($code)]);
        return (bool) $check->fetchColumn();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE tickets SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tickets WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}