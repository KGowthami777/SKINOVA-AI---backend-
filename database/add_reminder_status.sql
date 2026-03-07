-- Add status column to reminders table
ALTER TABLE reminders 
ADD COLUMN status ENUM('pending', 'completed', 'missed', 'cancelled') DEFAULT 'pending' AFTER is_active,
ADD COLUMN completed_at DATETIME NULL AFTER status;

-- Add index for better performance
ALTER TABLE reminders 
ADD INDEX idx_status (status),
ADD INDEX idx_reminder_date (reminder_date);
