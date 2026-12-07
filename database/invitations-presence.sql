-- À importer après invitations.sql. Les inscriptions existantes sont confirmées.
SET @ri_presence_sql = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_rsvps' AND COLUMN_NAME = 'attendance'),
    'SELECT 1',
    'ALTER TABLE event_rsvps ADD COLUMN attendance ENUM(''confirmed'', ''tentative'') NOT NULL DEFAULT ''confirmed'' AFTER residence'
);
PREPARE ri_presence_migration FROM @ri_presence_sql;
EXECUTE ri_presence_migration;
DEALLOCATE PREPARE ri_presence_migration;
