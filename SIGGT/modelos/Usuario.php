<?php
require_once __DIR__ . '/../config/db.php';

class Usuario
{
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $role;
    public $full_name;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password)
    {
        $query = "SELECT id, username, password, role, full_name FROM " . $this->table_name . " WHERE username = :username LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                $this->full_name = $row['full_name'];
                return true;
            } elseif ($password === $row['password']) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                $this->full_name = $row['full_name'];
                return true;
            }
        }
        return false;
    }

    public function create($username, $password, $role, $full_name, $email = null)
    {
        $query = "INSERT INTO " . $this->table_name . " (username, password, role, full_name, email) VALUES (:username, :password, :role, :full_name, :email)";

        $stmt = $this->conn->prepare($query);

        // En producción usar password_hash, aquí lo usamos por defecto
        //$hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($id, $username, $password = null, $full_name = null, $email = null)
    {
        $query = "UPDATE " . $this->table_name . " SET username = :username";

        if ($password) {
            $query .= ", password = :password";
        }
        if ($full_name) {
            $query .= ", full_name = :full_name";
        }
        if ($email !== null) {
            $query .= ", email = :email";
        }

        $query .= " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);

        if ($password) {
            $stmt->bindParam(':password', $password);
        }
        if ($full_name) {
            $stmt->bindParam(':full_name', $full_name);
        }
        if ($email !== null) {
            $stmt->bindParam(':email', $email);
        }

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>