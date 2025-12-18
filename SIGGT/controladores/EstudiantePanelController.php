<?php
require_once 'modelos/Usuario.php';

class EstudiantePanelController
{

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header('Location: index.php?page=login');
            exit();
        }

        // Redirigir a la vista de solicitudes unificada
        header('Location: index.php?page=solicitudes');
        exit();
    }

    public function requests()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header('Location: index.php?page=login');
            exit();
        }

        // Redirigir a la vista de solicitudes unificada
        header('Location: index.php?page=solicitudes');
        exit();
    }

    public function kanban()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header('Location: index.php?page=login');
            exit();
        }
        $page_title = "Tablero Kanban";
        $page_content = "Gestiona el avance de tu tesis con metodología Kanban.";
        require_once 'vistas/estudiante_panel/placeholder.php';
    }

    public function messages()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header('Location: index.php?page=login');
            exit();
        }
        $page_title = "Mensajes";
        $page_content = "Comunícate con tus asesores y compañeros.";
        require_once 'vistas/estudiante_panel/placeholder.php';
    }
}
?>