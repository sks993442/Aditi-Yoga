-- Aditi Yoga Learning Platform Database Schema
-- Run this file in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS aditi_yoga CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aditi_yoga;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    profile_pic VARCHAR(255) DEFAULT 'default-avatar.png',
    role ENUM('student', 'teacher', 'admin', 'super_admin') DEFAULT 'student',
    user_type ENUM('beginner', 'practitioner', 'teacher', 'therapy') DEFAULT 'beginner',
    status ENUM('active', 'blocked', 'pending') DEFAULT 'active',
    email_verified TINYINT(1) DEFAULT 0,
    reset_token VARCHAR(255),
    reset_token_expiry DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    parent_id INT DEFAULT NULL,
    icon VARCHAR(255),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Courses/Products
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    category_id INT,
    instructor_id INT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    discount_price DECIMAL(10, 2),
    currency VARCHAR(10) DEFAULT 'INR',
    duration VARCHAR(100),
    level ENUM('beginner', 'intermediate', 'advanced', 'all') DEFAULT 'all',
    language ENUM('english', 'hindi', 'both') DEFAULT 'english',
    thumbnail VARCHAR(255),
    preview_video VARCHAR(255),
    file_path VARCHAR(255),
    download_limit INT DEFAULT 3,
    download_expiry_days INT DEFAULT 365,
    total_lessons INT DEFAULT 0,
    views INT DEFAULT 0,
    enrollments INT DEFAULT 0,
    rating DECIMAL(3, 2) DEFAULT 0.00,
    status ENUM('active', 'inactive', 'draft', 'pending') DEFAULT 'draft',
    featured TINYINT(1) DEFAULT 0,
    is_free TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    discount_amount DECIMAL(10, 2) DEFAULT 0.00,
    tax_amount DECIMAL(10, 2) DEFAULT 0.00,
    final_amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'INR',
    coupon_code VARCHAR(50),
    payment_method ENUM('razorpay', 'stripe', 'paypal') DEFAULT 'razorpay',
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    billing_name VARCHAR(255),
    billing_email VARCHAR(255),
    billing_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Order Items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    course_id INT NOT NULL,
    course_title VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT DEFAULT 1
) ENGINE=InnoDB;

-- Enrollments
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    order_id INT,
    progress DECIMAL(5, 2) DEFAULT 0.00,
    completed_lessons INT DEFAULT 0,
    certificate_issued TINYINT(1) DEFAULT 0,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (user_id, course_id)
) ENGINE=InnoDB;

-- Downloads Tracking
CREATE TABLE downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    download_count INT DEFAULT 0,
    max_downloads INT DEFAULT 3,
    expiry_date DATE,
    last_downloaded_at DATETIME
) ENGINE=InnoDB;

-- Coupons
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    description VARCHAR(255),
    discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10, 2) NOT NULL,
    min_purchase_amount DECIMAL(10, 2) DEFAULT 0.00,
    usage_limit INT,
    used_count INT DEFAULT 0,
    valid_from DATETIME,
    valid_until DATETIME,
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Asanas
CREATE TABLE asanas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_english VARCHAR(255) NOT NULL,
    name_sanskrit VARCHAR(255),
    name_hindi VARCHAR(255),
    slug VARCHAR(255) UNIQUE NOT NULL,
    category VARCHAR(100),
    level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    description TEXT,
    benefits TEXT,
    contraindications TEXT,
    instructions TEXT,
    image_url VARCHAR(255),
    video_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Pranayama
CREATE TABLE pranayama (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_english VARCHAR(255) NOT NULL,
    name_sanskrit VARCHAR(255),
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    benefits TEXT,
    instructions TEXT,
    audio_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Meditation
CREATE TABLE meditation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    script TEXT,
    duration_minutes INT,
    audio_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Exam Papers
CREATE TABLE exam_papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    exam_type ENUM('YCB', 'UGC-NET', 'NIOS', 'University', 'Other') NOT NULL,
    year INT,
    duration_minutes INT,
    total_marks INT,
    paper_file VARCHAR(255),
    solution_file VARCHAR(255),
    is_mock_test TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Exam Questions
CREATE TABLE exam_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_paper_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('mcq', 'true_false', 'short_answer') DEFAULT 'mcq',
    option_a TEXT,
    option_b TEXT,
    option_c TEXT,
    option_d TEXT,
    correct_answer VARCHAR(255),
    explanation TEXT,
    marks INT DEFAULT 1
) ENGINE=InnoDB;

-- Exam Attempts
CREATE TABLE exam_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    exam_paper_id INT NOT NULL,
    score DECIMAL(5, 2),
    percentage DECIMAL(5, 2),
    time_taken_minutes INT,
    answers TEXT,
    status ENUM('in_progress', 'completed') DEFAULT 'in_progress',
    started_at DATETIME,
    completed_at DATETIME
) ENGINE=InnoDB;

-- Therapy Conditions
CREATE TABLE therapy_conditions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    symptoms TEXT,
    yoga_benefits TEXT,
    contraindications TEXT,
    recommended_practices TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Resources
CREATE TABLE resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    resource_type ENUM('pdf', 'video', 'article') DEFAULT 'pdf',
    file_path VARCHAR(255),
    is_premium TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- Events
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    event_type ENUM('workshop', 'retreat', 'festival', 'webinar') DEFAULT 'workshop',
    start_date DATETIME,
    end_date DATETIME,
    location VARCHAR(255),
    price DECIMAL(10, 2) DEFAULT 0.00,
    max_participants INT,
    status ENUM('upcoming', 'ongoing', 'completed') DEFAULT 'upcoming'
) ENGINE=InnoDB;

-- Forum Topics
CREATE TABLE forum_topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    content TEXT,
    views INT DEFAULT 0,
    replies_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contact Submissions
CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('new', 'resolved') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Site Settings
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role, status) VALUES 
('Admin', 'admin@aditiyoga.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active');

-- Insert default categories
INSERT INTO categories (name, slug, description, status) VALUES
('Foundation Courses', 'foundation-courses', 'Basic yoga foundation programs', 'active'),
('Teacher Training', 'teacher-training', 'Yoga teacher certification programs', 'active'),
('Therapy Programs', 'therapy-programs', 'Therapeutic yoga courses', 'active'),
('Exam Preparation', 'exam-preparation', 'YCB, UGC-NET, NIOS exam prep', 'active'),
('Practitioner Level', 'practitioner-level', 'Advanced practitioner courses', 'active');

-- Insert default site settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'Aditi Yoga'),
('site_email', 'info@aditiyoga.com'),
('currency', 'INR'),
('tax_percentage', '18'),
('razorpay_active', '1'),
('stripe_active', '0'),
('paypal_active', '0');
