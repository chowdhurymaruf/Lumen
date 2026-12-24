<?php
session_start();
require_once __DIR__ . "/controllers/HomeController.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/ProfileController.php";
require_once __DIR__ . "/controllers/CommunityController.php";
require_once __DIR__ . "/controllers/AdminController.php";

$method = $_SERVER["REQUEST_METHOD"];
if (isset($_GET["action"])) {
    $action = $_GET["action"];
    if ($action !== "search") {
        header("Content-Type: application/json");
    }
    $postActions = ["login", "signup", "logout", "updateProfile", "search"];
    if (in_array($action, $postActions, true)) {
        $expected = "POST";
    } else {
        $expected = "GET";
    }
    if ($method !== $expected) {
        header("Allow: " . $expected);
        http_response_code(405);
        exit;
    }

    if ($action === "login") {
        $controller = new AuthController();
        $controller->login();
    } else if ($action === "signup") {
        $controller = new AuthController();
        $controller->signup();
    } else if ($action === "session") {
        $controller = new AuthController();
        $controller->session();
    } else if ($action === "logout") {
        $controller = new AuthController();
        $controller->logout();
    } else if ($action === "profile") {
        $controller = new ProfileController();
        $controller->profile();
    } else if ($action === "updateProfile") {
        $controller = new ProfileController();
        $controller->update();
    } else if ($action === "search") {
        $controller = new ProfileController();
        $controller->search();
    } else if ($action === "adminProfile") {
        $controller = new AdminController();
        $controller->profile();
    } else if ($action === "getPosts") {
        $controller = new HomeController();
        $controller->posts();
    } else if ($action === "getCommunities") {
        $controller = new CommunityController();
        $controller->communities();
    } else if ($action === "getCommunity") {
        $controller = new CommunityController();
        $controller->community();
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Unknown action."]);
    }
    exit;
}

if ($method !== "GET" && $method !== "HEAD") {
    header("Allow: GET, HEAD");
    http_response_code(405);
    exit;
}

$page = "home";
if (isset($_GET["page"])) {
    $page = $_GET["page"];
}
if ($page === "home") {
    $controller = new HomeController();
    $controller->index();
} else if ($page === "login") {
    $controller = new AuthController();
    $controller->loginForm();
} else if ($page === "signup") {
    $controller = new AuthController();
    $controller->signupForm();
} else if ($page === "profile") {
    $controller = new ProfileController();
    $controller->index();
} else if ($page === "user") {
    $controller = new ProfileController();
    $controller->show();
} else if ($page === "community") {
    $controller = new CommunityController();
    $controller->index();
} else if ($page === "community_profile") {
    $controller = new CommunityController();
    $controller->show();
} else if ($page === "under-construction") {
    $controller = new HomeController();
    $controller->placeholder();
} elseif (in_array($page, ["admin-home", "adminProfile", "under-construction-admin"], true)) {
    $controller = new AdminController();
    $controller->page($page);
} else {
    http_response_code(404);
    echo "Page not found.";
}
