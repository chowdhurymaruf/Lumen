<?php
require_once __DIR__ . "/profile-storage.php";

$input = json_decode(file_get_contents("php://input"), true);

$signupFile = __DIR__ . "/../data/userSignup.json";
$loginFile = __DIR__ . "/../data/login.json";

$profileFile = openProfiles(LOCK_EX);
if ($profileFile === false) {
    echo json_encode(["success" => false, "message" => "Could not open profile storage."]);
    exit;
}
$userSignup = json_decode(file_get_contents($signupFile), true);
$logins = json_decode(file_get_contents($loginFile), true);
$profiles = readProfiles($profileFile);
if (!is_array($userSignup) || !is_array($logins) || $profiles === null) {
    echo json_encode(["success" => false, "message" => "Could not read account storage."]);
    exit;
}

foreach ($userSignup as $u) {
    if ($u["email"] === $input["email"]) {
        echo json_encode(["success" => false, "message" => "Email already exists!"]);
        exit;
    }
}

$userId = strtolower(date("YMdHis")) . str_replace(".", "", (string) microtime(true));

$userSignup[] = [
    "user_id" => $userId,
    "name" => $input["name"],
    "email" => $input["email"],
    "password" => $input["password"],
    "role" => $input["role"]
];

$logins[] = [
    "user_id" => $userId,
    "email" => $input["email"],
    "password" => $input["password"]
];

$profiles[] = [
    "user_id" => $userId,
    "name" => $input["name"],
];

if (!writeProfiles($profileFile, $profiles)) {
    echo json_encode(["success" => false, "message" => "Could not save your new profile."]);
    exit;
}
if (file_put_contents($signupFile, json_encode($userSignup, JSON_PRETTY_PRINT), LOCK_EX) === false) {
    array_pop($profiles);
    writeProfiles($profileFile, $profiles);
    echo json_encode(["success" => false, "message" => "Could not save your new account."]);
    exit;
}
if (file_put_contents($loginFile, json_encode($logins, JSON_PRETTY_PRINT), LOCK_EX) === false) {
    array_pop($userSignup);
    file_put_contents($signupFile, json_encode($userSignup, JSON_PRETTY_PRINT), LOCK_EX);
    array_pop($profiles);
    writeProfiles($profileFile, $profiles);
    echo json_encode(["success" => false, "message" => "Could not save your login details."]);
    exit;
}
fclose($profileFile);

echo json_encode(["success" => true]);
?>