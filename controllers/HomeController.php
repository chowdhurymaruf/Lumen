<?php
require_once __DIR__ . "/../models/Post.php";

class HomeController
{
    public function index()
    {
        $active = "home";
        require __DIR__ . "/../views/home.php";
    }

    public function placeholder()
    {
        require __DIR__ . "/../views/under-construction.php";
    }

    public function posts()
    {
        $model = new Post();
        echo json_encode($model->all());
    }
}
