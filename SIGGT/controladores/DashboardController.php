<?php
require_once __DIR__ . '/../config/db.php';

class DashboardController
{

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar sesión
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }

        $role = $_SESSION['role'];

        // Redirigir según el rol
        switch ($role) {
            case 'admin':
                require_once __DIR__ . '/../vistas/dashboard_admin.php';
                break;
            case 'student':
                require_once __DIR__ . '/../vistas/dashboard_student.php';
                break;
            default:
                require_once __DIR__ . '/../vistas/dashboard_admin.php'; // Default fallback
                break;
        }
    }
}
?>