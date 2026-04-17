<?php
header("Content-Type: application/json");
require_once "config/database.php";
require_once "helpers/jwt_helper.php";

$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? "";

if (!str_starts_with($authHeader, "Bearer ")) {
    http_response_code(401);
    echo json_encode(["error" => "No token provided"]);
    exit;
}

$token = substr($authHeader, 7);

$db = getDB();
$stmt = $db->prepare("SELECT id FROM blacklisted_tokens WHERE token = ?");
$stmt->execute([$token]);

if ($stmt->fetch()) {
    http_response_code(401);
    echo json_encode(["error" => "Token is invalid. Please login again."]);
    exit;
}

$decoded = verifyToken($token);

if (!$decoded) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid or expired token"]);
    exit;
}

echo json_encode([
    "message" => "Welcome! You accessed a protected route.",
    "user_id" => $decoded->user_id
]);