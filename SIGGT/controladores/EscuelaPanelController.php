<?php
require_once 'modelos/Usuario.php';

class EscuelaPanelController
{

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'school') {
            header('Location: index.php?page=login');
            exit();
        }

        // Datos del usuario para la vista
        $current_user = $_SESSION['full_name'];

        require_once 'vistas/escuela_panel/index.php';
    }

    public function requests()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'school') {
            header('Location: index.php?page=login');
            exit();
        }

        // Aquí podríamos cargar conteos reales de solicitudes en el futuro

        require_once 'vistas/escuela_panel/solicitudes.php';
    }

    public function ver_solicitantes()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'school') {
            header('Location: index.php?page=login');
            exit();
        }

        $tipo_solicitud = $_GET['type'] ?? '';
        $titulo_pagina = "Lista de Solicitantes";

        // Mapear el slug de la URL a un nombre legible
        switch ($tipo_solicitud) {
            case 'inicio_tramite_bachiller':
                $titulo_pagina = "Solicitud de Inicio de Trámite (Bachiller)";
                $db_type = 'Inicio de Trámite'; // Valor en DB
                break;
            case 'designacion_asesor':
                $titulo_pagina = "Propuesta / Designación de Asesor";
                $db_type = 'Designación de Asesor'; // Valor en DB
                break;
            default:
                $db_type = $tipo_solicitud;
        }

        require_once 'modelos/Solicitud.php';
        require_once 'modelos/Escuela.php';

        $escuelaModel = new Escuela();
        $schoolData = $escuelaModel->getByUserId($_SESSION['user_id']);

        // El nombre de la escuela/carrera para filtrar
        $schoolName = $schoolData['school_name'] ?? null;

        $solicitudModel = new Solicitud();

        // Pasar el nombre de la escuela como filtro
        $solicitudes = $solicitudModel->getByType($db_type, $schoolName);



        require_once 'vistas/escuela_panel/ver_solicitantes.php';
    }

    public function ver_detalle()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'school') {
            header('Location: index.php?page=login');
            exit();
        }

        $request_id = $_GET['id'] ?? null;
        if (!$request_id) {
            header('Location: index.php?page=school_dashboard');
            exit();
        }

        require_once 'modelos/Solicitud.php';
        $solicitudModel = new Solicitud();

        // Procesar acciones POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'approve') {
                // Aprobar la solicitud
                $solicitudModel->updateStatus($request_id, 'approved');

                // Si hay asesores designados, guardarlos en los detalles
                if (isset($_POST['asesores_designados']) && !empty($_POST['asesores_designados'])) {
                    $solicitud = $solicitudModel->getById($request_id);
                    $details = json_decode($solicitud['details'], true) ?? [];
                    $details['asesores_designados'] = $_POST['asesores_designados'];
                    $details['fecha_designacion'] = date('Y-m-d H:i:s');

                    // Actualizar los detalles de la solicitud usando método del modelo
                    $solicitudModel->updateDetails($request_id, $details);
                }

                header('Location: index.php?page=school_request_detail&id=' . $request_id . '&success=approved');
                exit();
            } elseif ($action === 'observe') {
                // Enviar observaciones (marcar como observado)
                $observation = $_POST['observation'] ?? '';
                $solicitudModel->updateStatusWithObservation($request_id, 'observed', $observation);
                header('Location: index.php?page=school_request_detail&id=' . $request_id . '&success=observed');
                exit();
            }
        }

        $solicitud = $solicitudModel->getById($request_id);
        $documentos = $solicitudModel->getDocuments($request_id);

        if (!$solicitud) {
            // Solicitud no encontrada (o no pertenece a la escuela, si agregamos validación)
            header('Location: index.php?page=school_requests');
            exit();
        }

        // Decodificar JSON de detalles
        $detalles = json_decode($solicitud['details'], true);

        // Obtener lista de asesores disponibles (para designación)
        $asesores = [];
        if ($solicitud['request_type'] === 'Designación de Asesor') {
            require_once 'modelos/Asesor.php';
            $asesorModel = new Asesor();
            $asesores = $asesorModel->getAll(); // Obtener todos los asesores activos
        }

        require_once 'vistas/escuela_panel/ver_detalle_solicitud.php';
    }
}
?>