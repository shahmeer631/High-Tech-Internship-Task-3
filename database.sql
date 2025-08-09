-- Create database for blog posts
CREATE DATABASE IF NOT EXISTS blog_api;

-- Use the blog_api database
USE blog_api;

-- Create table for blog posts
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert some sample data
INSERT INTO posts (title, content) VALUES
('First Blog Post', 'This is the content of the first blog post.'),
('Second Blog Post', 'This is the content of the second blog post.'),
('Third Blog Post', 'This is the content of the third blog post.');