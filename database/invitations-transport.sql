-- À importer après invitations-presence.sql. Les choix existants sont conservés.
SET @ri_transport_sql = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_rsvps' AND COLUMN_NAME = 'transport_option'),
    'SELECT 1',
    'ALTER TABLE event_rsvps ADD COLUMN transport_option VARCHAR(32) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER attendance'
);
PREPARE ri_transport_migration FROM @ri_transport_sql;
EXECUTE ri_transport_migration;
DEALLOCATE PREPARE ri_transport_migration;
