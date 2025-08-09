<?php
// Required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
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

// Make sure data is not empty
if(
    !empty($data->title) &&
    !empty($data->content)
) {
    // Set post property values
    $post->title = $data->title;
    $post->content = $data->content;

    // Create the post
    if($post->create()) {
        // Set response code - 201 created
        http_response_code(201);

        // Tell the user
        echo json_encode(array(
            "message" => "Post was created.",
            "id" => $post->id
        ));
    } else {
        // Set response code - 503 service unavailable
        http_response_code(503);

        // Tell the user
        echo json_encode(array("message" => "Unable to create post."));
    }
} else {
    // Set response code - 400 bad request
    http_response_code(400);

    // Tell the user
    echo json_encode(array("message" => "Unable to create post. Data is incomplete."));
}
?>