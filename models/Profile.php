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
        if (!is_array($profiles)) {
            return null;
        }
        return $profiles;
    }

    public function writeProfiles($file, array $profiles): bool
    {
        $json = json_encode($profiles, JSON_PRETTY_PRINT);
        if ($json === false || !rewind($file)) {
            return false;
        }
        $length = strlen($json);
        if (fwrite($file, $json) !== $length) {
            return false;
        }
        // Remove any leftover text when the new JSON is shorter.
        if (!ftruncate($file, $length)) {
            return false;
        }
        return fflush($file);
    }

    public function create($id, $name)
    {
        return ["user_id" => $id, "name" => $name];
    }

    private function avatar($person)
    {
        $path = "";
        if (isset($person["avatar"])) {
            $path = $person["avatar"];
        }
        if ($path !== "" && is_file(__DIR__ . "/../assets/" . $path)) {
            return "assets/" . $path;
        }
        return "assets/icons/profile.png";
    }

    public function search($name, $viewer)
    {
        return $this->members(null, $name, $viewer);
    }

    public function find($id, $viewer)
    {
        $matches = $this->members($id, null, $viewer);
        if ($matches === null) {
            return null;
        }
        if (isset($matches[0])) {
            return $matches[0];
        }
        return [];
    }

    private function members($id, $name, $viewer)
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
            $memberId = "";
            if (isset($person["user_id"])) {
                $memberId = $person["user_id"];
            }
            $own = $this->isOwner($person, $viewer);
            // Keep legacy email addresses out of public URLs.
            if ($memberId === "" || stripos($memberId, "legacy:") === 0) {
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

    private function isOwner($profile, $viewer)
    {
        if (isset($profile["user_id"]) && $profile["user_id"] !== "") {
            return $profile["user_id"] === $viewer["user_id"];
        }
        // Older profiles may only have an email.
        return $viewer["legacy_email"] !== "" && isset($profile["email"])
            && $profile["email"] === $viewer["legacy_email"];
    }

    private function error($status, $message)
    {
        return ["status" => $status, "data" => ["message" => $message]];
    }

    private function displayProfile($profile)
    {
        $profile["avatar"] = $this->avatar($profile);
        $fields = ["user_id", "name", "avatar", "rating", "job_title", "department",
            "organization", "location", "email", "phone", "working_on", "skills"];
        $data = [];
        foreach ($fields as $field) {
            if (array_key_exists($field, $profile)) {
                $data[$field] = $profile[$field];
            }
        }
        return ["status" => 200, "data" => ["profile" => $data]];
    }

    public function own($viewer)
    {
        return $this->account($viewer);
    }

    private function readLines($text)
    {
        $items = [];
        foreach (explode("\n", $text) as $line) {
            $line = trim($line);
            if ($line !== "") {
                $items[] = $line;
            }
        }
        return $items;
    }

    public function update($viewer, $input, $photo, $multipart)
    {
        $updates = [];
        $limits = ["name" => 120, "job_title" => 120, "department" => 120,
            "organization" => 120, "location" => 120, "email" => 254, "phone" => 40];
        foreach ($limits as $key => $limit) {
            $value = "";
            if (isset($input[$key])) {
                $value = $input[$key];
            }
            if (!is_string($value) || mb_strlen(trim($value), "UTF-8") > $limit) {
                return $this->error(422, "Check the length and format of your profile details.");
            }
            $updates[$key] = trim($value);
        }
        if ($updates["name"] === "") {
            return $this->error(422, "Enter your name.");
        }
        if (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $updates["name"])) {
            return $this->error(422, "Use only letters, spaces, periods, hyphens and apostrophes in your name.");
        }
        if ($updates["email"] !== "" && !filter_var($updates["email"], FILTER_VALIDATE_EMAIL)) {
            return $this->error(422, "Enter a valid contact email.");
        }
        if ($updates["phone"] !== ""
            && (!preg_match('/^\+?[\d(). -]+$/', $updates["phone"]) || !preg_match('/\d/', $updates["phone"]))) {
            return $this->error(422, "Enter a valid phone number.");
        }

        foreach (["working_on", "skills"] as $key) {
            $items = [];
            if (isset($input[$key])) {
                $items = $input[$key];
            }
            if ($multipart && is_string($items)) {
                $items = $this->readLines($items);
            }
            if (!is_array($items) || count($items) > 30) {
                return $this->error(422, "Enter up to 30 projects and 30 skills.");
            }
            $updates[$key] = [];
            foreach ($items as $item) {
                if (!is_string($item) || mb_strlen(trim($item), "UTF-8") > 120) {
                    return $this->error(422, "Keep each project or skill within 120 characters.");
                }
                if (trim($item) !== "") {
                    $updates[$key][] = trim($item);
                }
            }
        }

        return $this->updateWithPhoto($viewer, $updates, $photo);
    }

    private function updateWithPhoto($viewer, $updates, $photo)
    {
        if ($photo === null || $photo["error"] === UPLOAD_ERR_NO_FILE) {
            return $this->account($viewer, $updates);
        }
        if ($photo["error"] !== UPLOAD_ERR_OK || $photo["size"] < 1 || $photo["size"] > 2 * 1024 * 1024) {
            return $this->error(422, "Choose a JPG or PNG photo up to 2 MB.");
        }
        $image = @getimagesize($photo["tmp_name"]);
        $imageType = "";
        if (isset($image["mime"])) {
            $imageType = $image["mime"];
        }
        if ($imageType === "image/jpeg") {
            $photo["extension"] = "jpg";
        } elseif ($imageType === "image/png") {
            $photo["extension"] = "png";
        } else {
            return $this->error(422, "This file could not be read as a JPEG or PNG. Open it in an image editor and export it as JPG or PNG, then try again.");
        }
        return $this->account($viewer, $updates, $photo);
    }

    private function account($viewer, $updates = null, $photo = null)
    {
        if ($updates === null) {
            $file = $this->openProfiles(LOCK_SH);
        } else {
            $file = $this->openProfiles(LOCK_EX);
        }
        if (!$file) {
            return $this->error(500, "Could not open profile storage.");
        }
        $profiles = $this->readProfiles($file);
        if ($profiles === null) {
            fclose($file);
            return $this->error(500, "Could not read profile storage.");
        }

        $index = null;
        foreach ($profiles as $key => $person) {
            if ($this->isOwner($person, $viewer)) {
                $index = $key;
                break;
            }
        }
        if ($index === null) {
            if ($viewer["legacy_email"] === "") {
                fclose($file);
                return $this->error(404, "Profile not found.");
            }
            $profiles[] = ["name" => $viewer["legacy_name"]];
            $index = array_key_last($profiles);
        }
        $profiles[$index]["user_id"] = $viewer["user_id"];
        if ($updates === null) {
            fclose($file);
            return $this->displayProfile($profiles[$index]);
        }

        $result = $this->saveProfile($file, $profiles, $index, $updates, $photo);
        fclose($file);
        return $result;
    }

    private function saveProfile($file, $profiles, $index, $updates, $photo)
    {
        $oldAvatar = "";
        if (isset($profiles[$index]["avatar"])) {
            $oldAvatar = $profiles[$index]["avatar"];
        }
        if ($photo !== null) {
            $directory = __DIR__ . "/../assets/avatars/uploads";
            if (!is_dir($directory) && !@mkdir($directory) && !is_dir($directory)) {
                return $this->error(500, "Could not open photo storage.");
            }
            $filename = uniqid("profile-") . "." . $photo["extension"];
            if (!move_uploaded_file($photo["tmp_name"], $directory . "/" . $filename)) {
                return $this->error(500, "Could not save the profile photo.");
            }
            $updates["avatar"] = "avatars/uploads/" . $filename;
        }
        foreach ($updates as $field => $value) {
            $profiles[$index][$field] = $value;
        }
        if (!$this->writeProfiles($file, $profiles)) {
            if ($photo !== null) {
                @unlink($directory . "/" . $filename);
            }
            return $this->error(500, "Could not save your profile.");
        }
        // Only remove a previous upload after the new profile is saved.
        if ($photo !== null && preg_match('#^avatars/uploads/profile-[a-f0-9]+\.(jpg|png)$#', $oldAvatar)) {
            @unlink(__DIR__ . "/../assets/" . $oldAvatar);
        }
        return $this->displayProfile($profiles[$index]);
    }
}
