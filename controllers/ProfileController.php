<?php
require_once __DIR__ . "/../models/Profile.php";

class ProfileController
{
    private Profile $model;

    public function __construct()
    {
        $this->model = new Profile();
    }

    public function index()
    {
        if (empty($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            return;
        }
        $active = "profile";
        require __DIR__ . "/../views/profile.php";
    }

    public function show()
    {
        if (empty($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            return;
        }
        $person = $this->model->find($_GET["id"] ?? "", $_SESSION["user_id"], $_SESSION["legacy_email"] ?? "");
        if ($person === null) {
            http_response_code(500);
            return;
        }
        if (!empty($person["own"])) {
            header("Location: index.php?page=profile");
            return;
        }
        $found = !empty($person);
        if (!$found) {
            http_response_code(404);
        }
        $photo = $person["photo"] ?? "";
        $active = "";
        require __DIR__ . "/../views/user.php";
    }

    public function search()
    {
        $loggedIn = !empty($_SESSION["user_id"]);
        if ($loggedIn) {
            $input = json_decode(file_get_contents("php://input"), true);
            $name = $input["name"] ?? "";
            if (!is_string($name) || trim($name) === "") {
                return;
            }
            $name = trim($name);
            if (mb_strlen($name, "UTF-8") < 2 || mb_strlen($name, "UTF-8") > 30) {
                echo "<p>Enter 2 to 30 characters to search.</p>";
                return;
            }
            $matches = $this->model->search($name, $_SESSION["user_id"], $_SESSION["legacy_email"] ?? "");
            if ($matches === null) {
                http_response_code(500);
                return;
            }
        }
        require __DIR__ . "/../views/searchResults.php";
    }

    private function respond($status, $data)
    {
        http_response_code($status);
        echo json_encode($data + ["success" => $status === 200]);
        exit;
    }

    public function profile()
    {
        if (empty($_SESSION["user_id"])) {
            $this->respond(401, ["message" => "Please log in first."]);
        }
        $result = $this->model->own($_SESSION["user_id"], $_SESSION["legacy_email"] ?? "", $_SESSION["legacy_name"] ?? "");
        $this->respond($result["status"], $result["data"]);
    }

    public function update()
    {
        if (empty($_SESSION["user_id"])) {
            $this->respond(401, ["message" => "Please log in first."]);
        }
        $photo = null;
        $contentType = strtolower(trim(explode(";", $_SERVER["CONTENT_TYPE"] ?? "")[0]));
        $multipart = $contentType === "multipart/form-data";
        if ($multipart && ($_SERVER["HTTP_X_LUMEN_PROFILE"] ?? "") === "1") {
            $input = $_POST;
            if (empty($_POST) && empty($_FILES)) {
                $this->respond(400, ["message" => "Could not read the form. The photo must be 2 MB or smaller."]);
            }
            $photo = $_FILES["photo"] ?? null;
        } elseif ($contentType === "application/json") {
            $input = json_decode(file_get_contents("php://input"), true);
        } else {
            $this->respond(415, ["message" => "Expected a profile form or JSON request."]);
        }
        if (!is_array($input)) {
            $this->respond(400, ["message" => "Invalid profile data."]);
        }

        $result = $this->model->update($_SESSION["user_id"], $_SESSION["legacy_email"] ?? "",
            $_SESSION["legacy_name"] ?? "", $input, $photo, $multipart);
        $this->respond($result["status"], $result["data"]);
    }
}
