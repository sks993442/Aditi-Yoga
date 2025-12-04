-- Visitor Tracking Tables for Aditi Yoga Platform
-- Run this in phpMyAdmin to add visitor tracking functionality

USE aditi_yoga;

-- Visitors Table
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    page_url VARCHAR(500) NOT NULL,
    referrer VARCHAR(500),
    session_id VARCHAR(255),
    is_unique TINYINT(1) DEFAULT 0,
    browser VARCHAR(100),
    os VARCHAR(100),
    device_type ENUM('desktop', 'mobile', 'tablet') DEFAULT 'desktop',
    visit_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_date (ip_address, visit_date),
    INDEX idx_date (visit_date),
    INDEX idx_page (page_url)
) ENGINE=InnoDB;

-- Visitor Stats Table (Daily aggregates)
CREATE TABLE IF NOT EXISTS visitor_stats (
    date DATE PRIMARY KEY,
    total_visits INT DEFAULT 0,
    unique_visitors INT DEFAULT 0,
    page_views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert a message
SELECT 'Visitor tracking tables created successfully!' as Status;
