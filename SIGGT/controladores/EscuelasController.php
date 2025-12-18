<?php
require_once __DIR__ . '/../modelos/Escuela.php';
require_once __DIR__ . '/../modelos/Usuario.php'; // Required to create the user first

class EscuelasController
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

        $escuelaModel = new Escuela();
        $escuelas = $escuelaModel->getAll();

        require_once __DIR__ . '/../vistas/escuelas/index.php';
    }

    private function store()
    {
        $school_name = $_POST['school_name'] ?? '';
        $faculty = $_POST['faculty'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($school_name) || empty($faculty) || empty($username) || empty($password)) {
            header("Location: index.php?page=escuelas&error=missing_fields");
            exit();
        }

        $usuarioModel = new Usuario();
        // Create user with role 'school'
        $user_id = $usuarioModel->create($username, $password, 'school', $school_name);

        if ($user_id) {
            $escuelaModel = new Escuela();
            if ($escuelaModel->create($user_id, $school_name, $faculty)) {
                header("Location: index.php?page=escuelas&success=created");
                exit();
            }
        }

        header("Location: index.php?page=escuelas&error=creation_failed");
        exit();
    }

    private function update()
    {
        $id = $_POST['id'] ?? null; // School ID
        $user_id = $_POST['user_id'] ?? null; // User ID
        $school_name = $_POST['school_name'] ?? '';
        $faculty = $_POST['faculty'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? ''; // Optional, if empty dont update

        if (empty($id) || empty($user_id) || empty($school_name) || empty($faculty) || empty($username)) {
            header("Location: index.php?page=escuelas&error=missing_fields_update");
            exit();
        }

        $escuelaModel = new Escuela();
        $usuarioModel = new Usuario();

        // Update School Data
        $escuelaUpdated = $escuelaModel->update($id, $school_name, $faculty);

        // Update User Data
        $userUpdated = $usuarioModel->update($user_id, $username, !empty($password) ? $password : null, $school_name);

        if ($escuelaUpdated && $userUpdated) {
            header("Location: index.php?page=escuelas&success=updated");
            exit();
        }

        header("Location: index.php?page=escuelas&error=update_failed");
        exit();
    }

    private function destroy()
    {
        $user_id = $_POST['user_id'] ?? null;

        if (empty($user_id)) {
            header("Location: index.php?page=escuelas&error=missing_id_delete");
            exit();
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->delete($user_id)) {
            header("Location: index.php?page=escuelas&success=deleted");
            exit();
        }

        header("Location: index.php?page=escuelas&error=delete_failed");
        exit();
    }
}
?>