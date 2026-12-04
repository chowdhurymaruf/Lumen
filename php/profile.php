<?php
require_once __DIR__ . "/profile-storage.php";

session_start();
header("Content-Type: application/json");
header("Cache-Control: no-store");

$userId = $_SESSION["user_id"] ?? "";
$legacyEmail = $_SESSION["legacy_email"] ?? "";
$legacyName = $_SESSION["legacy_name"] ?? "";
session_write_close();

function profileResponse(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data + ["success" => $status === 200]);
    exit;
}

if ($userId === "") {
    profileResponse(401, ["message" => "Please log in first."]);
}

$method = $_SERVER["REQUEST_METHOD"];
if ($method !== "GET" && $method !== "POST") {
    header("Allow: GET, POST");
    profileResponse(405, ["message" => "Method not allowed."]);
}

$updates = [];
$photo = null;
$photoExtension = "";
if ($method === "POST") {
    $contentType = strtolower(trim(explode(";", $_SERVER["CONTENT_TYPE"] ?? "")[0]));
    $multipart = $contentType === "multipart/form-data";
    if ($multipart && ($_SERVER["HTTP_X_LUMEN_PROFILE"] ?? "") === "1") {
        $input = $_POST;
        if (empty($_POST) && empty($_FILES)) {
            profileResponse(400, ["message" => "Could not read the form. The photo must be 2 MB or smaller."]);
        }
        $photo = $_FILES["photo"] ?? null;
    } elseif ($contentType === "application/json") {
        $input = json_decode(file_get_contents("php://input"), true);
    } else {
        profileResponse(415, ["message" => "Expected a profile form or JSON request."]);
    }
    if (!is_array($input)) {
        profileResponse(400, ["message" => "Invalid profile data."]);
    }

    $limits = ["name" => 120, "job_title" => 120, "department" => 120,
        "organization" => 120, "location" => 120, "email" => 254, "phone" => 40];
    foreach ($limits as $key => $limit) {
        $value = $input[$key] ?? "";
        if (!is_string($value) || mb_strlen(trim($value), "UTF-8") > $limit) {
            profileResponse(422, ["message" => "Check the length and format of your profile details."]);
        }
        $updates[$key] = trim($value);
    }
    if ($updates["name"] === "") {
        profileResponse(422, ["message" => "Enter your name."]);
    }
    if ($updates["email"] !== "" && !filter_var($updates["email"], FILTER_VALIDATE_EMAIL)) {
        profileResponse(422, ["message" => "Enter a valid contact email."]);
    }
    if ($updates["phone"] !== ""
        && (!preg_match('/^\+?[\d(). -]+$/', $updates["phone"]) || !preg_match('/\d/', $updates["phone"]))) {
        profileResponse(422, ["message" => "Enter a valid phone number."]);
    }

    foreach (["working_on", "skills"] as $key) {
        $items = $input[$key] ?? ($multipart ? "" : []);
        if ($multipart && is_string($items)) {
            $items = array_values(array_filter(array_map("trim", explode("\n", $items)), "strlen"));
        }
        if (!is_array($items) || count($items) > 30) {
            profileResponse(422, ["message" => "Enter up to 30 projects and 30 skills."]);
        }
        $updates[$key] = [];
        foreach ($items as $item) {
            if (!is_string($item) || mb_strlen(trim($item), "UTF-8") > 120) {
                profileResponse(422, ["message" => "Keep each project or skill within 120 characters."]);
            }
            if (trim($item) !== "") {
                $updates[$key][] = trim($item);
            }
        }
    }

    if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($photo["error"] !== UPLOAD_ERR_OK || $photo["size"] < 1 || $photo["size"] > 2 * 1024 * 1024) {
            profileResponse(422, ["message" => "Choose a JPG or PNG photo up to 2 MB."]);
        }
        $image = @getimagesize($photo["tmp_name"]);
        $imageType = $image["mime"] ?? "";
        if ($imageType === "image/jpeg") {
            $photoExtension = "jpg";
        } elseif ($imageType === "image/png") {
            $photoExtension = "png";
        } else {
            profileResponse(422, ["message" => "This file could not be read as a JPEG or PNG. Open it in an image editor and export it as JPG or PNG, then try again."]);
        }
    }
}

$file = openProfiles($method === "POST" ? LOCK_EX : LOCK_SH);
if ($file === false) {
    profileResponse(500, ["message" => "Could not open profile storage."]);
}
$profiles = readProfiles($file);
if ($profiles === null) {
    fclose($file);
    profileResponse(500, ["message" => "Could not read profile storage."]);
}

$profileIndex = null;
foreach ($profiles as $index => $profile) {
    if (($profile["user_id"] ?? "") === $userId
        || ($legacyEmail !== "" && empty($profile["user_id"]) && ($profile["email"] ?? "") === $legacyEmail)) {
        $profileIndex = $index;
        break;
    }
}
if ($profileIndex !== null || $legacyEmail !== "") {
    $profile = $profileIndex === null ? ["name" => $legacyName] : $profiles[$profileIndex];
    $profile["user_id"] = $userId;
    if ($method === "POST") {
        $oldAvatar = $profile["avatar"] ?? "";
        $newAvatar = "";
        if ($photoExtension !== "") {
            $directory = __DIR__ . "/../avatars/uploads";
            if (!is_dir($directory) && !@mkdir($directory) && !is_dir($directory)) {
                profileResponse(500, ["message" => "Could not open photo storage."]);
            }
            $filename = uniqid("profile-") . "." . $photoExtension;
            $newAvatar = "avatars/uploads/" . $filename;
            if (!move_uploaded_file($photo["tmp_name"], $directory . "/" . $filename)) {
                profileResponse(500, ["message" => "Could not save the profile photo."]);
            }
            $updates["avatar"] = $newAvatar;
        }
        $profile = array_replace($profile, $updates);
        if ($profileIndex === null) {
            $profiles[] = $profile;
        } else {
            $profiles[$profileIndex] = $profile;
        }
        if (!writeProfiles($file, $profiles)) {
            if ($newAvatar !== "") {
                @unlink(__DIR__ . "/../" . $newAvatar);
            }
            fclose($file);
            profileResponse(500, ["message" => "Could not save your profile."]);
        }
        if ($newAvatar !== "" && preg_match('#^avatars/uploads/profile-[a-f0-9]+\.(jpg|png)$#', $oldAvatar)) {
            @unlink(__DIR__ . "/../" . $oldAvatar);
        }
    }
    fclose($file);
    $displayFields = ["user_id", "name", "avatar", "rating", "job_title", "department",
        "organization", "location", "email", "phone", "working_on", "skills"];
    profileResponse(200, ["profile" => array_intersect_key($profile, array_flip($displayFields))]);
}

fclose($file);
profileResponse(404, ["message" => "Profile not found."]);
