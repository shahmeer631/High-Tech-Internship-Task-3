<?php
// Required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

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

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty and ID is set
if(
    !empty($data->id) &&
    !empty($data->title) &&
    !empty($data->content)
) {
    // Set post property values
    $post->id = $data->id;
    $post->title = $data->title;
    $post->content = $data->content;

    // Check if post exists
    if($post->readOne()) {
        // Update the post
        if($post->update()) {
            // Set response code - 200 ok
            http_response_code(200);

            // Tell the user
            echo json_encode(array("message" => "Post was updated."));
        } else {
            // Set response code - 503 service unavailable
            http_response_code(503);

            // Tell the user
            echo json_encode(array("message" => "Unable to update post."));
        }
    } else {
        // Set response code - 404 Not found
        http_response_code(404);

        // Tell the user
        echo json_encode(array("message" => "Post not found."));
    }
} else {
    // Set response code - 400 bad request
    http_response_code(400);

    // Tell the user
    echo json_encode(array("message" => "Unable to update post. Data is incomplete."));
}
?>