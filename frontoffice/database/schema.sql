-- Win Transport - schema partage par le frontoffice ET le backoffice.
-- Ce fichier est identique dans les deux projets : importez-le UNE fois
-- (il est re-executable sans creer de doublons).

CREATE DATABASE IF NOT EXISTS win_transport
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE win_transport;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'passenger',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_users_role CHECK (role IN ('passenger', 'agent', 'admin'))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `lines` (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    transport_type VARCHAR(20) NOT NULL DEFAULT 'bus',
    governorate VARCHAR(80) NOT NULL,
    origin_stop VARCHAR(120) NOT NULL,
    destination_stop VARCHAR(120) NOT NULL,
    fare_tnd DECIMAL(8,3) NOT NULL,
    frequency_min INT UNSIGNED NOT NULL DEFAULT 0,
    per_seat TINYINT(1) NOT NULL DEFAULT 0,
    status VARCHAR(10) NOT NULL DEFAULT 'A',
    is_favorite TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_lines_transport_type CHECK (transport_type IN ('bus', 'metro', 'train', 'louage')),
    CONSTRAINT chk_lines_fare CHECK (fare_tnd >= 0),
    CONSTRAINT chk_lines_per_seat CHECK (per_seat IN (0, 1)),
    CONSTRAINT chk_lines_status CHECK (status IN ('A', 'D', 'S')),
    CONSTRAINT chk_lines_favorite CHECK (is_favorite IN (0, 1))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stops (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    line_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    stop_order INT UNSIGNED NOT NULL DEFAULT 1,
    pos_x DECIMAL(5,3) NOT NULL DEFAULT 0.500,
    pos_y DECIMAL(5,3) NOT NULL DEFAULT 0.500,
    CONSTRAINT fk_stops_line FOREIGN KEY (line_id) REFERENCES `lines`(id) ON DELETE CASCADE,
    CONSTRAINT chk_stops_order CHECK (stop_order >= 1)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS works (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    line_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    progress_pct TINYINT UNSIGNED NOT NULL DEFAULT 0,
    planned_end DATE NOT NULL,
    CONSTRAINT fk_works_line FOREIGN KEY (line_id) REFERENCES `lines`(id) ON DELETE CASCADE,
    CONSTRAINT chk_works_progress CHECK (progress_pct <= 100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vehicles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    line_id INT UNSIGNED NOT NULL,
    label VARCHAR(40) NOT NULL UNIQUE,
    route_key VARCHAR(40) NOT NULL DEFAULT 'default',
    progress_t DECIMAL(5,4) NOT NULL DEFAULT 0.2500,
    direction TINYINT NOT NULL DEFAULT 1,
    speed_kmh DECIMAL(5,1) NOT NULL DEFAULT 30.0,
    distance_km DECIMAL(6,2) NOT NULL DEFAULT 10.00,
    next_stop VARCHAR(120) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_vehicles_line FOREIGN KEY (line_id) REFERENCES `lines`(id) ON DELETE CASCADE,
    CONSTRAINT chk_vehicles_direction CHECK (direction IN (-1, 1)),
    CONSTRAINT chk_vehicles_speed CHECK (speed_kmh >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ticket_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    line_id INT UNSIGNED NOT NULL,
    travel_date DATE NOT NULL,
    quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
    total_tnd DECIMAL(8,3) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'V',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tickets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_tickets_line FOREIGN KEY (line_id) REFERENCES `lines`(id) ON DELETE RESTRICT,
    CONSTRAINT chk_tickets_qty CHECK (quantity BETWEEN 1 AND 10),
    CONSTRAINT chk_tickets_total CHECK (total_tnd >= 0),
    CONSTRAINT chk_tickets_status CHECK (status IN ('V', 'U', 'C'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Donnees de demonstration (inserees une seule fois)
-- ---------------------------------------------------------------------

-- Compte administrateur du backoffice : admin@wintransport.tn / password
-- (a changer apres la premiere connexion)
INSERT IGNORE INTO users (full_name, email, password_hash, role) VALUES
('Admin WinTransport', 'admin@wintransport.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT IGNORE INTO `lines` (code, name, transport_type, governorate, origin_stop, destination_stop, fare_tnd, frequency_min, per_seat, status, is_favorite) VALUES
('BUS-28', 'Bus 28', 'bus', 'Tunis', 'Tunis Marine', 'Ariana Ville', 0.700, 12, 0, 'A', 1),
('MET-4', 'Metro 4', 'metro', 'Tunis', 'Place de Barcelone', 'Ibn Khaldoun', 0.800, 8, 0, 'D', 0),
('TGM', 'TGM', 'train', 'Tunis', 'Tunis Marine', 'La Marsa', 1.000, 15, 0, 'A', 0),
('LOU-TS', 'Louage Tunis - Sousse', 'louage', 'Tunis', 'Tunis (Moncef Bey)', 'Sousse', 13.500, 0, 1, 'A', 0),
('BUS-12', 'Bus 12', 'bus', 'Sfax', 'Sfax Centre', 'Sakiet Ezzit', 0.600, 20, 0, 'S', 0),
('SAHEL', 'Sahel line', 'train', 'Sousse', 'Sousse Bab Jedid', 'Monastir', 1.500, 30, 0, 'A', 0),
('BUS-7', 'Bus 7', 'bus', 'Ariana', 'Ariana Ville', 'Raoued', 0.700, 15, 0, 'D', 0);

INSERT INTO stops (line_id, name, stop_order, pos_x, pos_y)
SELECT l.id, s.name, s.stop_order, s.pos_x, s.pos_y
FROM (
    SELECT 'BUS-28' AS code, 'Tunis Marine' AS name, 1 AS stop_order, 0.620 AS pos_x, 0.620 AS pos_y
    UNION ALL SELECT 'BUS-28', 'Lafayette', 2, 0.520, 0.500
    UNION ALL SELECT 'BUS-28', 'Cite Ennasr', 3, 0.420, 0.400
    UNION ALL SELECT 'BUS-28', 'Menzah', 4, 0.360, 0.280
    UNION ALL SELECT 'BUS-28', 'Ariana Ville', 5, 0.300, 0.180
    UNION ALL SELECT 'MET-4', 'Place de Barcelone', 1, 0.500, 0.700
    UNION ALL SELECT 'MET-4', 'Bab Saadoun', 2, 0.400, 0.650
    UNION ALL SELECT 'MET-4', 'Bardo', 3, 0.310, 0.600
    UNION ALL SELECT 'MET-4', 'Ibn Khaldoun', 4, 0.200, 0.530
    UNION ALL SELECT 'TGM', 'Tunis Marine', 1, 0.640, 0.640
    UNION ALL SELECT 'TGM', 'La Goulette', 2, 0.700, 0.520
    UNION ALL SELECT 'TGM', 'Carthage', 3, 0.750, 0.400
    UNION ALL SELECT 'TGM', 'Sidi Bou Said', 4, 0.770, 0.260
    UNION ALL SELECT 'TGM', 'La Marsa', 5, 0.730, 0.120
) s
JOIN `lines` l ON l.code = s.code
WHERE NOT EXISTS (SELECT 1 FROM stops);

INSERT INTO works (line_id, title, progress_pct, planned_end)
SELECT l.id, w.title, w.progress_pct, w.planned_end
FROM (
    SELECT 'MET-4' AS code, 'Metro line extension, phase 2' AS title, 62 AS progress_pct, '2027-03-30' AS planned_end
    UNION ALL SELECT 'BUS-12', 'Route de Gabes rehabilitation', 35, '2027-06-15'
    UNION ALL SELECT 'BUS-7', 'Bridge rehabilitation, Ariana', 80, '2027-01-15'
) w
JOIN `lines` l ON l.code = w.code
WHERE NOT EXISTS (SELECT 1 FROM works);

INSERT IGNORE INTO vehicles (line_id, label, route_key, progress_t, direction, speed_kmh, distance_km, next_stop)
SELECT l.id, v.label, v.route_key, v.progress_t, v.direction, v.speed_kmh, v.distance_km, v.next_stop
FROM (
    SELECT 'BUS-28' AS code, '28-04' AS label, 'bus28' AS route_key, 0.3600 AS progress_t, 1 AS direction, 34.0 AS speed_kmh, 9.00 AS distance_km, 'Cite Ennasr' AS next_stop
    UNION ALL SELECT 'BUS-28', '28-07', 'bus28', 0.8000, -1, 22.0, 9.00, 'Menzah'
    UNION ALL SELECT 'TGM', 'TGM-2', 'tgm', 0.3000, 1, 48.0, 17.00, 'Carthage'
    UNION ALL SELECT 'TGM', 'TGM-5', 'tgm', 0.7800, -1, 41.0, 17.00, 'Sidi Bou Said'
    UNION ALL SELECT 'MET-4', 'M4-3', 'metro4', 0.5000, 1, 12.0, 7.00, 'Bardo'
) v
JOIN `lines` l ON l.code = v.code;
