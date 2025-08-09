<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$db_name = "blog_api";

// Connect to MySQL server
try {
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Database Setup</h2>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS $db_name";
    $conn->exec($sql);
    echo "<p>Database '$db_name' created successfully</p>";
    
    // Select the database
    $conn->exec("USE $db_name");
    
    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "<p>Table 'posts' created successfully</p>";
    
    // Check if there are any posts
    $stmt = $conn->query("SELECT COUNT(*) as count FROM posts");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($row['count'] == 0) {
        // Insert sample data
        $sql = "INSERT INTO posts (title, content) VALUES
            ('First Blog Post', 'This is the content of the first blog post.'),
            ('Second Blog Post', 'This is the content of the second blog post.'),
            ('Third Blog Post', 'This is the content of the third blog post.')";
        $conn->exec($sql);
        echo "<p>Sample data inserted successfully</p>";
    } else {
        echo "<p>Sample data already exists</p>";
    }
    
    echo "<p>Database setup completed successfully!</p>";
    echo "<p><a href='index.php'>Go to API Documentation</a> | <a href='frontend.php'>Go to Frontend</a></p>";
    
} catch(PDOException $e) {
    echo "<h2>Error</h2>";
    echo "<p>Database setup failed: " . $e->getMessage() . "</p>";
}

// Close connection
$conn = null;
?>