<?php
// Run from the command line after importing signup.sql, before enabling signup.
if (PHP_SAPI !== "cli") {
    exit;
}
require_once __DIR__ . "/../models/User.php";

function stopImport($message)
{
    echo $message . PHP_EOL;
    exit(1);
}

function readAccounts($file)
{
    $records = json_decode(file_get_contents(__DIR__ . "/../data/" . $file . ".json"), true);
    if (!is_array($records)) {
        stopImport("Cannot read " . $file);
    }
    return $records;
}

$accounts = [];
foreach (["userSignup", "adminSignUp"] as $file) {
    foreach (readAccounts($file) as $row) {
        $id = "";
        if (isset($row["user_id"])) {
            $id = $row["user_id"];
        }
        if ($id === "" || isset($accounts[$id]) || !isset($row["name"], $row["email"], $row["role"], $row["password"])) {
            stopImport("Missing original registration data or duplicate ID. No import performed.");
        }
        $row["signup_file"] = $file;
        $accounts[$id] = $row;
    }
}

$logins = readAccounts("login");
if (!$accounts || count($logins) !== count($accounts)) {
    stopImport("Account counts do not match.");
}
$seen = [];
foreach ($logins as $login) {
    $id = "";
    if (isset($login["user_id"])) {
        $id = $login["user_id"];
    }
    if (!isset($accounts[$id]) || isset($seen[$id]) || !isset($login["password"])
        || $accounts[$id]["email"] !== $login["email"] || $accounts[$id]["password"] !== $login["password"]
        || strlen($login["password"]) > 72 || strpos($login["password"], "\0") !== false) {
        stopImport("Check login IDs, emails and passwords before importing.");
    }
    $seen[$id] = true;
}

try {
    $db = accountDatabase();
    $insert = $db->prepare("INSERT INTO users (user_id, name, email, password, role, signup_file, legacy_slot) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $emailCounts = [];
    $find = $db->prepare("SELECT * FROM users WHERE user_id = ?");
    foreach ($accounts as $row) {
        $id = $row["user_id"];
        $email = strtolower($row["email"]);
        $slot = 0;
        if (isset($emailCounts[$email])) {
            $slot = $emailCounts[$email];
        }
        $emailCounts[$email] = $slot + 1;
        $find->bind_param("s", $id);
        $find->execute();
        if (!$find->get_result()->fetch_assoc()) {
            $hash = password_hash($row["password"], PASSWORD_DEFAULT);
            $insert->bind_param("ssssssi", $id, $row["name"], $row["email"], $hash, $row["role"], $row["signup_file"], $slot);
            $insert->execute();
        }
    }
    if ($db->query("SELECT COUNT(*) FROM users")->fetch_row()[0] != count($accounts)) {
        stopImport("Unexpected accounts in the database. Original files retained.");
    }
    $model = new User();
    foreach ($accounts as $row) {
        $id = $row["user_id"];
        $find->bind_param("s", $id);
        $find->execute();
        $saved = $find->get_result()->fetch_assoc();
        $login = $model->login($row["email"], $row["password"]);
        if (!$login || $login["user_id"] !== $id || $saved["email"] !== $row["email"]
            || $saved["name"] !== $row["name"] || $saved["role"] !== $row["role"]
            || $saved["signup_file"] !== $row["signup_file"]) {
            stopImport("Verification failed. Original files retained.");
        }
    }
    echo count($accounts) . " accounts verified." . PHP_EOL;
    if (!exportAccounts($db)) {
        stopImport("Import verified but JSON export incomplete. Check file permissions.");
    }
    echo "Account exports refreshed." . PHP_EOL;
} catch (mysqli_sql_exception $error) {
    stopImport("Database error " . $error->getCode() . ". Check connection, schema and duplicate accounts.");
}
