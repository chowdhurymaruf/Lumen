<?php
session_start();
header("Content-Type: application/json");
header("Cache-Control: no-store");

$userId = $_SESSION["user_id"] ?? "";
session_write_close();

if ($userId === "") {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Please log in first."]);
    exit;
}

if (!ctype_alpha(substr($userId, 4, 3))) {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Admin only."]);
    exit;
}

$admins = json_decode(file_get_contents(__DIR__ . "/../data/adminProfile.json"), true) ?? [];

foreach ($admins as $admin) {
    if (($admin["user_id"] ?? "") === $userId) {
        echo json_encode(["success" => true, "profile" => $admin]);
        exit;
    }
}

http_response_code(404);
echo json_encode(["success" => false, "message" => "Admin profile not found."]);