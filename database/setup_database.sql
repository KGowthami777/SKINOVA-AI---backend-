
-- Skinova Skin Care Application Database Schema
-- Created: 2026

-- Create Database
CREATE DATABASE IF NOT EXISTS skinova_db;
USE skinova_db;

-- Users Table (For Patients)
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    age INT,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_phone (phone)
);

-- Doctors Table
CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    specialization VARCHAR(100),
    license_number VARCHAR(50),
    hospital_name VARCHAR(200),
    experience_years INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_phone (phone)
);

-- Sugar Level Logs
CREATE TABLE IF NOT EXISTS sugar_levels (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    sugar_value INT NOT NULL,
    measurement_date DATE NOT NULL,
    measurement_time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    INDEX idx_patient_date (patient_id, measurement_date)
);

-- Wound Images and Analysis
CREATE TABLE IF NOT EXISTS wound_images (
    wound_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    risk_level ENUM('Low', 'Medium', 'High') NOT NULL,
    ai_confidence DECIMAL(5,2),
    analysis_details TEXT,
    upload_date DATE NOT NULL,
    upload_time TIME NOT NULL,
    is_emergency BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    INDEX idx_patient_risk (patient_id, risk_level),
    INDEX idx_emergency (is_emergency)
);

-- Symptoms Tracking
CREATE TABLE IF NOT EXISTS symptoms (
    symptom_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    itching BOOLEAN DEFAULT FALSE,
    rash BOOLEAN DEFAULT FALSE,
    pain_discomfort BOOLEAN DEFAULT FALSE,
    swelling BOOLEAN DEFAULT FALSE,
    redness_inflammation BOOLEAN DEFAULT FALSE,
    blistering BOOLEAN DEFAULT FALSE,
    dry_flaky_skin BOOLEAN DEFAULT FALSE,
    additional_notes TEXT,
    symptom_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
CREATE TABLE IF NOT EXISTS doctor_advice (
    advice_id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    advice_text TEXT NOT NULL,
    prescription TEXT,
    advice_date DATE NOT NULL,
    advice_time TIME NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    INDEX idx_patient_read (patient_id, is_read)
);

-- Emergency Alerts
CREATE TABLE IF NOT EXISTS emergency_alerts (
    alert_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    wound_id INT,
    alert_message TEXT NOT NULL,
    alert_date DATE NOT NULL,
    alert_time TIME NOT NULL,
    is_resolved BOOLEAN DEFAULT FALSE,
    resolved_by_doctor_id INT,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (wound_id) REFERENCES wound_images(wound_id) ON DELETE SET NULL,
    FOREIGN KEY (resolved_by_doctor_id) REFERENCES doctors(doctor_id) ON DELETE SET NULL,
    INDEX idx_patient_status (patient_id, is_resolved),
    INDEX idx_unresolved (is_resolved)
);

-- Reminders/Notifications
CREATE TABLE IF NOT EXISTS reminders (
    reminder_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    reminder_title VARCHAR(200) NOT NULL,
    reminder_message TEXT,
    reminder_date DATE NOT NULL,
    reminder_time TIME NOT NULL,
    is_recurring BOOLEAN DEFAULT FALSE,
    recurrence_pattern VARCHAR(50), -- daily, weekly, monthly
    is_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    INDEX idx_patient_date (patient_id, reminder_date)
);

-- Notifications
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('patient', 'doctor') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    notification_type VARCHAR(50), -- reminder, alert, advice, general
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_read (user_id, user_type, is_read)
);

-- Insert sample data for testing
-- Sample Patient
INSERT INTO patients (full_name, email, phone, password, age, gender, address) 
VALUES ('John Doe', 'patient@test.com', '1234567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 65, 'Male', '123 Main St');

-- Sample Doctor
INSERT INTO doctors (full_name, email, phone, password, specialization, license_number, hospital_name, experience_years) 
VALUES ('Dr. Sarah Smith', 'doctor@test.com', '0987654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Endocrinology', 'DOC12345', 'City Hospital', 10);

