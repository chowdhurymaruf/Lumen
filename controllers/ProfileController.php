<?php
require_once __DIR__ . "/../models/Profile.php";

class ProfileController
{
    private $model;
    private $viewer = ["user_id" => "", "legacy_email" => "", "legacy_name" => ""];

    public function __construct()
    {
        $this->model = new Profile();
        foreach ($this->viewer as $key => $value) {
            if (isset($_SESSION[$key])) {
                $this->viewer[$key] = $_SESSION[$key];
            }
        }
    }

    public function index()
    {
        if (empty($this->viewer["user_id"])) {
            header("Location: index.php?page=login");
            return;
        }
        $active = "profile";
        require __DIR__ . "/../views/profile.php";
    }

    public function show()
    {
        if (empty($this->viewer["user_id"])) {
            header("Location: index.php?page=login");
            return;
        }
        $id = "";
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
        }
        $person = $this->model->find($id, $this->viewer);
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
        $photo = "";
        if (isset($person["photo"])) {
            $photo = $person["photo"];
        }
        $active = "";
        require __DIR__ . "/../views/user.php";
    }

    public function search()
    {
        $loggedIn = !empty($this->viewer["user_id"]);
        if ($loggedIn) {
            $input = json_decode(file_get_contents("php://input"), true);
            $name = "";
            if (isset($input["name"])) {
                $name = $input["name"];
            }
            if (!is_string($name) || trim($name) === "") {
                return;
            }
            $name = trim($name);
            $length = mb_strlen($name, "UTF-8");
            if ($length < 2 || $length > 30) {
                echo "<p>Enter 2 to 30 characters to search.</p>";
                return;
            }
            $matches = $this->model->search($name, $this->viewer);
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
        $data["success"] = ($status === 200);
        echo json_encode($data);
        exit;
    }

    public function profile()
    {
        if (empty($this->viewer["user_id"])) {
            $this->respond(401, ["message" => "Please log in first."]);
        }
        $result = $this->model->own($this->viewer);
        $this->respond($result["status"], $result["data"]);
    }

    public function update()
    {
        if (empty($this->viewer["user_id"])) {
            $this->respond(401, ["message" => "Please log in first."]);
        }
        $photo = null;
        $contentType = "";
        if (isset($_SERVER["CONTENT_TYPE"])) {
            $parts = explode(";", $_SERVER["CONTENT_TYPE"]);
            $contentType = strtolower(trim($parts[0]));
        }
        $multipart = ($contentType === "multipart/form-data");
        $profileForm = isset($_SERVER["HTTP_X_LUMEN_PROFILE"]) && $_SERVER["HTTP_X_LUMEN_PROFILE"] === "1";
        if ($multipart && $profileForm) {
            $input = $_POST;
            if (empty($_POST) && empty($_FILES)) {
                $this->respond(400, ["message" => "Could not read the form. The photo must be 2 MB or smaller."]);
            }
            if (isset($_FILES["photo"])) {
                $photo = $_FILES["photo"];
            }
        } elseif ($contentType === "application/json") {
            $input = json_decode(file_get_contents("php://input"), true);
        } else {
            $this->respond(415, ["message" => "Expected a profile form or JSON request."]);
        }
        if (!is_array($input)) {
            $this->respond(400, ["message" => "Invalid profile data."]);
        }

        $result = $this->model->update($this->viewer, $input, $photo, $multipart);
        $this->respond($result["status"], $result["data"]);
    }
}
