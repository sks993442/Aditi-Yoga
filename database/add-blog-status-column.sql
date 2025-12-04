-- Fix blog_posts table by adding missing columns

USE aditi_yoga;

-- Add status column
ALTER TABLE blog_posts ADD COLUMN status ENUM('draft', 'published') DEFAULT 'draft' AFTER category;

-- Add created_at column
ALTER TABLE blog_posts ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER published_at;

-- Update existing posts to have status 'published' if published_at is set
UPDATE blog_posts SET status = 'published' WHERE published_at IS NOT NULL;

SELECT 'Blog posts table fixed successfully!' as Status;
