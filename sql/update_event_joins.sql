-- Update event_joins table to support approval/rejection with comments
USE hamuntu;

ALTER TABLE event_joins
ADD COLUMN status ENUM('pending','approved','rejected') DEFAULT 'pending',
ADD COLUMN organizer_comment TEXT NULL,
ADD COLUMN reviewed_at TIMESTAMP NULL,
ADD COLUMN reviewed_by INT NULL,
ADD FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL;

-- Update existing records to approved status (assuming they were auto-approved before)
UPDATE event_joins SET status = 'approved' WHERE status = 'pending';