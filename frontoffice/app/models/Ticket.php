<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Ticket extends Model
{
    protected string $table = 'tickets';
    protected string $primaryKey = 'id';

    public function getAllWithLine(): array
    {
        $sql = "SELECT t.*,
                       l.name AS line_name,
                       l.code AS line_code,
                       l.transport_type,
                       l.origin_stop,
                       l.destination_stop,
                       l.fare_tnd
                FROM tickets t
                INNER JOIN `lines` l ON l.id = t.line_id
                ORDER BY t.id DESC";

        return $this->query($sql)->fetchAll();
    }

    public function countValid(): int
    {
        return (int) $this->query("SELECT COUNT(*) FROM tickets WHERE status = 'V'")->fetchColumn();
    }

    /** Date au format AAAA-MM-JJ, reellement existante (refuse 2026-02-31, "abc", ...). */
    public static function isValidDate(string $date): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $date);

        return $d !== false && $d->format('Y-m-d') === $date;
    }

    public function findByCode(string $code): ?array
    {
        $sql = "SELECT t.*,
                       l.name AS line_name,
                       l.code AS line_code,
                       l.transport_type,
                       l.origin_stop,
                       l.destination_stop,
                       l.fare_tnd
                FROM tickets t
                INNER JOIN `lines` l ON l.id = t.line_id
                WHERE t.ticket_code = :code
                LIMIT 1";

        $stmt = $this->query($sql, ['code' => trim($code)]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function createTicket(int $lineId, string $travelDate, int $quantity, float $totalTnd, ?int $userId = null): array
    {
        // Le code est unique en base : on reessaie en cas (rare) de collision.
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $code = 'WW-' . $lineId . '-' . strtoupper(bin2hex(random_bytes(4)));

            try {
                $this->query(
                    "INSERT INTO tickets (ticket_code, user_id, line_id, travel_date, quantity, total_tnd, status)
                     VALUES (:code, :user_id, :line_id, :travel_date, :qty, :total, 'V')",
                    [
                        'code' => $code,
                        'user_id' => $userId,
                        'line_id' => $lineId,
                        'travel_date' => $travelDate,
                        'qty' => $quantity,
                        'total' => round($totalTnd, 3),
                    ]
                );

                return $this->findByCode($code) ?? [];
            } catch (PDOException $e) {
                if ($attempt === 4 || ($e->errorInfo[1] ?? 0) !== 1062) {
                    throw $e;
                }
            }
        }

        throw new RuntimeException('Unable to generate a unique ticket code.');
    }

    public function updateStatusByCode(string $code, string $status): bool
    {
        // Seul un billet valide (V) peut passer a Utilise (U) ou Annule (C).
        if (!in_array($status, ['U', 'C'], true)) {
            return false;
        }

        $stmt = $this->query(
            "UPDATE tickets SET status = :status WHERE ticket_code = :code AND status = 'V'",
            [
                'status' => $status,
                'code' => trim($code),
            ]
        );

        return $stmt->rowCount() > 0;
    }
}