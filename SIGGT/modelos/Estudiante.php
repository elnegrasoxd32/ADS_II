<?php
require_once __DIR__ . '/../config/db.php';

class Estudiante
{
    private $conn;
    private $table_name = "students";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT 
                    e.id, 
                    e.user_id, 
                    e.student_code,
                    e.apellido_paterno,
                    e.apellido_materno,
                    e.nombres,
                    e.dni,
                    e.username,
                    e.password,
                    e.email,
                    e.telefono,
                    e.direccion,
                    e.distrito,
                    e.provincia,
                    e.departamento,
                    e.career,
                    e.current_semester,
                    u.full_name
                  FROM " . $this->table_name . " e
                  JOIN users u ON e.user_id = u.id
                  ORDER BY e.apellido_paterno, e.apellido_materno, e.nombres ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $data)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, student_code, apellido_paterno, apellido_materno, nombres, dni, username, password, 
                   email, telefono, direccion, distrito, provincia, departamento, career, current_semester) 
                  VALUES 
                  (:user_id, :student_code, :apellido_paterno, :apellido_materno, :nombres, :dni, :username, :password,
                   :email, :telefono, :direccion, :distrito, :provincia, :departamento, :career, :current_semester)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':student_code', $data['student_code']);
        $stmt->bindParam(':apellido_paterno', $data['apellido_paterno']);
        $stmt->bindParam(':apellido_materno', $data['apellido_materno']);
        $stmt->bindParam(':nombres', $data['nombres']);
        $stmt->bindParam(':dni', $data['dni']);
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':password', $data['password']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':distrito', $data['distrito']);
        $stmt->bindParam(':provincia', $data['provincia']);
        $stmt->bindParam(':departamento', $data['departamento']);
        $stmt->bindParam(':career', $data['career']);
        $stmt->bindParam(':current_semester', $data['current_semester']);

        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET student_code = :student_code,
                      apellido_paterno = :apellido_paterno,
                      apellido_materno = :apellido_materno,
                      nombres = :nombres,
                      dni = :dni,
                      username = :username,
                      password = :password,
                      email = :email,
                      telefono = :telefono,
                      direccion = :direccion,
                      distrito = :distrito,
                      provincia = :provincia,
                      departamento = :departamento,
                      career = :career,
                      current_semester = :current_semester
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_code', $data['student_code']);
        $stmt->bindParam(':apellido_paterno', $data['apellido_paterno']);
        $stmt->bindParam(':apellido_materno', $data['apellido_materno']);
        $stmt->bindParam(':nombres', $data['nombres']);
        $stmt->bindParam(':dni', $data['dni']);
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':password', $data['password']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':distrito', $data['distrito']);
        $stmt->bindParam(':provincia', $data['provincia']);
        $stmt->bindParam(':departamento', $data['departamento']);
        $stmt->bindParam(':career', $data['career']);
        $stmt->bindParam(':current_semester', $data['current_semester']);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function getByUserId($user_id)
    {
        $query = "SELECT 
                    e.id, 
                    e.user_id, 
                    e.student_code,
                    e.apellido_paterno,
                    e.apellido_materno,
                    e.nombres,
                    e.dni,
                    e.username,
                    e.password,
                    e.email,
                    e.telefono,
                    e.direccion,
                    e.distrito,
                    e.provincia,
                    e.departamento,
                    e.career,
                    e.current_semester,
                    u.full_name
                  FROM " . $this->table_name . " e
                  JOIN users u ON e.user_id = u.id
                  WHERE e.user_id = :user_id
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>