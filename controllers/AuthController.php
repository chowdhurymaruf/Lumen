<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Admin.php";

class AuthController
{
    public function loginForm()
    {
        $rememberedEmail = "";
        if (isset($_COOKIE["remembered_email"])) {
            $rememberedEmail = $_COOKIE["remembered_email"];
        }
        if (!filter_var($rememberedEmail, FILTER_VALIDATE_EMAIL)) {
            $rememberedEmail = "";
        }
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
        $email = "";
        if (isset($input["email"]) && is_string($input["email"])) {
            $email = trim($input["email"]);
        }
        $password = "";
        if (isset($input["password"]) && is_string($input["password"])) {
            $password = $input["password"];
        }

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
        try {
            $user = $model->login($email, $password);
        } catch (mysqli_sql_exception $error) {
            $this->databaseError();
            return;
        }
        if (!$user) {
            echo json_encode(["success" => false, "message" => "Email or password is wrong!"]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION["user_id"] = $user["user_id"];
        $admin = new Admin();
        $isAdmin = $admin->isAdmin($_SESSION["user_id"]);

        if (isset($input["rememberEmail"]) && $input["rememberEmail"] === true) {
            setcookie("remembered_email", $email, [
                "expires" => time() + 30 * 24 * 60 * 60,
                "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                "httponly" => true,
                "samesite" => "Lax"
            ]);
        } elseif (isset($_COOKIE["remembered_email"])) {
            setcookie("remembered_email", "", time() - 3600);
        }

        if ($isAdmin) {
            $redirect = "index.php?page=admin-home";
        } else {
            $redirect = "index.php";
        }
        echo json_encode(["success" => true, "redirect" => $redirect]);
    }

    public function signup()
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $model = new User();
        try {
            echo json_encode($model->signup($input));
        } catch (mysqli_sql_exception $error) {
            $this->databaseError();
        }
    }

    private function databaseError()
    {
        echo json_encode(["success" => false, "message" => "Account storage is unavailable. Please try again later."]);
    }

    public function session()
    {
        echo json_encode(["loggedIn" => !empty($_SESSION["user_id"])]);
    }

    public function logout()
    {
        if (!isset($_SERVER["CONTENT_TYPE"]) || $_SERVER["CONTENT_TYPE"] !== "application/json") {
            http_response_code(400);
            echo json_encode(["message" => "Invalid session request."]);
            return;
        }
        $_SESSION = [];
        session_destroy();
        $this->session();
    }
}
