<?php
// Required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/Post.php';
include_once '../../auth/Auth.php';

// Instantiate auth object
$auth = new Auth();

// Validate API token
if(!$auth->validateToken()) {
    // Set response code - 401 Unauthorized
    http_response_code(401);
    
    // Tell the user access denied
    echo json_encode(array("message" => "Access denied. Token is required or invalid."));
    exit();
}

// Instantiate database and post object
$database = new Database();
$db = $database->getConnection();

// Initialize post object
$post = new Post($db);

// Get page number from URL parameter
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;

// Validate page and limit
if($page < 1) $page = 1;
if($limit < 1 || $limit > 100) $limit = 5;

// Read posts
$stmt = $post->readAll($page, $limit);
$num = $stmt->rowCount();

// Get total posts count for pagination
$total_posts = $post->getTotal();
$total_pages = ceil($total_posts / $limit);

// Check if more than 0 record found
if($num > 0) {
    // Posts array
    $posts_arr = array();
    $posts_arr["records"] = array();
    $posts_arr["pagination"] = array(
        "total_posts" => $total_posts,
        "total_pages" => $total_pages,
        "current_page" => $page,
        "limit" => $limit
    );

    // Retrieve table contents
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Extract row
        extract($row);

        $post_item = array(
            "id" => $id,
            "title" => $title,
            "content" => $content,
            "created_at" => $created_at
        );

        array_push($posts_arr["records"], $post_item);
    }

    // Set response code - 200 OK
    http_response_code(200);

    // Show posts data in JSON format
    echo json_encode($posts_arr);
} else {
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user no posts found
    echo json_encode(array("message" => "No posts found."));
}
?>