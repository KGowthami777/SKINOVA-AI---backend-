-- Create patient_alerts table for doctor notifications
CREATE TABLE IF NOT EXISTS `patient_alerts` (
  `alert_id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `alert_type` ENUM('wound', 'sugar_level', 'symptom', 'emergency') NOT NULL,
  `alert_message` TEXT NOT NULL,
  `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`patient_id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`doctor_id`) ON DELETE CASCADE,
  INDEX `idx_doctor_read` (`doctor_id`, `is_read`),
  INDEX `idx_created_at` (`created_at`),
  INDEX `idx_priority` (`priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add is_active column to reminders if it doesn't exist
ALTER TABLE `reminders` 
ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `reminder_type`;
