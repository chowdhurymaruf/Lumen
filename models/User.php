<?php
require_once __DIR__ . "/Profile.php";

class User
{
    public function login($email, $password)
    {
        $users = json_decode(file_get_contents(__DIR__ . "/../data/login.json"), true);
        foreach ($users as $user) {
            if ($user["email"] === $email && $user["password"] === $password) {
                return $user;
            }
        }
        return null;
    }

    private function emailExists($users, $email)
    {
        foreach ($users as $user) {
            if ($user["email"] === $email) {
                return true;
            }
        }
        return false;
    }

    public function signup($input)
    {
        $errors = [];
        $name = is_string($input["name"] ?? null) ? trim($input["name"]) : "";
        $email = is_string($input["email"] ?? null) ? trim($input["email"]) : "";
        $password = is_string($input["password"] ?? null) ? $input["password"] : "";
        $confirm = is_string($input["confirmPassword"] ?? null) ? $input["confirmPassword"] : "";

        if ($name === "") {
            $errors["name"] = "Name is required.";
        } elseif (mb_strlen($name, "UTF-8") < 3 || mb_strlen($name, "UTF-8") > 120) {
            $errors["name"] = "Name must be 3 to 120 characters.";
        } elseif (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $name)) {
            $errors["name"] = "Use only letters, spaces, periods, hyphens and apostrophes.";
        }

        if ($email === "") {
            $errors["email"] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email address.";
        }

        if (trim($password) === "") {
            $errors["password"] = "Password is required.";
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

        if (!in_array($input["role"] ?? "", ["Student", "Teacher"], true)) {
            $errors["role"] = "Select Student or Teacher.";
        }
        if (!empty($errors)) {
            return ["success" => false, "errors" => $errors];
        }

        $profileModel = new Profile();
        $signupFile = __DIR__ . "/../data/userSignup.json";
        $loginFile = __DIR__ . "/../data/login.json";

        $profileFile = $profileModel->openProfiles(LOCK_EX);
        if ($profileFile === false) {
            return ["success" => false, "message" => "Could not open profile storage."];
        }
        $userSignup = json_decode(file_get_contents($signupFile), true);
        $logins = json_decode(file_get_contents($loginFile), true);
        $profiles = $profileModel->readProfiles($profileFile);
        if (!is_array($userSignup) || !is_array($logins) || $profiles === null) {
            return ["success" => false, "message" => "Could not read account storage."];
        }

        if ($this->emailExists($userSignup, $email) || $this->emailExists($logins, $email)) {
            return ["success" => false, "errors" => ["email" => "Email already exists!"]];
        }

        $userId = strtolower(date("YMdHis")) . str_replace(".", "", (string) microtime(true));

        $userSignup[] = [
            "user_id" => $userId,
            "name" => $name,
            "email" => $email,
            "password" => $password,
            "role" => $input["role"]
        ];

        $logins[] = [
            "user_id" => $userId,
            "email" => $email,
            "password" => $password
        ];

        $profiles[] = $profileModel->create($userId, $name);

        if (!$profileModel->writeProfiles($profileFile, $profiles)) {
            return ["success" => false, "message" => "Could not save your new profile."];
        }
        if (file_put_contents($signupFile, json_encode($userSignup, JSON_PRETTY_PRINT), LOCK_EX) === false) {
            array_pop($profiles);
            $profileModel->writeProfiles($profileFile, $profiles);
            return ["success" => false, "message" => "Could not save your new account."];
        }
        if (file_put_contents($loginFile, json_encode($logins, JSON_PRETTY_PRINT), LOCK_EX) === false) {
            array_pop($userSignup);
            file_put_contents($signupFile, json_encode($userSignup, JSON_PRETTY_PRINT), LOCK_EX);
            array_pop($profiles);
            $profileModel->writeProfiles($profileFile, $profiles);
            return ["success" => false, "message" => "Could not save your login details."];
        }
        fclose($profileFile);

        return ["success" => true];
    }
}
