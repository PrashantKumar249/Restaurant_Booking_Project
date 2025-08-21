<?php
header('Content-Type: application/json');
require __DIR__ . '/../vendor/autoload.php';
include '../inc/db.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "prashant";
$headers = apache_request_headers();

if (!isset($headers['Authorization'])) {
    echo json_encode(["status" => "error", "message" => "Token not provided"]);
    exit;
}

$authHeader = $headers['Authorization'];
list($jwt) = sscanf($authHeader, 'Bearer %s');

if ($jwt) {
    try {
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        echo json_encode([
            "status" => "success",
            "user" => $decoded->data
        ]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Invalid or expired token"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Token missing"]);
}
