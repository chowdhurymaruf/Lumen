<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Admin.php";

class AuthController
{
    public function loginForm()
    {
        require __DIR__ . "/../views/login.php";
    }

    public function signupForm()
    {
        require __DIR__ . "/../views/signup.php";
    }

    public function login()
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $errors = [];
        $email = is_string($input["email"] ?? null) ? trim($input["email"]) : "";
        $password = is_string($input["password"] ?? null) ? $input["password"] : "";

        if ($email === "") {
            $errors["email"] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email address.";
        }
        if (trim($password) === "") {
            $errors["password"] = "Password is required.";
        }
        if (!empty($errors)) {
            echo json_encode(["success" => false, "errors" => $errors]);
            return;
        }

        $model = new User();
        $user = $model->login($email, $password);
        if (!$user) {
            echo json_encode(["success" => false, "message" => "Email or password is wrong!"]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION["user_id"] = $user["user_id"] ?? "";
        if ($_SESSION["user_id"] === "") {
            $_SESSION["user_id"] = "legacy:" . $user["email"];
            $_SESSION["legacy_email"] = $user["email"];
            $_SESSION["legacy_name"] = $user["name"] ?? "";
        }
        $admin = new Admin();
        $isAdmin = $admin->isAdmin($_SESSION["user_id"]);
        echo json_encode(["success" => true, "redirect" => $isAdmin ? "index.php?page=admin-home" : "index.php"]);
    }

    public function signup()
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $model = new User();
        echo json_encode($model->signup($input));
    }

    public function session()
    {
        echo json_encode(["loggedIn" => !empty($_SESSION["user_id"])]);
    }

    public function logout()
    {
        if (($_SERVER["CONTENT_TYPE"] ?? "") !== "application/json") {
            http_response_code(400);
            echo json_encode(["message" => "Invalid session request."]);
            return;
        }
        $_SESSION = [];
        session_destroy();
        $this->session();
    }
}
