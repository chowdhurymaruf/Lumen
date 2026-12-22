<?php
class Profile
{
    public function openProfiles(int $lock)
    {
        $file = @fopen(__DIR__ . "/../data/profiles.json", "r+b");
        if ($file === false) {
            return false;
        }
        if (!flock($file, $lock)) {
            fclose($file);
            return false;
        }
        return $file;
    }

    public function readProfiles($file): ?array
    {
        $profiles = json_decode(stream_get_contents($file), true);
        return is_array($profiles) ? $profiles : null;
    }

    public function writeProfiles($file, array $profiles): bool
    {
        $json = json_encode($profiles, JSON_PRETTY_PRINT);
        return $json !== false
            && rewind($file)
            && fwrite($file, $json) === strlen($json)
            && ftruncate($file, strlen($json))
            && fflush($file);
    }

    public function create($id, $name)
    {
        return ["user_id" => $id, "name" => $name];
    }

    private function avatar($person)
    {
        $path = $person["avatar"] ?? "";
        if ($path !== "" && is_file(__DIR__ . "/../assets/" . $path)) {
            return "assets/" . $path;
        }
        return "assets/icons/profile.png";
    }

    public function search($name, $viewer, $legacyEmail)
    {
        return $this->members(null, $name, $viewer, $legacyEmail);
    }

    public function find($id, $viewer, $legacyEmail)
    {
        $matches = $this->members($id, null, $viewer, $legacyEmail);
        if ($matches === null) {
            return null;
        }
        return $matches[0] ?? [];
    }

    private function members($id, $name, $viewer, $legacyEmail)
    {
        $file = $this->openProfiles(LOCK_SH);
        if (!$file) {
            return null;
        }
        $profiles = $this->readProfiles($file);
        fclose($file);
        if ($profiles === null) {
            return null;
        }

        $matches = [];
        foreach ($profiles as $index => $person) {
            $memberId = $person["user_id"] ?? "";
            $own = $memberId === $viewer;
            // Keep legacy email addresses out of public URLs.
            if ($memberId === "" || stripos($memberId, "legacy:") === 0) {
                if ($memberId === "" && $legacyEmail !== "") {
                    $own = $legacyEmail === ($person["email"] ?? "");
                }
                $memberId = "member-" . $index;
            }
            if ($name !== null && stripos($person["name"], $name) === false) {
                continue;
            }
            if ($id !== null && $memberId !== $id) {
                continue;
            }
            $person["memberId"] = $memberId;
            $person["own"] = $own;
            $person["photo"] = $this->avatar($person);
            $matches[] = $person;
        }
        return $matches;
    }

    public function own($userId, $legacyEmail, $legacyName)
    {
        return $this->account($userId, $legacyEmail, $legacyName, false, [], null, "");
    }

    public function update($userId, $legacyEmail, $legacyName, $input, $photo, $multipart)
    {
        $updates = [];
        $photoExtension = "";
        $limits = ["name" => 120, "job_title" => 120, "department" => 120,
            "organization" => 120, "location" => 120, "email" => 254, "phone" => 40];
        foreach ($limits as $key => $limit) {
            $value = $input[$key] ?? "";
            if (!is_string($value) || mb_strlen(trim($value), "UTF-8") > $limit) {
                return ["status" => 422, "data" => ["message" => "Check the length and format of your profile details."]];
            }
            $updates[$key] = trim($value);
        }
        if ($updates["name"] === "") {
            return ["status" => 422, "data" => ["message" => "Enter your name."]];
        }
        if (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $updates["name"])) {
            return ["status" => 422, "data" => ["message" => "Use only letters, spaces, periods, hyphens and apostrophes in your name."]];
        }
        if ($updates["email"] !== "" && !filter_var($updates["email"], FILTER_VALIDATE_EMAIL)) {
            return ["status" => 422, "data" => ["message" => "Enter a valid contact email."]];
        }
        if ($updates["phone"] !== ""
            && (!preg_match('/^\+?[\d(). -]+$/', $updates["phone"]) || !preg_match('/\d/', $updates["phone"]))) {
            return ["status" => 422, "data" => ["message" => "Enter a valid phone number."]];
        }

        foreach (["working_on", "skills"] as $key) {
            $items = $input[$key] ?? ($multipart ? "" : []);
            if ($multipart && is_string($items)) {
                $items = array_values(array_filter(array_map("trim", explode("\n", $items)), "strlen"));
            }
            if (!is_array($items) || count($items) > 30) {
                return ["status" => 422, "data" => ["message" => "Enter up to 30 projects and 30 skills."]];
            }
            $updates[$key] = [];
            foreach ($items as $item) {
                if (!is_string($item) || mb_strlen(trim($item), "UTF-8") > 120) {
                    return ["status" => 422, "data" => ["message" => "Keep each project or skill within 120 characters."]];
                }
                if (trim($item) !== "") {
                    $updates[$key][] = trim($item);
                }
            }
        }

        if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {
            if ($photo["error"] !== UPLOAD_ERR_OK || $photo["size"] < 1 || $photo["size"] > 2 * 1024 * 1024) {
                return ["status" => 422, "data" => ["message" => "Choose a JPG or PNG photo up to 2 MB."]];
            }
            $image = @getimagesize($photo["tmp_name"]);
            $imageType = $image["mime"] ?? "";
            if ($imageType === "image/jpeg") {
                $photoExtension = "jpg";
            } elseif ($imageType === "image/png") {
                $photoExtension = "png";
            } else {
                return ["status" => 422, "data" => ["message" => "This file could not be read as a JPEG or PNG. Open it in an image editor and export it as JPG or PNG, then try again."]];
            }
        }
        return $this->account($userId, $legacyEmail, $legacyName, true, $updates, $photo, $photoExtension);
    }

    private function account($userId, $legacyEmail, $legacyName, $editing, $updates, $photo, $photoExtension)
    {
        $file = $this->openProfiles($editing ? LOCK_EX : LOCK_SH);
        if ($file === false) {
            return ["status" => 500, "data" => ["message" => "Could not open profile storage."]];
        }
        $profiles = $this->readProfiles($file);
        if ($profiles === null) {
            fclose($file);
            return ["status" => 500, "data" => ["message" => "Could not read profile storage."]];
        }

        $profileIndex = null;
        foreach ($profiles as $index => $profile) {
            if (($profile["user_id"] ?? "") === $userId
                || ($legacyEmail !== "" && empty($profile["user_id"]) && ($profile["email"] ?? "") === $legacyEmail)) {
                $profileIndex = $index;
                break;
            }
        }
        if ($profileIndex !== null || $legacyEmail !== "") {
            $profile = $profileIndex === null ? ["name" => $legacyName] : $profiles[$profileIndex];
            $profile["user_id"] = $userId;
            if ($editing) {
                $oldAvatar = $profile["avatar"] ?? "";
                $newAvatar = "";
                if ($photoExtension !== "") {
                    $directory = __DIR__ . "/../assets/avatars/uploads";
                    if (!is_dir($directory) && !@mkdir($directory) && !is_dir($directory)) {
                        return ["status" => 500, "data" => ["message" => "Could not open photo storage."]];
                    }
                    $filename = uniqid("profile-") . "." . $photoExtension;
                    $newAvatar = "avatars/uploads/" . $filename;
                    if (!move_uploaded_file($photo["tmp_name"], $directory . "/" . $filename)) {
                        return ["status" => 500, "data" => ["message" => "Could not save the profile photo."]];
                    }
                    $updates["avatar"] = $newAvatar;
                }
                $profile = array_replace($profile, $updates);
                if ($profileIndex === null) {
                    $profiles[] = $profile;
                } else {
                    $profiles[$profileIndex] = $profile;
                }
                if (!$this->writeProfiles($file, $profiles)) {
                    if ($newAvatar !== "") {
                        @unlink(__DIR__ . "/../assets/" . $newAvatar);
                    }
                    fclose($file);
                    return ["status" => 500, "data" => ["message" => "Could not save your profile."]];
                }
                if ($newAvatar !== "" && preg_match('#^avatars/uploads/profile-[a-f0-9]+\.(jpg|png)$#', $oldAvatar)) {
                    @unlink(__DIR__ . "/../assets/" . $oldAvatar);
                }
            }
            fclose($file);
            $profile["avatar"] = $this->avatar($profile);
            $displayFields = ["user_id", "name", "avatar", "rating", "job_title", "department",
                "organization", "location", "email", "phone", "working_on", "skills"];
            return ["status" => 200, "data" => ["profile" => array_intersect_key($profile, array_flip($displayFields))]];
        }

        fclose($file);
        return ["status" => 404, "data" => ["message" => "Profile not found."]];
    }
}
