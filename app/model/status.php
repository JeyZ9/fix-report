<?php
require_once __DIR__ . '/../core/database.php';

class Status
{
    public function all()
    {
        $db = Database::connect();
        return $db->query("SELECT * FROM report_status");
    }
}