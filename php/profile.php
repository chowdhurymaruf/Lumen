<?php
session_start();
header("Content-Type: application/json");

$user_id = $_SESSION["user_id"] ?? "";

if ($user_id === "") {
    echo json_encode(["success" => false, "message" => "Please log in first."]);
    exit;
}

$profiles = json_decode(file_get_contents("../data/profiles.json"), true);

foreach ($profiles as $profile) {
    if (($profile["user_id"] ?? "") === $user_id) {
        echo json_encode(["success" => true, "profile" => $profile]);
        exit;
    }
}

echo json_encode(["success" => false, "message" => "Profile not found."]);