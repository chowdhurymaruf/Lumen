<?php
class Post
{
    public function all()
    {
        return json_decode(file_get_contents(__DIR__ . "/../data/newsfeed.json"), true);
    }
}
