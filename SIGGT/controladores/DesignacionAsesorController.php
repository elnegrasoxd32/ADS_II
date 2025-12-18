<?php
require_once __DIR__ . '/../config/db.php';

class DesignacionAsesorController
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar sesión de estudiante
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header("Location: index.php?page=login");
            exit();
        }

        // Obtener datos del estudiante
        $studentData = $this->getStudentData($_SESSION['user_id']);

        // Obtener lista de asesores disponibles
        $asesores = $this->getAsesores();

        // Verificar si está corrigiendo una solicitud
        $requestToCorrect = null;
        $existingDetails = null;
        $existingDocuments = null;

        if (isset($_GET['corregir'])) {
            $requestId = $_GET['corregir'];
            require_once __DIR__ . '/../modelos/Solicitud.php';
            $solicitudModel = new Solicitud();
            $requestToCorrect = $solicitudModel->getById($requestId);

            // Verificar que la solicitud existe, es del estudiante y está observada/rechazada
            if (
                $requestToCorrect &&
                ($requestToCorrect['status'] === 'observed' || $requestToCorrect['status'] === 'rejected') &&
                $requestToCorrect['student_id'] == $studentData['id']
            ) {
                $existingDetails = json_decode($requestToCorrect['details'], true);
                $existingDocuments = $solicitudModel->getDocuments($requestId);
            } else {
                // Si no cumple las condiciones, redirigir
                header("Location: index.php?page=solicitudes");
                exit();
            }
        }

        require_once __DIR__ . '/../vistas/tramites/designacion_asesor.php';
    }

    public function submit()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header("Location: index.php?page=login");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentData = $this->getStudentData($_SESSION['user_id']);
            if (!$studentData) {
                die("Error: Student data not found.");
            }
            $studentId = $studentData['id'];

            // Recopilar datos del formulario
            $details = [
                'comprobante_numero' => $_POST['comprobante_numero'] ?? '',
                'fecha_pago' => $_POST['fecha_pago'] ?? '',
                'doc_identity' => $_POST['doc_identity'] ?? '',
                'razon_social' => $_POST['razon_social'] ?? '',
                'ruc' => $_POST['ruc'] ?? '',
                'representante_nombre' => $_POST['representante_nombre'] ?? '',
                'representante_dni' => $_POST['representante_dni'] ?? '',
                'domicilio' => $_POST['domicilio'] ?? '',
                'distrito' => $_POST['distrito'] ?? '',
                'provincia' => $_POST['provincia'] ?? '',
                'departamento' => $_POST['departamento'] ?? '',
                'celular' => $_POST['celular'] ?? '',
                'modalidad_designacion' => $_POST['modalidad_designacion'] ?? '',
                'asesores_propuestos' => $_POST['asesores_propuestos'] ?? [],
                'tema_tesis' => $_POST['tema_tesis'] ?? '',
                'fundamentacion' => $_POST['fundamentacion'] ?? '',
                'declaracion_jurada' => isset($_POST['declaracion_jurada']) ? 'si' : 'no',
            ];

            require_once __DIR__ . '/../modelos/Solicitud.php';
            $solicitudModel = new Solicitud();

            // Verificar si se está corrigiendo una solicitud existente
            $correctingId = $_POST['correcting_id'] ?? null;

            if ($correctingId) {
                // Actualizar solicitud existente
                $solicitudModel->updateRequest($correctingId, json_encode($details, JSON_UNESCAPED_UNICODE), 'pending');
                $requestId = $correctingId;
            } else {
                // Crear nueva solicitud
                $requestId = $solicitudModel->create($studentId, 'Designación de Asesor', json_encode($details, JSON_UNESCAPED_UNICODE));
            }

            if ($requestId) {
                // Manejo de Archivos
                $baseDir = __DIR__ . '/../';
                $uploadSubDir = 'uploads/solicitudes/' . $requestId . '/';
                $uploadDir = $baseDir . $uploadSubDir;

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $files = ['comprobante_pago', 'firma'];

                foreach ($files as $fileKey) {
                    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                        $tmpName = $_FILES[$fileKey]['tmp_name'];
                        $originalName = $_FILES[$fileKey]['name'];
                        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                        $newFileName = $fileKey . '_' . time() . '.' . $ext;
                        $destination = $uploadDir . $newFileName;

                        if (move_uploaded_file($tmpName, $destination)) {
                            $filePath = $uploadSubDir . $newFileName;
                            $solicitudModel->addDocument($requestId, $fileKey, $filePath, $originalName);
                        }
                    }
                }

                // Redirigir al estado de la solicitud
                header("Location: index.php?page=ver_estado_tramite&id=" . $requestId);
                exit();
            } else {
                die("Error: No se pudo crear la solicitud.");
            }
        }
    }

    private function getStudentData($userId)
    {
        try {
            $query = "SELECT s.*, u.username, u.email 
                      FROM students s 
                      INNER JOIN users u ON s.user_id = u.id 
                      WHERE s.user_id = :user_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting student data: " . $e->getMessage());
            return null;
        }
    }

    private function getAsesores()
    {
        try {
            $query = "SELECT a.id, a.specialty as especialidad, a.department, a.advisor_type, 
                             u.full_name,
                             -- Intentar extraer nombres y apellidos del full_name
                             SUBSTRING_INDEX(SUBSTRING_INDEX(u.full_name, ' ', 1), ' ', -1) as nombres,
                             SUBSTRING_INDEX(SUBSTRING_INDEX(u.full_name, ' ', 2), ' ', -1) as apellido_paterno,
                             SUBSTRING_INDEX(u.full_name, ' ', 3) as apellido_materno
                      FROM advisors a 
                      INNER JOIN users u ON a.user_id = u.id 
                      WHERE a.status = 'active'
                      ORDER BY u.full_name ASC";

            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting asesores: " . $e->getMessage());
            return [];
        }
    }
}
?>