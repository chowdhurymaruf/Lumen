<?php
// Rebuild every list so the next successful write also repairs missed exports.
function exportAccounts($db)
{
    $lists = ["login" => [], "userSignup" => [], "adminSignUp" => []];
    $rows = $db->query("SELECT user_id, name, email, role, signup_file FROM users ORDER BY user_id");
    while ($row = $rows->fetch_assoc()) {
        $file = $row["signup_file"];
        if ($file !== "userSignup" && $file !== "adminSignUp") {
            return false;
        }
        $lists["login"][] = ["user_id" => $row["user_id"], "email" => $row["email"]];
        unset($row["signup_file"]);
        $lists[$file][] = $row;
    }

    $saved = true;
    foreach ($lists as $file => $records) {
        $json = json_encode($records, JSON_PRETTY_PRINT);
        $path = __DIR__ . "/../data/" . $file . ".json";
        if ($json === false || @file_put_contents($path, $json, LOCK_EX) !== strlen($json)) {
            $saved = false;
        }
    }
    return $saved;
}
