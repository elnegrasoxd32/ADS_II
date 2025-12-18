<?php
require_once __DIR__ . '/../config/db.php';

class Jurado
{
    private $conn;
    private $table_name = "juries";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT j.id, j.user_id, u.full_name, u.username, u.role, j.specialty, u.password 
                  FROM " . $this->table_name . " j
                  JOIN users u ON j.user_id = u.id
                  ORDER BY u.full_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $specialty = '', $username = '', $password = '')
    {
        $query = "INSERT INTO " . $this->table_name . " (user_id, specialty, username, password) VALUES (:user_id, :specialty, :username, :password)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':specialty', $specialty);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);

        return $stmt->execute();
    }

    public function update($id, $specialty = '', $username = '', $password = '')
    {
        $query = "UPDATE " . $this->table_name . " SET specialty = :specialty, username = :username, password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':specialty', $specialty);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
?>