<?php
require_once __DIR__ . "/../models/Admin.php";

class AdminController
{
    public function page($page)
    {
        $admin = new Admin();
        if (!$admin->isAdmin($_SESSION["user_id"] ?? "")) {
            header("Location: index.php?page=login");
            return;
        }
        if ($page === "admin-home") {
            require __DIR__ . "/../views/admin-home.php";
        } elseif ($page === "adminProfile") {
            require __DIR__ . "/../views/adminProfile.php";
        } else {
            require __DIR__ . "/../views/under-construction-admin.php";
        }
    }

    public function profile()
    {
        $admin = new Admin();
        $profile = $admin->find($_SESSION["user_id"] ?? "");
        if (!$profile) {
            http_response_code(empty($_SESSION["user_id"]) ? 401 : 403);
            echo json_encode(["success" => false, "message" => "Admin login required."]);
            return;
        }
        echo json_encode(["success" => true, "profile" => $profile]);
    }
}
