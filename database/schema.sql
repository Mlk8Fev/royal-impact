-- Royal Impact — MySQL / MariaDB, à importer dans la base du site.
-- Ce fichier contient uniquement la structure et les annonces publiques initiales.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS zones (
    slug VARCHAR(120) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    name VARCHAR(80) NOT NULL,
    country VARCHAR(80) NOT NULL,
    image VARCHAR(120) NOT NULL,
    listed TINYINT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    cover MEDIUMBLOB NULL,
    PRIMARY KEY (slug),
    CHECK (listed IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS leaders (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(40) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    zone VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    role ENUM('admin', 'leader') NOT NULL,
    zone_slug VARCHAR(120) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    admin_slot TINYINT GENERATED ALWAYS AS (CASE WHEN role = 'admin' THEN 1 ELSE NULL END) STORED,
    PRIMARY KEY (id),
    UNIQUE KEY leaders_username (username),
    UNIQUE KEY leaders_initial_admin (admin_slot),
    CONSTRAINT leaders_zone FOREIGN KEY (zone_slug) REFERENCES zones(slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    category ENUM('event', 'news') NOT NULL,
    title VARCHAR(120) NOT NULL,
    summary VARCHAR(240) NOT NULL,
    body TEXT NOT NULL,
    zone VARCHAR(80) NOT NULL,
    event_date DATE NULL,
    start_time TIME NULL,
    end_time TIME NULL,
    location VARCHAR(160) NOT NULL DEFAULT '',
    published_at CHAR(25) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    leader_id INT UNSIGNED NULL,
    zone_slug VARCHAR(120) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY posts_slug (slug),
    KEY posts_by_publication (published_at, id),
    KEY posts_by_zone (zone_slug, published_at, id),
    CONSTRAINT posts_leader FOREIGN KEY (leader_id) REFERENCES leaders(id),
    CONSTRAINT posts_zone FOREIGN KEY (zone_slug) REFERENCES zones(slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS photos (
    post_id INT UNSIGNED NOT NULL,
    position TINYINT UNSIGNED NOT NULL,
    image MEDIUMBLOB NOT NULL,
    PRIMARY KEY (post_id, position),
    CONSTRAINT photos_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    CHECK (position BETWEEN 1 AND 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
    address CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL,
    resets_at BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (address),
    KEY login_by_expiry (resets_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO zones (slug, name, country, image, listed, description) VALUES
    ('abidjan-nord', 'Abidjan Nord', 'Côte d’Ivoire', 'CIV.png', 1, ''),
    ('abidjan-sud', 'Abidjan Sud', 'Côte d’Ivoire', 'CIV.png', 1, ''),
    ('allemagne', 'Allemagne', 'Autres zones', 'Monde.jpg', 1, ''),
    ('arche-de-noe', 'Arche de Noé', '', 'Monde.jpg', 0, ''),
    ('bingerville', 'Bingerville', 'Côte d’Ivoire', 'CIV.png', 1, ''),
    ('casablanca', 'Casablanca', 'Maroc', 'Maroc.png', 1, ''),
    ('congo', 'Congo', 'Autres zones', 'Monde.jpg', 1, ''),
    ('coree', 'Corée', 'Autres zones', 'Monde.jpg', 1, ''),
    ('dakar', 'Dakar', 'Sénégal', 'Senegall.png', 1, ''),
    ('etats-unis', 'États-Unis', 'États-Unis', 'USA.jpg', 1, ''),
    ('haiti', 'Haïti', 'Autres zones', 'Monde.jpg', 1, ''),
    ('inde', 'Inde', 'Autres zones', 'Monde.jpg', 1, ''),
    ('lille', 'Lille', 'France', 'France.png', 1, ''),
    ('marrakech', 'Marrakech', 'Maroc', 'Maroc.png', 1, ''),
    ('montreal', 'Montréal', 'Canada', 'Canada.jpg', 1, ''),
    ('ottawa', 'Ottawa', 'Canada', 'Canada.jpg', 1, ''),
    ('paris', 'Paris', 'France', 'France.png', 1, ''),
    ('royal-impact', 'Royal Impact', '', 'Monde.jpg', 0, ''),
    ('sud-comoe', 'Sud-Comoé', 'Côte d’Ivoire', 'CIV.png', 1, ''),
    ('thies', 'Thiès', 'Sénégal', 'Senegall.png', 1, ''),
    ('yamoussoukro', 'Yamoussoukro', 'Côte d’Ivoire', 'CIV.png', 1, '')
ON DUPLICATE KEY UPDATE slug = slug;

INSERT INTO posts (slug, category, title, summary, body, zone, event_date, start_time, end_time, location, published_at, zone_slug) VALUES
    ('radah-2026-lumiere-des-nations', 'event', 'RADAH 4ᵉ édition — Lumière des nations', 'Royal Impact vous donne rendez-vous à Grand-Bassam pour la quatrième édition de RADAH.', '« Vous êtes la lumière du monde. » — Matthieu 5:14

Tu es né pour briller, pas pour te cacher. Rejoins-nous le samedi 19 décembre pour la quatrième édition de la conférence RADAH.

Avec Romaric Brou, Richness Bamba (hôte), Charles Emmanuel Koffi et Christ-Élysée Malick Fadika.', 'Royal Impact', '2026-12-19', '14:00', '20:00', 'Salle Jean-Baptiste Mockey, Grand-Bassam', '2026-12-02T16:09:21+00:00', 'royal-impact'),
    ('la-grande-collecte', 'news', 'La Grande Collecte', 'Avec l’Arche de Noé et Royal Impact, aidons des enfants à préparer leur rentrée et apportons un soutien concret aux personnes en difficulté.', 'Un sourire peut commencer par un simple don ! Pour certains enfants, la rentrée est un rêve qui attend encore de devenir réalité. Un sac, des cahiers et des fournitures peuvent faire la différence.

L’Arche de Noé et Royal Impact se mobilisent aussi pour soutenir les hôpitaux, venir en aide aux sinistrés et accompagner les personnes en difficulté. L’objectif annoncé sur l’affiche est de 2 000 000 FCFA.

Pour contribuer via Orange Money ou Wave, utilise le numéro +225 07 02 88 62 60. Chaque don compte.

Parce qu’aimer, c’est agir !', 'Arche de Noé', NULL, NULL, NULL, '', '2026-12-02T00:00:00+00:00', 'arche-de-noe')
ON DUPLICATE KEY UPDATE slug = slug;

-- Fiches documentées dans Présentation RI.
INSERT INTO zones (slug, name, country, image, listed, description) VALUES
    ('france', 'France', 'France', 'France.png', 1, ''),
    ('lome-ouaga', 'Lomé–Ouaga', 'Togo et Burkina Faso', 'Monde.jpg', 1, ''),
    ('north-america', 'North America', 'Canada et États-Unis', 'Canada.jpg', 1, ''),
    ('yopougon', 'Yopougon', 'Côte d’Ivoire', 'CIV.png', 1, '')
ON DUPLICATE KEY UPDATE slug = slug;
