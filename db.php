<?php
// Database connection settings for XAMPP.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'emi_system_db');

function send_json($success, $message = '', $data = null, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    send_json(false, 'Database connection failed: ' . $conn->connect_error, null, 500);
}

$conn->set_charset('utf8mb4');
