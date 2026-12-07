-- Importer après schema.sql. Peut être relancé sans effacer les inscriptions.
CREATE TABLE IF NOT EXISTS event_rsvps (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    post_id INT UNSIGNED NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    first_name VARCHAR(80) NOT NULL,
    contact VARCHAR(150) NOT NULL,
    residence VARCHAR(120) NOT NULL,
    registration_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    contacted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY rsvp_unique (post_id, registration_key),
    KEY rsvp_recent (post_id, id),
    CONSTRAINT rsvp_event FOREIGN KEY (post_id) REFERENCES posts(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
