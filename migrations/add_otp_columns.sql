-- Add OTP verification columns to users table
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS is_verified TINYINT(1) DEFAULT 0,
ADD COLUMN IF NOT EXISTS otp VARCHAR(10) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS otp_expires_at DATETIME DEFAULT NULL;

-- Verify the changes
SHOW COLUMNS FROM users LIKE 'is_verified';
SHOW COLUMNS FROM users LIKE 'otp';
SHOW COLUMNS FROM users LIKE 'otp_expires_at';
