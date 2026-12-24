<?php
require_once __DIR__ . "/Profile.php";
require_once __DIR__ . "/AccountExport.php";
require_once __DIR__ . "/../config/config.php";

class User
{
    public function login($email, $password)
    {
        $db = accountDatabase();
        $stmt = $db->prepare("SELECT user_id, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if (strlen($password) > 72 || strpos($password, "\0") !== false) {
            return null;
        }
        // Two original students share an email but have different passwords.
        $rows = $stmt->get_result();
        while ($user = $rows->fetch_assoc()) {
            if (password_verify($password, $user["password"])) {
                unset($user["password"]);
                return $user;
            }
        }
        return null;
    }

    public function signup($input)
    {
        $errors = [];
        $name = "";
        if (isset($input["name"]) && is_string($input["name"])) {
            $name = trim($input["name"]);
        }
        $email = "";
        if (isset($input["email"]) && is_string($input["email"])) {
            $email = trim($input["email"]);
        }
        $password = "";
        if (isset($input["password"]) && is_string($input["password"])) {
            $password = $input["password"];
        }
        $confirm = "";
        if (isset($input["confirmPassword"]) && is_string($input["confirmPassword"])) {
            $confirm = $input["confirmPassword"];
        }

        if ($name === "") {
            $errors["name"] = "Name is required.";
        } elseif (mb_strlen($name, "UTF-8") < 3 || mb_strlen($name, "UTF-8") > 120) {
            $errors["name"] = "Name must be 3 to 120 characters.";
        } elseif (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $name)) {
            $errors["name"] = "Use only letters, spaces, periods, hyphens and apostrophes.";
        }

        if ($email === "") {
            $errors["email"] = "Email is required.";
        } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email address.";
        }

        if (trim($password) === "") {
            $errors["password"] = "Password is required.";
        } elseif (strlen($password) > 72 || strpos($password, "\0") !== false) {
            $errors["password"] = "Use a password of at most 72 bytes without null characters.";
        } elseif (mb_strlen($password, "UTF-8") < 8) {
            $errors["password"] = "Password must be at least 8 characters.";
        } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password)
            || !preg_match("/[0-9]/", $password)) {
            $errors["password"] = "Use at least one uppercase letter, one lowercase letter and one number.";
        }

        if (trim($confirm) === "") {
            $errors["confirmPassword"] = "Confirm your password.";
        } elseif ($password !== $confirm) {
            $errors["confirmPassword"] = "Passwords do not match.";
        }

        if (!isset($input["role"]) || ($input["role"] !== "Student" && $input["role"] !== "Teacher")) {
            $errors["role"] = "Select Student or Teacher.";
        }
        if (!empty($errors)) {
            return ["success" => false, "errors" => $errors];
        }

        return $this->saveAccount($name, $email, $password, $input["role"]);
    }

    private function saveAccount($name, $email, $password, $role)
    {
        $db = accountDatabase();
        $profileModel = new Profile();
        $file = $profileModel->openProfiles(LOCK_EX);
        if (!$file) {
            return ["success" => false, "message" => "Could not open profile storage."];
        }
        $profiles = $profileModel->readProfiles($file);
        if ($profiles === null) {
            fclose($file);
            return ["success" => false, "message" => "Could not read profiles."];
        }

        $date = strtolower(date("YMdHis"));
        $timestamp = str_replace(".", "", (string) microtime(true));
        $userId = $date . $timestamp;
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (user_id, name, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $userId, $name, $email, $hash, $role);
        try {
            $stmt->execute();
        } catch (mysqli_sql_exception $error) {
            fclose($file);
            if ($error->getCode() == 1062) {
                return ["success" => false, "errors" => ["email" => "Email already exists!"]];
            }
            throw $error;
        }

        $profiles[] = $profileModel->create($userId, $name);
        if (!$profileModel->writeProfiles($file, $profiles)) {
            $undo = $db->prepare("DELETE FROM users WHERE user_id = ?");
            $undo->bind_param("s", $userId);
            $undo->execute();
            array_pop($profiles);
            $profileModel->writeProfiles($file, $profiles);
            fclose($file);
            return ["success" => false, "message" => "Could not save your new profile."];
        }

        // Keep the profile lock until all signup files have been refreshed.
        try {
            $saved = exportAccounts($db);
        } catch (mysqli_sql_exception $error) {
            $saved = false;
        }
        fclose($file);
        return ["success" => true, "jsonUpdated" => $saved];
    }
}
