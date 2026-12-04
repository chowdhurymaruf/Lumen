<?php
session_start();
header("Content-Type: application/json");
header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && ($_SERVER["CONTENT_TYPE"] ?? "") === "application/json") {
    $_SESSION = [];
} elseif ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Invalid session request."]);
    exit;
}

$loggedIn = !empty($_SESSION["user_id"]);
session_write_close();
echo json_encode(["loggedIn" => $loggedIn]);
