# Blog Post RESTful API

A simple RESTful API for a blog post system built with core PHP and MySQL. This API performs CRUD (Create, Read, Update, Delete) operations on blog posts stored in a MySQL database.

## Features

- RESTful API architecture
- CRUD operations for blog posts
- Token-based authentication
- Pagination for listing posts
- Proper HTTP response codes
- SQL injection prevention with prepared statements
- Simple HTML front-end to consume the API

## Tech Stack

- Core PHP (no frameworks)
- MySQL
- HTML/CSS/JavaScript (for front-end)
- Bootstrap 5 (for styling)

## Installation

### Prerequisites

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache/Nginx web server
- XAMPP/WAMP/MAMP/Laragon (recommended for local development)

### Setup Instructions

1. Clone or download this repository to your web server's document root (e.g., `htdocs` for XAMPP).

2. Set up the database using one of these methods:
   
   **Option 1: Automatic Setup (Recommended)**
   - Navigate to `http://localhost/High Tech Internship Task 3/setup.php` in your browser
   - The script will automatically create the database, tables, and sample data
   
   **Option 2: Manual Setup**
   - Open your MySQL client (e.g., phpMyAdmin)
   - Create a new database named `blog_api`
   - Import the `database.sql` file

3. Configure the database connection (if needed):
   - Open `config/database.php`
   - Update the database credentials if needed (default: host=localhost, username=root, password='')

4. Configure the API key (if needed):
   - Open `auth/Auth.php`
   - Change the `$api_key` value to your preferred API key

5. Access the API:
   - API Documentation: `http://localhost/High Tech Internship Task 3/`
   - Frontend Interface: `http://localhost/High Tech Internship Task 3/frontend.php`
   - API Tests: `http://localhost/High Tech Internship Task 3/test.php`

## API Endpoints

### Authentication

All API endpoints require authentication using a Bearer token in the Authorization header.

Example: `Authorization: Bearer your_secret_api_key_here`

### Available Endpoints

#### GET /api/posts/read.php

Retrieve all blog posts with pagination.

**Parameters:**
- `page` - Page number (default: 1)
- `limit` - Number of posts per page (default: 5, max: 100)

**Example Response:**
```json
{
    "records": [
        {
            "id": "1",
            "title": "First Blog Post",
            "content": "This is the content of the first blog post.",
            "created_at": "2023-01-01 12:00:00"
        },
        ...
    ],
    "pagination": {
        "total_posts": 10,
        "total_pages": 2,
        "current_page": 1,
        "limit": 5
    }
}
```

#### GET /api/posts/read_one.php?id=1

Retrieve a specific blog post by ID.

**Parameters:**
- `id` - Post ID (required)

**Example Response:**
```json
{
    "id": "1",
    "title": "First Blog Post",
    "content": "This is the content of the first blog post.",
    "created_at": "2023-01-01 12:00:00"
}
```

#### POST /api/posts/create.php

Create a new blog post.

**Request Body:**
```json
{
    "title": "New Blog Post",
    "content": "This is the content of the new blog post."
}
```

**Example Response:**
```json
{
    "message": "Post was created.",
    "id": "4"
}
```

#### PUT /api/posts/update.php

Update an existing post.

**Request Body:**
```json
{
    "id": "1",
    "title": "Updated Blog Post",
    "content": "This is the updated content of the blog post."
}
```

**Example Response:**
```json
{
    "message": "Post was updated."
}
```

#### DELETE /api/posts/delete.php

Delete a blog post.

**Request Body:**
```json
{
    "id": "1"
}
```

**Example Response:**
```json
{
    "message": "Post was deleted."
}
```

## Testing with Postman

1. Open Postman
2. Create a new request for each endpoint
3. Set the appropriate HTTP method (GET, POST, PUT, DELETE)
4. Add the Authorization header: `Authorization: Bearer your_secret_api_key_here`
5. For POST, PUT, and DELETE requests, set the body to raw JSON format
6. Send the request and check the response

## Security Features

- Token-based authentication for all endpoints
- Prepared statements to prevent SQL injection
- Input data sanitization
- Proper HTTP response codes

## Front-end Interface

A simple HTML front-end is included to demonstrate the API functionality. It allows you to:

- View all blog posts with pagination
- Create new blog posts
- Delete existing blog posts

Access the front-end by navigating to `http://localhost/High Tech Internship Task 3/`

## License

This project is open-source and available for educational purposes."# High-Tech-Internship-Task-3" 
