<?php
require_once __DIR__ . '/../config/db.php';

class Administrador
{
    private $conn;
    private $table_name = "users";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT id, full_name, username, role, password 
                  FROM " . $this->table_name . " 
                  WHERE role = 'admin'
                  ORDER BY full_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>