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
        if (!is_string($input["name"] ?? null) || trim($input["name"]) === ""
            || !filter_var($input["email"] ?? "", FILTER_VALIDATE_EMAIL)
            || !is_string($input["password"] ?? null) || trim($input["password"]) === ""
            || !in_array($input["role"] ?? "", ["Student", "Teacher"], true)) {
            return ["success" => false, "message" => "Check your registration details."];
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

        if ($this->emailExists($userSignup, $input["email"]) || $this->emailExists($logins, $input["email"])) {
            return ["success" => false, "message" => "Email already exists!"];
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

        $profiles[] = $profileModel->create($userId, $input["name"]);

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
