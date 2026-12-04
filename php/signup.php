<?php
$input = json_decode(file_get_contents("php://input"), true);

$file = __DIR__ . "/../data/users.json";
$profileFile = __DIR__ . "/../data/profiles.json";

$users = json_decode(file_get_contents($file), true);
$profiles = json_decode(file_get_contents($profileFile), true);

foreach ($users as $u) {
    if ($u["email"] === $input["email"]) {
        echo json_encode(["success" => false, "message" => "Email already exists!"]);
        exit;
    }
}

$userId = date("YmdHis") . str_replace(".", "", (string) microtime(true));

$users[] = [
    "user_id" => $userId,
    "name" => $input["name"],
    "email" => $input["email"],
    "password" => $input["password"],
    "role" => $input["role"]
];

$profiles[] = [
    "user_id" => $userId,
    "name" => $input["name"],
];

file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
file_put_contents($profileFile, json_encode($profiles, JSON_PRETTY_PRINT));

echo json_encode(["success" => true]);
?>