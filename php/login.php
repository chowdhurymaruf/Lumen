<?php
session_start();
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$email = $input["email"] ?? "";
$password = $input["password"] ?? "";

$users = json_decode(file_get_contents("../data/users.json"), true);

foreach ($users as $user) {
    if ($user["email"] === $email && $user["password"] === $password) {
        $_SESSION["user_id"] = $user["user_id"] ?? "";
        unset($_SESSION["legacy_email"], $_SESSION["legacy_name"]);
        if ($_SESSION["user_id"] === "") {
            $_SESSION["user_id"] = "legacy:" . $user["email"];
            $_SESSION["legacy_email"] = $user["email"];
            $_SESSION["legacy_name"] = $user["name"];
        }
        echo json_encode(["success" => true]);
        exit;
    }
}

echo json_encode(["success" => false, "message" => "Email or password is wrong!"]);
