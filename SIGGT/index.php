<?php
// Enrutador Principal (Front Controller)

// Configuración de errores para desarrollo (desactivar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'controladores/LoginController.php';
require_once 'controladores/DashboardController.php';
require_once 'controladores/EscuelasController.php';
require_once 'controladores/JuradosController.php';
require_once 'controladores/AsesoresController.php';
require_once 'controladores/EstudiantesController.php';
require_once 'controladores/AdminsController.php';
require_once 'controladores/SolicitudesController.php';
require_once 'controladores/TramiteBachillerController.php';
require_once 'controladores/DesignacionAsesorController.php';
require_once 'controladores/AsesoresEstudianteController.php';

// Obtener la acción solicitada
$page = $_GET['page'] ?? 'login';

// Instanciar controladores
$loginController = new LoginController();
$dashboardController = new DashboardController();
$escuelasController = new EscuelasController();
$juradosController = new JuradosController();
$asesoresController = new AsesoresController();
$estudiantesController = new EstudiantesController();
$adminsController = new AdminsController();
$solicitudesController = new SolicitudesController();
$tramiteBachillerController = new TramiteBachillerController();
$designacionAsesorController = new DesignacionAsesorController();
$asesoresEstudianteController = new AsesoresEstudianteController();

// Enrutamiento
switch ($page) {
    case 'login':
        $loginController->index();
        break;

    case 'auth':
        $loginController->login();
        break;

    case 'logout':
        $loginController->logout();
        break;

    case 'dashboard':
        $dashboardController->index();
        break;

    case 'escuelas':
        $escuelasController->index();
        break;

    case 'jurados':
        $juradosController->index();
        break;

    case 'asesores':
        $asesoresController->index();
        break;

    case 'estudiantes':
        $estudiantesController->index();
        break;

    case 'admins':
        $adminsController->index();
        break;

    case 'solicitudes':
        $solicitudesController->index();
        break;

    case 'tramite_bachiller':
        if (isset($_GET['action']) && $_GET['action'] === 'submit') {
            $tramiteBachillerController->submit();
        } else {
            $tramiteBachillerController->index();
        }
        break;

    case 'designacion_asesor':
        if (isset($_GET['action']) && $_GET['action'] === 'submit') {
            $designacionAsesorController->submit();
        } else {
            $designacionAsesorController->index();
        }
        break;

    case 'asesores_estudiante':
        $asesoresEstudianteController->index();
        break;

    case 'advisor_dashboard':
        require_once 'controladores/AsesorPanelController.php';
        $asesorPanelController = new AsesorPanelController();
        $asesorPanelController->index();
        break;

    case 'advisor_availability':
        require_once 'controladores/AsesorPanelController.php';
        $asesorPanelController = new AsesorPanelController();
        $asesorPanelController->disponibilidad();
        break;

    case 'advisor_update_status':
        require_once 'controladores/AsesorPanelController.php';
        $asesorPanelController = new AsesorPanelController();
        $asesorPanelController->update_status();
        break;

    case 'student_dashboard':
        require_once 'controladores/EstudiantePanelController.php';
        $estudiantePanelController = new EstudiantePanelController();
        $estudiantePanelController->index();
        break;

    case 'student_requests':
        require_once 'controladores/EstudiantePanelController.php';
        $estudiantePanelController = new EstudiantePanelController();
        $estudiantePanelController->requests();
        break;

    case 'student_kanban':
        require_once 'controladores/EstudiantePanelController.php';
        $estudiantePanelController = new EstudiantePanelController();
        $estudiantePanelController->kanban();
        break;

    case 'student_messages':
        require_once 'controladores/EstudiantePanelController.php';
        $estudiantePanelController = new EstudiantePanelController();
        $estudiantePanelController->messages();
        break;

    case 'school_dashboard':
        require_once 'controladores/EscuelaPanelController.php';
        $escuelaPanelController = new EscuelaPanelController();
        $escuelaPanelController->index();
        break;

    case 'school_requests':
        require_once 'controladores/EscuelaPanelController.php';
        $escuelaPanelController = new EscuelaPanelController();
        $escuelaPanelController->requests();
        break;

    case 'school_requests_list':
        require_once 'controladores/EscuelaPanelController.php';
        $escuelaPanelController = new EscuelaPanelController();
        $escuelaPanelController->ver_solicitantes();
        break;

    case 'school_request_detail':
        require_once 'controladores/EscuelaPanelController.php';
        $escuelaPanelController = new EscuelaPanelController();
        $escuelaPanelController->ver_detalle();
        break;

    case 'ver_estado_tramite':
        $solicitudesController->verEstado();
        break;

    default:
        $loginController->index();
        break;
}
?>