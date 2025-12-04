-- Drop blog-related tables from the database

USE aditi_yoga;

-- Drop blog comments table first (due to foreign key)
DROP TABLE IF EXISTS blog_comments;

-- Drop blog posts table
DROP TABLE IF EXISTS blog_posts;

SELECT 'Blog tables dropped successfully!' as Status;
