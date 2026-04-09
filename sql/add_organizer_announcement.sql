-- Add organizer announcement field to events table
USE hamuntu;

ALTER TABLE events
ADD COLUMN organizer_announcement TEXT NULL;