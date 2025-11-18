


CREATE DATABASE IF NOT EXISTS device_simulator
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE device_simulator;


CREATE TABLE IF NOT EXISTS devices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('light', 'fan') NOT NULL,
    name VARCHAR(100) NOT NULL,
    position_x INT DEFAULT 0,
    position_y INT DEFAULT 0,
    settings JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS presets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    devices JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




INSERT INTO presets (name, description, devices) VALUES
('Dim Light', 'Low brightness warm light for relaxation',
 '[{"type":"light","name":"Light","settings":{"power":true,"brightness":30,"temperature":"warm"},"position":{"x":400,"y":250}}]'),

('Full Speed Fan', 'Maximum cooling power',
 '[{"type":"fan","name":"Fan","settings":{"power":true,"speed":100},"position":{"x":400,"y":250}}]'),

('Evening Setup', 'Comfortable evening ambiance',
 '[{"type":"light","name":"Living Room","settings":{"power":true,"brightness":50,"temperature":"warm"},"position":{"x":300,"y":200}},{"type":"fan","name":"Ceiling Fan","settings":{"power":true,"speed":40},"position":{"x":500,"y":200}}]'),

('Work Mode', 'Bright light for productivity',
 '[{"type":"light","name":"Desk Light","settings":{"power":true,"brightness":90,"temperature":"cool"},"position":{"x":400,"y":300}}]');


SELECT 'Database setup completed successfully!' AS status;
SELECT COUNT(*) AS device_count FROM devices;
SELECT COUNT(*) AS preset_count FROM presets;
