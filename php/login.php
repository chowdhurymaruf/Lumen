<?php
session_start();
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$email = $input["email"] ?? "";
$password = $input["password"] ?? "";

$users = json_decode(file_get_contents("../data/users.json"), true);

foreach ($users as $user) {
    if ($user["email"] === $email && $user["password"] === $password) {
        // user_id না থাকলে (প্রথম ৩ demo user) ফাঁকা থাকবে
        $_SESSION["user_id"] = $user["user_id"] ?? "";
        echo json_encode(["success" => true]);
        exit;
    }
}

echo json_encode(["success" => false, "message" => "Email or password is wrong!"]);