<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Vehicle extends Model
{
    protected string $table = 'vehicles';
    protected string $primaryKey = 'id';

    public function getAllWithLineInfo(): array
    {
        $sql = "SELECT v.*,
                       l.code AS line_code,
                       l.name AS line_name,
                       l.transport_type,
                       l.origin_stop,
                       l.destination_stop,
                       l.status AS line_status
                FROM vehicles v
                INNER JOIN `lines` l ON l.id = v.line_id
                ORDER BY v.id ASC";

        return $this->query($sql)->fetchAll();
    }

    public function tickPositions(float $dtSeconds = 0.1): array
    {
        $vehicles = $this->getAllWithLineInfo();
        $updated = [];

        // Arrets de chaque ligne, dans l'ordre, pour recalculer le prochain arret.
        $stopsByLine = [];
        $stopRows = $this->query('SELECT line_id, name FROM stops ORDER BY line_id ASC, stop_order ASC, id ASC')->fetchAll();
        foreach ($stopRows as $row) {
            $stopsByLine[(int) $row['line_id']][] = $row['name'];
        }

        foreach ($vehicles as $v) {
            // Vitesse bornee (sinon la marche aleatoire derive indefiniment a chaque appel).
            $speed = min(90.0, max(6.0, (float) $v['speed_kmh'] + ((mt_rand(-50, 50) / 100) * 4.0)));
            $dist = max(0.5, (float) $v['distance_km']);
            $dir = (int) $v['direction'];
            $t = (float) $v['progress_t'] + ($dir * ($speed / 3600.0 * $dtSeconds) / $dist);

            if ($t >= 1.0) {
                $t = 1.0;
                $dir = -1;
            } elseif ($t <= 0.0) {
                $t = 0.0;
                $dir = 1;
            }

            // Les arrets sont repartis regulierement le long du trajet (0 -> 1).
            $nextStop = (string) $v['next_stop'];
            $stopNames = $stopsByLine[(int) $v['line_id']] ?? [];
            $count = count($stopNames);
            if ($count >= 2) {
                $steps = $count - 1;
                $index = $dir > 0
                    ? (int) min($steps, floor($t * $steps) + 1)
                    : (int) max(0, ceil($t * $steps) - 1);
                $nextStop = $stopNames[$index];
            }

            $this->query(
                "UPDATE vehicles SET progress_t = :t, direction = :dir, speed_kmh = :sp, next_stop = :next WHERE id = :id",
                [
                    't' => round($t, 4),
                    'dir' => $dir,
                    'sp' => round($speed, 1),
                    'next' => $nextStop,
                    'id' => (int) $v['id'],
                ]
            );

            $v['next_stop'] = $nextStop;
            $v['progress_t'] = round($t, 4);
            $v['direction'] = $dir;
            $v['speed_kmh'] = round($speed, 1);
            $updated[] = $v;
        }

        return $updated;
    }
}