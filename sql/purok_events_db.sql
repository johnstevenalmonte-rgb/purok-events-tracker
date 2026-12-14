CREATE DATABASE IF NOT EXISTS purok_events_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE purok_events_db;

CREATE TABLE IF NOT EXISTS purok_events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_code VARCHAR(30) NOT NULL UNIQUE,
    event_title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    event_date DATE NOT NULL, 
    venue VARCHAR(120) NOT NULL,
    coordinator VARCHAR(100) NOT NULL,
    contact_no VARCHAR(20) NOT NULL,
    allocated_budget DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    actual_expense DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    status ENUM('Planned', 'Ongoing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Planned',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (username, full_name, password_hash, role) VALUES
('admin', 'Barangay Administrator', '$2y$10$rc3JUXJvfCGW/XVgL2vIJOy5N3G5eWecJ0sm5SRw5t5BEJfi4s1Nm', 'admin');

-- Sample initial records for demonstration
INSERT IGNORE INTO purok_events
(event_code, event_title, category, event_date, venue, coordinator, contact_no, allocated_budget, actual_expense, status, remarks)
VALUES
('EVT-2026-001', 'Purok 4 General Assembly & Clean-Up Drive', 'Community Service', '2026-12-12', 'Purok Covered Court', 'Kagawad Roberto Santos', '09171234567', 5000.00, 4250.00, 'Completed', 'Refreshments, trash bags, and cleaning tools purchased with official receipts.'),
('EVT-2026-002', 'Barangay Youth Basketball League', 'Sports & Youth', '2026-12-18', 'Purok Basketball Court', 'SK Chairman Mark Reyes', '09189876543', 15000.00, 12800.00, 'Ongoing', 'Team jerseys, trophies, scoreboard, and referee honorarium.'),
('EVT-2026-003', 'Purok Christmas Gift-Giving & Feeding Program', 'Outreach & Charity', '2026-12-22', 'Purok Multi-Purpose Hall', 'Elena M. Bautista', '09205551234', 20000.00, 14500.00, 'Planned', 'Food packs and Noche Buena bundles for 120 senior citizens and children.'),
('EVT-2026-004', 'Free Medical & Dental Mission', 'Health & Wellness', '2027-01-10', 'Purok Health Center', 'Nurse Carla Mendoza', '09281112233', 12000.00, 3200.00, 'Planned', 'Vitamins, blood pressure monitors, and basic medicines requested from Barangay.');
