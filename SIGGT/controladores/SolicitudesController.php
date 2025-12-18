<?php
require_once __DIR__ . '/../config/db.php';

class SolicitudesController
{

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
        require_once __DIR__ . '/../modelos/Estudiante.php';
        $estudianteModel = new Estudiante();
        $studentData = $estudianteModel->getByUserId($_SESSION['user_id']);

        // Verificar si ya tiene una solicitud de bachiller
        require_once __DIR__ . '/../modelos/Solicitud.php';
        $solicitudModel = new Solicitud();
        $bachillerRequest = $solicitudModel->getByStudentAndType($studentData['id'], 'Inicio de Trámite');

        // Verificar si ya tiene una solicitud de designación de asesor
        $asesorRequest = $solicitudModel->getByStudentAndType($studentData['id'], 'Designación de Asesor');

        require_once __DIR__ . '/../vistas/solicitudes/index.php';
    }

    public function verEstado()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar sesión de estudiante
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header("Location: index.php?page=login");
            exit();
        }

        // Obtener ID de la solicitud
        $requestId = $_GET['id'] ?? null;

        if (!$requestId) {
            header("Location: index.php?page=solicitudes");
            exit();
        }

        // Obtener detalles de la solicitud
        require_once __DIR__ . '/../modelos/Solicitud.php';
        $solicitudModel = new Solicitud();
        $request = $solicitudModel->getById($requestId);

        if (!$request) {
            header("Location: index.php?page=solicitudes");
            exit();
        }

        // Obtener documentos adjuntos
        $documents = $solicitudModel->getDocuments($requestId);

        require_once __DIR__ . '/../vistas/solicitudes/estado.php';
    }
}
?>