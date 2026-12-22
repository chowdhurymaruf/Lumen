<?php
function accountDatabase()
{
    $db = new mysqli("127.0.0.1", "root", "", "lumen");
    $db->set_charset("utf8mb4");
    return $db;
}
