<?php
// Enable CORS for your frontend
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Your API logic here
$user_id = $_GET['user_id'] ?? 1;

// Example response
$response = [
    'user_id' => $user_id,
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'status' => 'active',
    'message' => 'API is working on Render!'
];

echo json_encode($response);
?>
