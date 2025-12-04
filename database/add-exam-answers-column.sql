-- Add answers column to exam_attempts table
-- Run this to enable detailed result viewing

USE aditi_yoga;

-- Add answers column to store user responses as JSON
ALTER TABLE exam_attempts ADD COLUMN answers TEXT AFTER time_taken;

SELECT 'Answers column added to exam_attempts table successfully!' as Status;
