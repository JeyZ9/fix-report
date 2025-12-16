<?php
require_once __DIR__ . '/../core/database.php';

class Report
{
    private $db;
    public function __construct()
    {
        $this->db = Database::connect();
    }
    public function all()
    {
        return $this->db->query("
                SELECT r.`id`, r.`name`, dt.name AS type, r.`description`, rs.name AS status FROM `reports` r join device_type dt ON dt.id=r.type_id 
join report_status rs ON rs.id=r.status_id 
            ");
    }

    public function find($id)
    {
        return $this->db->query("
            SELECT r.`id`, r.`name`, dt.name, r.`description`, rs.name FROM reports WHERE id = $id")->fetch_assoc();
    }
    public function create($data)
    {
        $sql = "INSERT INTO reports (id,name,type_id,description,status_id)
            VALUES ('{$data['id']}','{$data['name']}','{$data['type_id']}','{$data['description']}',1)";
        return $this->db->query($sql);
    }
    public function updateStatus($id, $data)
    {
        $sql = "UPDATE reports SET status_id = '{$data['status_id']}' WHERE id = $id";
        return $this->db->query($sql);
    }
    public function update($id, $data)
    {
        $sql = "UPDATE reports SET type_id = '{$data['type_id']}', description = '{$data['description']}' WHERE id = $id";
        return $this->db->query($sql);
    }
    public function delete($id)
    {
        return $this->db->query("DELETE FROM reports WHERE id = $id");
    }
}

?>