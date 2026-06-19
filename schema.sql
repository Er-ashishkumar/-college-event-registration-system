-- College Event Registration System
-- Run this in phpMyAdmin or MySQL CLI before starting the project
-- Command: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS college_event_db;
USE college_event_db;

-- table to store events
CREATE TABLE IF NOT EXISTS event (
    event_id    INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    date        DATE NOT NULL,
    venue       VARCHAR(100) NOT NULL,
    description TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- table to store student registrations
CREATE TABLE IF NOT EXISTS registration (
    reg_id       INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    uid          VARCHAR(50) NOT NULL,
    phone        VARCHAR(15),
    event_id     INT NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (uid, event_id) -- stops same student from registering twice
);

-- some sample events to test with (you can delete these later)
INSERT INTO event (name, date, venue, description) VALUES
('Tech Fest 2025',  '2025-09-15', 'Main Auditorium', 'Technical competitions and workshops.'),
('Cultural Night',  '2025-10-05', 'Open Air Theatre', 'Music, dance and cultural performances.'),
('Sports Day 2025', '2025-11-20', 'Sports Ground',    'Inter-department sports events.');
