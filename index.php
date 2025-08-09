<?php
// Include auth file
include_once 'auth/Auth.php';

// Instantiate auth object to get API key
$auth = new Auth();
$api_key = $auth->getApiKey();

// Base URL for API endpoints
$base_url = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$base_url .= "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

// Normalize URL
$base_url = rtrim($base_url, '/') . '/';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog API - Documentation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        .endpoint {
            margin-bottom: 2rem;
            padding: 1rem;
            border-radius: 0.25rem;
            background-color: #f8f9fa;
        }
        .method {
            font-weight: bold;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            display: inline-block;
            margin-right: 0.5rem;
        }
        .get { background-color: #d1ecf1; color: #0c5460; }
        .post { background-color: #d4edda; color: #155724; }
        .put { background-color: #fff3cd; color: #856404; }
        .delete { background-color: #f8d7da; color: #721c24; }
        pre {
            background-color: #f1f1f1;
            padding: 1rem;
            border-radius: 0.25rem;
            overflow-x: auto;
        }
        .api-key {
            font-family: monospace;
            background-color: #f1f1f1;
            padding: 0.5rem;
            border-radius: 0.25rem;
        }
        #posts-container {
            margin-top: 2rem;
        }
        .post-card {
            margin-bottom: 1rem;
        }
        .pagination {
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Blog API Documentation</h1>
        
        <div class="mb-4">
            <nav class="nav nav-pills">
                <a class="nav-link active" href="index.php">API Documentation</a>
                <a class="nav-link" href="frontend.php">Frontend Interface</a>
                <a class="nav-link" href="test.php">Run API Tests</a>
                <a class="nav-link" href="setup.php">Setup Database</a>
            </nav>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="alert alert-info">
                    <h4>Authentication</h4>
                    <p>All API endpoints require authentication using a Bearer token in the Authorization header.</p>
                    <p>Your API Key: <span class="api-key"><?php echo $api_key; ?></span></p>
                    <p>Example: <code>Authorization: Bearer <?php echo $api_key; ?></code></p>
                </div>

                <h2 class="mt-4 mb-3">API Endpoints</h2>

                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="url"><?php echo $base_url; ?>api/posts/read.php</span>
                    <p class="mt-2">Retrieve all blog posts with pagination</p>
                    <p><strong>Parameters:</strong></p>
                    <ul>
                        <li><code>page</code> - Page number (default: 1)</li>
                        <li><code>limit</code> - Number of posts per page (default: 5, max: 100)</li>
                    </ul>
                    <p><strong>Example Response:</strong></p>
                    <pre>{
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
}</pre>
                </div>

                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="url"><?php echo $base_url; ?>api/posts/read_one.php?id=1</span>
                    <p class="mt-2">Retrieve a specific blog post by ID</p>
                    <p><strong>Parameters:</strong></p>
                    <ul>
                        <li><code>id</code> - Post ID (required)</li>
                    </ul>
                    <p><strong>Example Response:</strong></p>
                    <pre>{
    "id": "1",
    "title": "First Blog Post",
    "content": "This is the content of the first blog post.",
    "created_at": "2023-01-01 12:00:00"
}</pre>
                </div>

                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="url"><?php echo $base_url; ?>api/posts/create.php</span>
                    <p class="mt-2">Create a new blog post</p>
                    <p><strong>Request Body:</strong></p>
                    <pre>{
    "title": "New Blog Post",
    "content": "This is the content of the new blog post."
}</pre>
                    <p><strong>Example Response:</strong></p>
                    <pre>{
    "message": "Post was created.",
    "id": "4"
}</pre>
                </div>

                <div class="endpoint">
                    <span class="method put">PUT</span>
                    <span class="url"><?php echo $base_url; ?>api/posts/update.php</span>
                    <p class="mt-2">Update an existing post</p>
                    <p><strong>Request Body:</strong></p>
                    <pre>{
    "id": "1",
    "title": "Updated Blog Post",
    "content": "This is the updated content of the blog post."
}</pre>
                    <p><strong>Example Response:</strong></p>
                    <pre>{
    "message": "Post was updated."
}</pre>
                </div>

                <div class="endpoint">
                    <span class="method delete">DELETE</span>
                    <span class="url"><?php echo $base_url; ?>api/posts/delete.php</span>
                    <p class="mt-2">Delete a blog post</p>
                    <p><strong>Request Body:</strong></p>
                    <pre>{
    "id": "1"
}</pre>
                    <p><strong>Example Response:</strong></p>
                    <pre>{
    "message": "Post was deleted."
}</pre>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3>Blog Posts</h3>
                    </div>
                    <div class="card-body">
                        <div id="posts-container">
                            <p class="text-center">Loading posts...</p>
                        </div>
                        <div id="pagination" class="d-flex justify-content-center"></div>
                        
                        <hr>
                        
                        <h4 class="mt-3">Create New Post</h4>
                        <form id="create-post-form">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Create Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // API configuration
        const apiBaseUrl = '<?php echo $base_url; ?>';
        const apiKey = '<?php echo $api_key; ?>';
        let currentPage = 1;
        let totalPages = 1;
        
        // DOM elements
        const postsContainer = document.getElementById('posts-container');
        const paginationContainer = document.getElementById('pagination');
        const createPostForm = document.getElementById('create-post-form');
        
        // Fetch posts with pagination
        async function fetchPosts(page = 1) {
            try {
                const response = await fetch(`${apiBaseUrl}api/posts/read.php?page=${page}`, {
                    headers: {
                        'Authorization': `Bearer ${apiKey}`
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.records && data.records.length > 0) {
                    // Update pagination info
                    currentPage = data.pagination.current_page;
                    totalPages = data.pagination.total_pages;
                    
                    // Display posts
                    displayPosts(data.records);
                    
                    // Update pagination controls
                    displayPagination();
                } else {
                    postsContainer.innerHTML = '<p class="text-center">No posts found.</p>';
                    paginationContainer.innerHTML = '';
                }
            } catch (error) {
                console.error('Error fetching posts:', error);
                postsContainer.innerHTML = `<p class="text-center text-danger">Error loading posts: ${error.message}</p>`;
            }
        }
        
        // Display posts in the container
        function displayPosts(posts) {
            postsContainer.innerHTML = '';
            
            posts.forEach(post => {
                const postCard = document.createElement('div');
                postCard.className = 'post-card card mb-3';
                postCard.innerHTML = `
                    <div class="card-body">
                        <h5 class="card-title">${post.title}</h5>
                        <p class="card-text">${post.content.substring(0, 100)}${post.content.length > 100 ? '...' : ''}</p>
                        <p class="card-text"><small class="text-muted">Created: ${new Date(post.created_at).toLocaleString()}</small></p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${post.id}">Delete</button>
                        </div>
                    </div>
                `;
                postsContainer.appendChild(postCard);
                
                // Add event listener for delete button
                const deleteBtn = postCard.querySelector('.delete-btn');
                deleteBtn.addEventListener('click', () => deletePost(post.id));
            });
        }
        
        // Display pagination controls
        function displayPagination() {
            paginationContainer.innerHTML = '';
            
            if (totalPages <= 1) return;
            
            const pagination = document.createElement('nav');
            pagination.innerHTML = `
                <ul class="pagination">
                    <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage - 1}">&laquo;</a>
                    </li>
                    ${generatePageLinks()}
                    <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage + 1}">&raquo;</a>
                    </li>
                </ul>
            `;
            paginationContainer.appendChild(pagination);
            
            // Add event listeners to pagination links
            const pageLinks = pagination.querySelectorAll('.page-link');
            pageLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = parseInt(e.target.dataset.page);
                    if (page >= 1 && page <= totalPages) {
                        fetchPosts(page);
                    }
                });
            });
        }
        
        // Generate page links for pagination
        function generatePageLinks() {
            let links = '';
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
            
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }
            
            for (let i = startPage; i <= endPage; i++) {
                links += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }
            
            return links;
        }
        
        // Create a new post
        async function createPost(title, content) {
            try {
                const response = await fetch(`${apiBaseUrl}api/posts/create.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${apiKey}`
                    },
                    body: JSON.stringify({ title, content })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                alert(data.message);
                
                // Refresh posts list
                fetchPosts(1);
                
                // Clear form
                document.getElementById('title').value = '';
                document.getElementById('content').value = '';
            } catch (error) {
                console.error('Error creating post:', error);
                alert(`Error creating post: ${error.message}`);
            }
        }
        
        // Delete a post
        async function deletePost(id) {
            if (!confirm('Are you sure you want to delete this post?')) return;
            
            try {
                const response = await fetch(`${apiBaseUrl}api/posts/delete.php`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${apiKey}`
                    },
                    body: JSON.stringify({ id })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                alert(data.message);
                
                // Refresh posts list
                fetchPosts(currentPage);
            } catch (error) {
                console.error('Error deleting post:', error);
                alert(`Error deleting post: ${error.message}`);
            }
        }
        
        // Event listener for create post form
        createPostForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;
            createPost(title, content);
        });
        
        // Load posts when page loads
        document.addEventListener('DOMContentLoaded', () => {
            fetchPosts();
        });
    </script>
</body>
</html>