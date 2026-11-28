CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    position VARCHAR(100) NULL DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('manager','staff') NOT NULL DEFAULT 'manager',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(50) NOT NULL,
    jersey_no INT NOT NULL,
    dob DATE NULL,
    phone VARCHAR(30) NULL,
    status ENUM('active','injured','inactive') NOT NULL DEFAULT 'active',
    INDEX idx_players_position (position),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    opponent VARCHAR(150) NOT NULL,
    match_date DATETIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    competition VARCHAR(120) NULL,
    our_score INT NULL,
    opponent_score INT NULL,
    status ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_matches_date_status (match_date, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actor_username VARCHAR(100) NOT NULL,
    activity VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS trainings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    training_date DATETIME NOT NULL,
    location VARCHAR(150) NOT NULL,
    coach VARCHAR(120) NULL,
    notes TEXT NULL,
    focus_area VARCHAR(255) NULL,
    attendance_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_trainings_date (training_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
