<?php
require_once __DIR__ . '/../config/db.php';

class Escuela
{
    private $conn;
    private $table_name = "schools";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT s.id, s.user_id, s.school_name, s.faculty, u.username, u.password 
                  FROM " . $this->table_name . " s
                  JOIN users u ON s.user_id = u.id
                  ORDER BY s.school_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $school_name, $faculty)
    {
        $query = "INSERT INTO " . $this->table_name . " (user_id, school_name, faculty) VALUES (:user_id, :school_name, :faculty)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':school_name', $school_name);
        $stmt->bindParam(':faculty', $faculty);

        return $stmt->execute();
    }

    public function update($id, $school_name, $faculty)
    {
        $query = "UPDATE " . $this->table_name . " SET school_name = :school_name, faculty = :faculty WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':school_name', $school_name);
        $stmt->bindParam(':faculty', $faculty);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function getByUserId($user_id)
    {
        $query = "SELECT s.id, s.user_id, s.school_name, s.faculty 
                  FROM " . $this->table_name . " s
                  WHERE s.user_id = :user_id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>