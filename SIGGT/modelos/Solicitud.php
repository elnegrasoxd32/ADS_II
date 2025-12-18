<?php
require_once __DIR__ . '/../config/db.php';

class Solicitud
{
    private $conn;
    private $table = 'requests';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener solicitudes por tipo, con filtro opcional por carrera (Escuela)
    public function getByType($request_type, $career = null)
    {
        $query = 'SELECT 
                    r.id,
                    r.request_type,
                    r.status,
                    r.submission_date,
                    s.nombres, 
                    s.apellido_paterno, 
                    s.apellido_materno, 
                    s.student_code,
                    s.career
                  FROM ' . $this->table . ' r
                  JOIN students s ON r.student_id = s.id
                  WHERE r.request_type = :request_type';

        if ($career) {
            $query .= ' AND s.career = :career';
        }

        $query .= ' ORDER BY r.submission_date DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':request_type', $request_type);

        if ($career) {
            $stmt->bindParam(':career', $career);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todas las solicitudes
    public function getAll()
    {
        $query = 'SELECT 
                    r.id,
                    r.request_type,
                    r.status,
                    r.submission_date,
                    s.nombres, 
                    s.apellido_paterno, 
                    s.apellido_materno, 
                    s.student_code,
                    s.career
                  FROM ' . $this->table . ' r
                  JOIN students s ON r.student_id = s.id
                  ORDER BY r.submission_date DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($student_id, $request_type, $details)
    {
        $query = "INSERT INTO " . $this->table . " 
                  (student_id, request_type, status, details, submission_date) 
                  VALUES 
                  (:student_id, :request_type, 'pending', :details, NOW())";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':request_type', $request_type);
        $stmt->bindParam(':details', $details);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function addDocument($request_id, $document_type, $file_path, $original_name)
    {
        $query = "INSERT INTO request_documents 
                  (request_id, document_type, file_path, original_name, uploaded_at) 
                  VALUES 
                  (:request_id, :document_type, :file_path, :original_name, NOW())";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':request_id', $request_id);
        $stmt->bindParam(':document_type', $document_type);
        $stmt->bindParam(':file_path', $file_path);
        $stmt->bindParam(':original_name', $original_name);

        return $stmt->execute();
    }

    public function getById($id)
    {
        $query = 'SELECT 
                    r.id,
                    r.request_type,
                    r.status,
                    r.submission_date,
                    r.details,
                    s.nombres, 
                    s.apellido_paterno, 
                    s.apellido_materno, 
                    s.student_code,
                    s.career,
                    s.email,
                    s.telefono,
                    s.dni,
                    s.direccion
                  FROM ' . $this->table . ' r
                  JOIN students s ON r.student_id = s.id
                  WHERE r.id = :id
                  LIMIT 1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDocuments($request_id)
    {
        $query = 'SELECT * FROM request_documents WHERE request_id = :request_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':request_id', $request_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener solicitud por estudiante y tipo
    public function getByStudentAndType($student_id, $request_type)
    {
        $query = 'SELECT 
                    r.id,
                    r.request_type,
                    r.status,
                    r.submission_date,
                    r.details
                  FROM ' . $this->table . ' r
                  WHERE r.student_id = :student_id 
                  AND r.request_type = :request_type
                  ORDER BY r.submission_date DESC
                  LIMIT 1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':request_type', $request_type);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar estado de solicitud
    public function updateStatus($request_id, $status)
    {
        $query = 'UPDATE ' . $this->table . ' 
                  SET status = :status 
                  WHERE id = :request_id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':request_id', $request_id);

        return $stmt->execute();
    }

    // Actualizar estado con observaciones
    public function updateStatusWithObservation($request_id, $status, $observation)
    {
        // Obtener detalles actuales
        $currentRequest = $this->getById($request_id);
        $details = json_decode($currentRequest['details'], true) ?? [];

        // Agregar observación
        $details['observation'] = $observation;
        $details['observation_date'] = date('Y-m-d H:i:s');

        $newDetails = json_encode($details, JSON_UNESCAPED_UNICODE);

        $query = 'UPDATE ' . $this->table . ' 
                  SET status = :status, details = :details
                  WHERE id = :request_id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':details', $newDetails);
        $stmt->bindParam(':request_id', $request_id);

        return $stmt->execute();
    }

    // Actualizar solicitud completa (para correcciones)
    public function updateRequest($request_id, $details, $status)
    {
        $query = 'UPDATE ' . $this->table . ' 
                  SET details = :details, status = :status, submission_date = NOW()
                  WHERE id = :request_id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':request_id', $request_id);

        return $stmt->execute();
    }

    // Actualizar solo los detalles de una solicitud
    public function updateDetails($request_id, $details)
    {
        $detailsJson = is_array($details) ? json_encode($details, JSON_UNESCAPED_UNICODE) : $details;

        $query = 'UPDATE ' . $this->table . ' 
                  SET details = :details
                  WHERE id = :request_id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':details', $detailsJson);
        $stmt->bindParam(':request_id', $request_id);

        return $stmt->execute();
    }
}
?>