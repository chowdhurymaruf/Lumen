<?php
class Community
{
    public function all()
    {
        return json_decode(file_get_contents(__DIR__ . "/../data/community.json"), true);
    }

    public function find($id)
    {
        foreach ($this->all()["communities"] as $community) {
            if ($community["id"] === $id) {
                return $community;
            }
        }
        return null;
    }
}
