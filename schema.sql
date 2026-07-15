-- Freelance Editorial Tracker — database schema
-- Run against a MySQL 8+ database configured in CakePHP's app_local.php

CREATE TABLE clients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    notes TEXT NULL,
    created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modified TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    project_type ENUM('editing', 'formatting', 'illustration', 'consulting') NOT NULL DEFAULT 'editing',
    status ENUM('intake', 'in_progress', 'revision', 'delivered') NOT NULL DEFAULT 'intake',
    due_date DATE NULL,
    rate DECIMAL(10,2) NULL,
    notes TEXT NULL,
    created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modified TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_projects_client FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample seed data, useful for local demoing
INSERT INTO clients (name, email) VALUES
    ('Marigold Press', 'contact@marigoldpress.example'),
    ('Ada Torres', 'ada.torres@example.com');

INSERT INTO projects (client_id, title, project_type, status, due_date, rate) VALUES
    (1, 'Frontier Skies — full manuscript edit', 'editing', 'in_progress', '2026-08-10', 850.00),
    (2, 'Children''s book interior formatting', 'formatting', 'intake', '2026-07-28', 320.00);
