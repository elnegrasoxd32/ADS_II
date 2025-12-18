<?php
require_once __DIR__ . '/../modelos/Asesor.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class AsesoresController
{

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit();
        }

        // Handle POST actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                if ($_POST['action'] === 'create') {
                    $this->store();
                    return;
                } elseif ($_POST['action'] === 'update') {
                    $this->update();
                    return;
                } elseif ($_POST['action'] === 'delete') {
                    $this->destroy();
                    return;
                }
            }
        }

        $asesorModel = new Asesor();
        $asesores = $asesorModel->getAll();

        // Get schools for department dropdown
        require_once __DIR__ . '/../modelos/Escuela.php';
        $escuelaModel = new Escuela();
        $escuelas = $escuelaModel->getAll();

        require_once __DIR__ . '/../vistas/asesores/index.php';
    }

    private function store()
    {
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? ''; // Usuario / DNI
        $department = $_POST['department'] ?? ''; // Carrera Profesional
        $specialty = $_POST['specialty'] ?? ''; // Especialidad
        $password = $_POST['password'] ?? '';

        // Basic validation
        if (empty($full_name) || empty($username) || empty($password)) {
            header("Location: index.php?page=asesores&error=missing_fields");
            exit();
        }

        $usuarioModel = new Usuario();
        // Create user with role 'advisor'
        $user_id = $usuarioModel->create($username, $password, 'advisor', $full_name);

        if ($user_id) {
            $asesorModel = new Asesor();
            if ($asesorModel->create($user_id, $specialty, $department)) {
                header("Location: index.php?page=asesores&success=created");
                exit();
            }
        }

        header("Location: index.php?page=asesores&error=creation_failed");
        exit();
    }

    private function update()
    {
        $id = $_POST['id'] ?? null; // Asesor ID
        $user_id = $_POST['user_id'] ?? null;
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? '';
        $department = $_POST['department'] ?? '';
        $specialty = $_POST['specialty'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($id) || empty($user_id) || empty($full_name) || empty($username)) {
            header("Location: index.php?page=asesores&error=missing_fields_update");
            exit();
        }

        $asesorModel = new Asesor();
        $usuarioModel = new Usuario();

        // Update Asesor Data
        $asesorUpdated = $asesorModel->update($id, $specialty, $department);

        // Update User Data
        $userUpdated = $usuarioModel->update($user_id, $username, !empty($password) ? $password : null, $full_name);

        if ($asesorUpdated && $userUpdated) {
            header("Location: index.php?page=asesores&success=updated");
            exit();
        }

        header("Location: index.php?page=asesores&error=update_failed");
        exit();
    }

    private function destroy()
    {
        $user_id = $_POST['user_id'] ?? null;

        if (empty($user_id)) {
            header("Location: index.php?page=asesores&error=missing_id_delete");
            exit();
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->delete($user_id)) {
            header("Location: index.php?page=asesores&success=deleted");
            exit();
        }

        header("Location: index.php?page=asesores&error=delete_failed");
        exit();
    }
}
?>