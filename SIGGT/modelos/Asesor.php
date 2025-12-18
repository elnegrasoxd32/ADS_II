<?php
require_once __DIR__ . '/../config/db.php';

class Asesor
{
    private $conn;
    private $table_name = "advisors";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT a.id, a.user_id, u.full_name, u.username, u.password, a.specialty, a.department, a.status 
                  FROM " . $this->table_name . " a
                  JOIN users u ON a.user_id = u.id
                  ORDER BY u.full_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $specialty, $department, $advisor_type = 'contratado')
    {
        $query = "INSERT INTO " . $this->table_name . " (user_id, specialty, department, advisor_type, status) 
                  VALUES (:user_id, :specialty, :department, :advisor_type, 'active')";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':specialty', $specialty);
        $stmt->bindParam(':department', $department);
        $stmt->bindParam(':advisor_type', $advisor_type);

        return $stmt->execute();
    }

    public function update($id, $specialty, $department, $advisor_type = null)
    {
        if ($advisor_type) {
            $query = "UPDATE " . $this->table_name . " 
                      SET specialty = :specialty, department = :department, advisor_type = :advisor_type 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':advisor_type', $advisor_type);
        } else {
            $query = "UPDATE " . $this->table_name . " 
                      SET specialty = :specialty, department = :department 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
        }

        $stmt->bindParam(':specialty', $specialty);
        $stmt->bindParam(':department', $department);
        $stmt->bindParam(':id', $id);

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function getByUserId($user_id)
    {
        $query = "SELECT a.id, a.user_id, u.full_name, a.status 
                  FROM " . $this->table_name . " a
                  JOIN users u ON a.user_id = u.id
                  WHERE a.user_id = :user_id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($user_id, $status)
    {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
}
?>