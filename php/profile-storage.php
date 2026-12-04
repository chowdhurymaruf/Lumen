<?php

function openProfiles(int $lock)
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

function readProfiles($file): ?array
{
    $profiles = json_decode(stream_get_contents($file), true);
    return is_array($profiles) ? $profiles : null;
}

function writeProfiles($file, array $profiles): bool
{
    $json = json_encode($profiles, JSON_PRETTY_PRINT);
    return $json !== false
        && rewind($file)
        && fwrite($file, $json) === strlen($json)
        && ftruncate($file, strlen($json))
        && fflush($file);
}
