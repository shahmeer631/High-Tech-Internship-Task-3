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
    <title>Blog Post System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            padding-top: 2rem;
            padding-bottom: 2rem;
            background-color: #f8f9fa;
        }
        .blog-header {
            padding: 2rem 0;
            margin-bottom: 2rem;
            background-color: #fff;
            border-bottom: 1px solid #e9ecef;
        }
        .blog-post {
            margin-bottom: 2rem;
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            overflow: hidden;
        }
        .blog-post-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        .blog-post-body {
            padding: 1.5rem;
        }
        .blog-post-footer {
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pagination {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        .form-container {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .loading-spinner {
            display: flex;
            justify-content: center;
            padding: 2rem;
        }
        .btn-icon {
            display: inline-flex;
            align-items: center;
        }
        .btn-icon i {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="blog-header">
        <div class="container">
            <h1 class="display-4">Blog Post System</h1>
            <p class="lead">A simple blog system powered by a RESTful API</p>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-secondary btn-icon">
                    <i class="bi bi-file-text"></i> API Documentation
                </a>
                <a href="test.php" class="btn btn-outline-secondary btn-icon">
                    <i class="bi bi-check2-circle"></i> Run API Tests
                </a>
                <a href="setup.php" class="btn btn-outline-primary btn-icon">
                    <i class="bi bi-database"></i> Setup Database
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="mb-4">Blog Posts</h2>
                
                <div id="posts-container">
                    <div class="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                
                <div id="pagination" class="d-flex justify-content-center"></div>
            </div>
            
            <div class="col-md-4">
                <div class="form-container">
                    <h3 class="mb-3">Create New Post</h3>
                    <form id="create-post-form">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-icon">
                            <i class="bi bi-plus-circle"></i> Create Post
                        </button>
                    </form>
                </div>
                
                <div class="form-container">
                    <h3 class="mb-3">Edit Post</h3>
                    <form id="edit-post-form" style="display: none;">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3">
                            <label for="edit-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit-title" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-content" class="form-label">Content</label>
                            <textarea class="form-control" id="edit-content" rows="5" required></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-grow-1 btn-icon">
                                <i class="bi bi-check-circle"></i> Update
                            </button>
                            <button type="button" id="cancel-edit" class="btn btn-outline-secondary btn-icon">
                                <i class="bi bi-x-circle"></i> Cancel
                            </button>
                        </div>
                    </form>
                    <p id="edit-placeholder" class="text-center text-muted">
                        Select a post to edit
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toast-title">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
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
        const editPostForm = document.getElementById('edit-post-form');
        const editPlaceholder = document.getElementById('edit-placeholder');
        const cancelEditBtn = document.getElementById('cancel-edit');
        
        // Toast elements
        const toast = document.getElementById('toast');
        const toastTitle = document.getElementById('toast-title');
        const toastMessage = document.getElementById('toast-message');
        const bsToast = new bootstrap.Toast(toast);
        
        // Show notification
        function showNotification(title, message, type = 'success') {
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            toast.className = `toast ${type === 'success' ? 'text-bg-success' : 'text-bg-danger'}`;
            bsToast.show();
        }
        
        // Fetch posts with pagination
        async function fetchPosts(page = 1) {
            postsContainer.innerHTML = `
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
            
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
                    postsContainer.innerHTML = `
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle fs-4 mb-3 d-block"></i>
                            <p>No posts found. Create your first post!</p>
                        </div>
                    `;
                    paginationContainer.innerHTML = '';
                }
            } catch (error) {
                console.error('Error fetching posts:', error);
                postsContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle fs-4 mb-3 d-block text-center"></i>
                        <p>Error loading posts: ${error.message}</p>
                    </div>
                `;
            }
        }
        
        // Display posts in the container
        function displayPosts(posts) {
            postsContainer.innerHTML = '';
            
            posts.forEach(post => {
                const postElement = document.createElement('div');
                postElement.className = 'blog-post';
                postElement.innerHTML = `
                    <div class="blog-post-header">
                        <h3>${post.title}</h3>
                    </div>
                    <div class="blog-post-body">
                        <p>${post.content}</p>
                    </div>
                    <div class="blog-post-footer">
                        <small class="text-muted">Created: ${new Date(post.created_at).toLocaleString()}</small>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="${post.id}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${post.id}">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                `;
                postsContainer.appendChild(postElement);
                
                // Add event listeners for buttons
                const editBtn = postElement.querySelector('.edit-btn');
                const deleteBtn = postElement.querySelector('.delete-btn');
                
                editBtn.addEventListener('click', () => loadPostForEdit(post.id));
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
        
        // Load post for editing
        async function loadPostForEdit(id) {
            try {
                const response = await fetch(`${apiBaseUrl}api/posts/read_one.php?id=${id}`, {
                    headers: {
                        'Authorization': `Bearer ${apiKey}`
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const post = await response.json();
                
                // Populate edit form
                document.getElementById('edit-id').value = post.id;
                document.getElementById('edit-title').value = post.title;
                document.getElementById('edit-content').value = post.content;
                
                // Show edit form, hide placeholder
                editPostForm.style.display = 'block';
                editPlaceholder.style.display = 'none';
            } catch (error) {
                console.error('Error loading post for edit:', error);
                showNotification('Error', `Could not load post: ${error.message}`, 'error');
            }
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
                showNotification('Success', data.message);
                
                // Refresh posts list
                fetchPosts(1);
                
                // Clear form
                document.getElementById('title').value = '';
                document.getElementById('content').value = '';
            } catch (error) {
                console.error('Error creating post:', error);
                showNotification('Error', `Could not create post: ${error.message}`, 'error');
            }
        }
        
        // Update a post
        async function updatePost(id, title, content) {
            try {
                const response = await fetch(`${apiBaseUrl}api/posts/update.php`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${apiKey}`
                    },
                    body: JSON.stringify({ id, title, content })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                showNotification('Success', data.message);
                
                // Refresh posts list
                fetchPosts(currentPage);
                
                // Reset edit form
                resetEditForm();
            } catch (error) {
                console.error('Error updating post:', error);
                showNotification('Error', `Could not update post: ${error.message}`, 'error');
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
                showNotification('Success', data.message);
                
                // Refresh posts list
                fetchPosts(currentPage);
                
                // Reset edit form if the deleted post was being edited
                if (document.getElementById('edit-id').value == id) {
                    resetEditForm();
                }
            } catch (error) {
                console.error('Error deleting post:', error);
                showNotification('Error', `Could not delete post: ${error.message}`, 'error');
            }
        }
        
        // Reset edit form
        function resetEditForm() {
            editPostForm.style.display = 'none';
            editPlaceholder.style.display = 'block';
            document.getElementById('edit-id').value = '';
            document.getElementById('edit-title').value = '';
            document.getElementById('edit-content').value = '';
        }
        
        // Event listener for create post form
        createPostForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;
            createPost(title, content);
        });
        
        // Event listener for edit post form
        editPostForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('edit-id').value;
            const title = document.getElementById('edit-title').value;
            const content = document.getElementById('edit-content').value;
            updatePost(id, title, content);
        });
        
        // Event listener for cancel edit button
        cancelEditBtn.addEventListener('click', resetEditForm);
        
        // Load posts when page loads
        document.addEventListener('DOMContentLoaded', () => {
            fetchPosts();
        });
    </script>
</body>
</html>