CREATE DATABASE IF NOT EXISTS `dasma_flood_hotspot` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dasma_flood_hotspot`;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    contact_no VARCHAR(50),
    password TEXT NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'Resident',
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    is_suspended TINYINT(1) NOT NULL DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS barangays (
    barangay_id INT AUTO_INCREMENT PRIMARY KEY,
    barangay_name VARCHAR(255) NOT NULL UNIQUE,
    district_or_area VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 6) NOT NULL,
    longitude DECIMAL(10, 6) NOT NULL,
    flood_risk_level VARCHAR(50) NOT NULL DEFAULT 'Moderate',
    past_years_affected_count INT NOT NULL DEFAULT 0,
    past_years_notes VARCHAR(255) NULL,
    added_by VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS incident_reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    barangay_id INT NOT NULL,
    street_landmark VARCHAR(255) NOT NULL,
    incident_type VARCHAR(100) NOT NULL,
    severity_level VARCHAR(50) NOT NULL,
    passability_status VARCHAR(80) NOT NULL,
    affected_residents INT NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    photo_name VARCHAR(255) NULL,
    current_status VARCHAR(50) NOT NULL DEFAULT 'Unverified',
    is_done TINYINT(1) NOT NULL DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    added_by VARCHAR(255),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_updated_by VARCHAR(255),
    FOREIGN KEY (reporter_id) REFERENCES users(user_id),
    FOREIGN KEY (barangay_id) REFERENCES barangays(barangay_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS status_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    updated_by INT NOT NULL,
    previous_status VARCHAR(50),
    new_status VARCHAR(50) NOT NULL,
    remarks TEXT NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES incident_reports(report_id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    report_id INT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activity_logs (
    activity_log_id INT AUTO_INCREMENT PRIMARY KEY,
    operation VARCHAR(50) NOT NULL,
    target_type VARCHAR(50) NOT NULL,
    target_id INT,
    details TEXT NOT NULL,
    username VARCHAR(255) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;