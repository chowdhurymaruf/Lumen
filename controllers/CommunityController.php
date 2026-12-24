<?php
require_once __DIR__ . "/../models/Community.php";

class CommunityController
{
    public function index()
    {
        $active = "community";
        require __DIR__ . "/../views/community.php";
    }

    public function show()
    {
        $active = "community";
        require __DIR__ . "/../views/community_profile.php";
    }

    public function communities()
    {
        $model = new Community();
        echo json_encode($model->all());
    }

    public function community()
    {
        $model = new Community();
        $id = "";
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
        }
        $community = $model->find($id);
        if (!$community) {
            http_response_code(404);
            echo json_encode(["message" => "Community not found."]);
            return;
        }
        echo json_encode($community);
    }
}
