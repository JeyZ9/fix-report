<?php
require_once __DIR__ . '/../core/database.php';

class Device
{
    public function all()
    {
        $db = Database::connect();
        return $db->query("SELECT * FROM device_type");
    }
}