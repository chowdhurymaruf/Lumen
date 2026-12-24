<?php
require_once __DIR__ . "/../models/Admin.php";

class AdminController
{
    public function page($page)
    {
        $admin = new Admin();

        if (empty($_SESSION["user_id"]) || !$admin->isAdmin($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            return;
        }

        // Set cookie for 30 days
        $now = time();
        setcookie("admin_last_visit", (string) $now, $now + 30 * 86400);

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
        $profile = null;

        if (isset($_SESSION["user_id"])) {
            $profile = $admin->find($_SESSION["user_id"]);
        }

        if (!$profile) {
            if (empty($_SESSION["user_id"])) {
                http_response_code(401);
            } else {
                http_response_code(403);
            }

            echo json_encode([
                "success" => false,
                "message" => "Admin login required."
            ]);
            return;
        }

        echo json_encode([
            "success" => true,
            "profile" => $profile
        ]);
    }

    public function logout()
    {
        // Delete cookie
        setcookie("admin_last_visit", "", time() - 3600);

        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}