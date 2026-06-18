-- College Event Registration System
-- Run this file in phpMyAdmin or MySQL CLI to set up the database
-- Usage: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS college_event_db;
USE college_event_db;

-- Events table
CREATE TABLE IF NOT EXISTS event (
    event_id    INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    date        DATE          NOT NULL,
    venue       VARCHAR(100)  NOT NULL,
    description TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Registrations table
CREATE TABLE IF NOT EXISTS registration (
    reg_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_name  VARCHAR(100) NOT NULL,
    uid           VARCHAR(50)  NOT NULL,
    phone         VARCHAR(15),
    event_id      INT          NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (uid, event_id)  -- prevents duplicate registrations
);

-- Sample data (optional — remove before deploying to production)
INSERT INTO event (name, date, venue, description) VALUES
('Tech Fest 2025',       '2025-09-15', 'Main Auditorium',    'Annual technology festival with competitions and workshops.'),
('Cultural Night',       '2025-10-05', 'Open Air Theatre',   'A celebration of music, dance and art.'),
('Sports Day 2025',      '2025-11-20', 'Sports Ground',      'Inter-department sports competitions.');
