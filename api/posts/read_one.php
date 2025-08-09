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

// Get ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : die();

// Set ID property of post to be read
$post->id = $id;

// Read the details of post
$exists = $post->readOne();

if($exists) {
    // Create array
    $post_arr = array(
        "id" => $post->id,
        "title" => $post->title,
        "content" => $post->content,
        "created_at" => $post->created_at
    );

    // Set response code - 200 OK
    http_response_code(200);

    // Make it json format
    echo json_encode($post_arr);
} else {
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user post does not exist
    echo json_encode(array("message" => "Post does not exist."));
}
?>