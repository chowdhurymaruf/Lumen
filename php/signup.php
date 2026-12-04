<?php
require_once __DIR__ . "/profile-storage.php";

$input = json_decode(file_get_contents("php://input"), true);

$file = __DIR__ . "/../data/users.json";

$profileFile = openProfiles(LOCK_EX);
if ($profileFile === false) {
    echo json_encode(["success" => false, "message" => "Could not open profile storage."]);
    exit;
}
$users = json_decode(file_get_contents($file), true);
$profiles = readProfiles($profileFile);
if (!is_array($users) || $profiles === null) {
    echo json_encode(["success" => false, "message" => "Could not read account storage."]);
    exit;
}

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

if (!writeProfiles($profileFile, $profiles)) {
    echo json_encode(["success" => false, "message" => "Could not save your new profile."]);
    exit;
}
if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) === false) {
    array_pop($profiles);
    writeProfiles($profileFile, $profiles);
    echo json_encode(["success" => false, "message" => "Could not save your new account."]);
    exit;
}
fclose($profileFile);

echo json_encode(["success" => true]);
?>
