<?php
$input = json_decode(file_get_contents("php://input"), true);

$file = __DIR__ . "/../data/users.json";
$users = json_decode(file_get_contents($file), true);

foreach ($users as $u) {
    if ($u["email"] === $input["email"]) {
        echo json_encode(["success" => false, "message" => "Email already exists!"]);
        exit;
    }
}

$users[] = [
    "user_id" => date("YmdHis") . str_replace(".", "", (string) microtime(true)),
    "name" => $input["name"],
    "email" => $input["email"],
    "password" => $input["password"],
    "role" => $input["role"]
];

file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
echo json_encode(["success" => true]);
?>