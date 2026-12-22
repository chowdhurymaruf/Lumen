<?php
class Admin
{
    public function find($id)
    {
        $admins = json_decode(file_get_contents(__DIR__ . "/../data/adminProfile.json"), true) ?? [];
        foreach ($admins as $admin) {
            if ($id !== "" && ($admin["user_id"] ?? "") === $id) {
                return $admin;
            }
        }
        return null;
    }

    public function isAdmin($id)
    {
        return $this->find($id) !== null;
    }
}
