<?php
require_once __DIR__ . '/../config/db.php';

class TramiteBachillerController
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

        // Verificar si está corrigiendo una solicitud
        $requestToCorrect = null;
        $existingDetails = null;
        $existingDocuments = null;

        if (isset($_GET['corregir'])) {
            $requestId = $_GET['corregir'];
            require_once __DIR__ . '/../modelos/Solicitud.php';
            $solicitudModel = new Solicitud();
            $requestToCorrect = $solicitudModel->getById($requestId);

            // Verificar que la solicitud existe, es del estudiante y está rechazada
            if (
                $requestToCorrect &&
                $requestToCorrect['status'] === 'rejected' &&
                $requestToCorrect['student_code'] === $studentData['student_code']
            ) {
                $existingDetails = json_decode($requestToCorrect['details'], true);
                $existingDocuments = $solicitudModel->getDocuments($requestId);
            } else {
                // Si no cumple las condiciones, redirigir
                header("Location: index.php?page=solicitudes");
                exit();
            }
        }

        require_once __DIR__ . '/../vistas/tramites/bachiller.php';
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
                'fundamentacion' => $_POST['fundamentacion'] ?? '',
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
                $requestId = $solicitudModel->create($studentId, 'Inicio de Trámite', json_encode($details, JSON_UNESCAPED_UNICODE));
            }

            if ($requestId) {
                // Manejo de Archivos
                $baseDir = __DIR__ . '/../';
                $uploadSubDir = 'uploads/solicitudes/' . $requestId . '/';
                $uploadDir = $baseDir . $uploadSubDir;

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $files = ['fotografia', 'practicas', 'certificado_ingles', 'comprobante_pago', 'firma'];

                foreach ($files as $fileKey) {
                    // Mapeo de nombres de archivo del form a la DB
                    $formInputName = $fileKey; // En este caso coinciden, excepto 'certificado_ingles' que es 'certificado_ingles' en form

                    // Ajuste si los nombres difieren. En el HTML: 'fotografia', 'practicas', 'certificado_ingles', 'firma'
                    // En el array $files uso los mismos nombres.

                    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                        $tmpName = $_FILES[$fileKey]['tmp_name'];
                        $originalName = $_FILES[$fileKey]['name'];
                        $extension = pathinfo($originalName, PATHINFO_EXTENSION);

                        // Nombre seguro: timestamp_tipo.ext
                        $fileName = time() . '_' . $fileKey . '.' . $extension;
                        $filePath = $uploadSubDir . $fileName;

                        if (move_uploaded_file($tmpName, $uploadDir . $fileName)) {
                            // Guardar referencia en DB
                            // document_type puede ser un nombre más legible
                            $docTypeReadable = ucfirst($fileKey); // Fotografia, Practicas...
                            $solicitudModel->addDocument($requestId, $docTypeReadable, $filePath, $originalName);
                        }
                    }
                }

                // Redireccionar con éxito
                header("Location: index.php?page=solicitudes&success=1");
                exit();
            } else {
                echo "Error al crear la solicitud.";
            }

        } else {
            header("Location: index.php?page=tramite_bachiller");
            exit();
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
}
?>