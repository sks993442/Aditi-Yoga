-- Add Missing Tables for Aditi Yoga Platform
-- Run this in phpMyAdmin to add practice library, exam vault, therapy hub, and blog tables

USE aditi_yoga;

-- Drop existing tables if they exist with wrong structure
DROP TABLE IF EXISTS exam_attempts;
DROP TABLE IF EXISTS exam_questions;
DROP TABLE IF EXISTS exam_vault;
DROP TABLE IF EXISTS blog_comments;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS therapy_hub;
DROP TABLE IF EXISTS practice_library;
DROP TABLE IF EXISTS settings;

-- Practice Library Table
CREATE TABLE IF NOT EXISTS practice_library (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    sanskrit_name VARCHAR(255),
    type ENUM('asana', 'pranayama', 'meditation', 'sequence') NOT NULL,
    description TEXT,
    benefits TEXT,
    contraindications TEXT,
    instructions TEXT,
    level ENUM('beginner', 'intermediate', 'advanced', 'all') DEFAULT 'beginner',
    duration INT DEFAULT 0 COMMENT 'Duration in minutes',
    image VARCHAR(255),
    video_url VARCHAR(255),
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Exam Vault Table
CREATE TABLE IF NOT EXISTS exam_vault (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    exam_type ENUM('yttc-200', 'yttc-300', 'yttc-500', 'therapy', 'other') NOT NULL,
    type ENUM('previous', 'mock') NOT NULL COMMENT 'Previous paper or Mock test',
    year INT,
    description TEXT,
    duration INT DEFAULT 0 COMMENT 'Duration in minutes',
    total_marks INT DEFAULT 100,
    file_path VARCHAR(255),
    download_count INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Exam Questions Table (for online tests)
CREATE TABLE IF NOT EXISTS exam_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_paper_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('mcq', 'true_false', 'short_answer', 'essay') DEFAULT 'mcq',
    option_a VARCHAR(500),
    option_b VARCHAR(500),
    option_c VARCHAR(500),
    option_d VARCHAR(500),
    correct_answer VARCHAR(500),
    marks INT DEFAULT 1,
    explanation TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_paper_id) REFERENCES exam_papers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Student Exam Attempts Table
CREATE TABLE IF NOT EXISTS exam_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_paper_id INT NOT NULL,
    user_id INT NOT NULL,
    score DECIMAL(5,2),
    total_marks INT,
    percentage DECIMAL(5,2),
    time_taken INT COMMENT 'Time in minutes',
    status ENUM('in_progress', 'completed', 'abandoned') DEFAULT 'in_progress',
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (exam_paper_id) REFERENCES exam_papers(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Therapy Hub Table
CREATE TABLE IF NOT EXISTS therapy_hub (
    id INT AUTO_INCREMENT PRIMARY KEY,
    condition_name VARCHAR(255) NOT NULL,
    category ENUM('physical', 'mental', 'chronic', 'lifestyle') NOT NULL,
    description TEXT,
    symptoms TEXT,
    yoga_protocol TEXT,
    recommended_asanas TEXT,
    recommended_pranayama TEXT,
    precautions TEXT,
    duration VARCHAR(100) COMMENT 'Recommended duration in weeks',
    difficulty_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    image VARCHAR(255),
    video_url VARCHAR(255),
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Settings Table (if not exists)
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert some default practice library items
INSERT INTO practice_library (title, sanskrit_name, type, description, level, duration) VALUES
('Mountain Pose', 'Tadasana', 'asana', 'Foundation standing pose that improves posture and balance', 'beginner', 5),
('Downward Facing Dog', 'Adho Mukha Svanasana', 'asana', 'Energizing pose that stretches the entire body', 'beginner', 10),
('Alternate Nostril Breathing', 'Nadi Shodhana', 'pranayama', 'Balancing breath technique that calms the mind', 'beginner', 10),
('Breath Awareness', 'Anapanasati', 'meditation', 'Simple meditation focusing on natural breath', 'beginner', 15),
('Sun Salutation', 'Surya Namaskar', 'sequence', 'Complete sequence of 12 poses', 'intermediate', 20);

-- Insert some default therapy protocols
INSERT INTO therapy_hub (condition_name, category, description, difficulty_level, duration) VALUES
('Back Pain Relief', 'physical', 'Gentle yoga protocol for chronic back pain management', 'beginner', '4-6 weeks'),
('Stress & Anxiety', 'mental', 'Calming practices to reduce stress and anxiety', 'beginner', '2-4 weeks'),
('Diabetes Management', 'chronic', 'Yoga practices to help manage blood sugar levels', 'intermediate', '8-12 weeks'),
('Better Sleep', 'lifestyle', 'Evening routine for improved sleep quality', 'beginner', '2-3 weeks');

-- Insert some default exam vault items
INSERT INTO exam_vault (title, exam_type, type, year, description, duration, total_marks) VALUES
('YTTC 200 Hour - Sample Paper 1', 'yttc-200', 'mock', 2024, 'Comprehensive mock test for 200-hour certification', 180, 100),
('YTTC 200 Hour - 2023 Paper', 'yttc-200', 'previous', 2023, 'Previous year question paper', 180, 100),
('Yoga Therapy Basics - Mock Test', 'therapy', 'mock', 2024, 'Basic yoga therapy assessment', 120, 50);

SELECT 'All missing tables created successfully!' as Status;
