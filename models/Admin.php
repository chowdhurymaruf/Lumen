<?php
class Admin
{
    public function find($id)
    {
        $admins = json_decode(file_get_contents(__DIR__ . "/../data/adminProfile.json"), true);
        if (!is_array($admins)) {
            return null;
        }
        foreach ($admins as $admin) {
            if ($id !== "" && isset($admin["user_id"]) && $admin["user_id"] === $id) {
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
