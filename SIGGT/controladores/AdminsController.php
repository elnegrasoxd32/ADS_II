<?php
require_once __DIR__ . '/../modelos/Administrador.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class AdminsController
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

        $adminModel = new Administrador();
        $admins = $adminModel->getAll();

        require_once __DIR__ . '/../vistas/admins/index.php';
    }

    private function store()
    {
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? ''; // Usuario / DNI
        $password = $_POST['password'] ?? '';

        // Basic validation
        if (empty($full_name) || empty($username) || empty($password)) {
            header("Location: index.php?page=admins&error=missing_fields");
            exit();
        }

        $usuarioModel = new Usuario();
        // Create user with role 'admin'
        // Unlike other roles, admin is just a user role, usually no separate table needed unless specified.
        // Assuming simple user creation with role 'admin' is sufficient.
        $user_id = $usuarioModel->create($username, $password, 'admin', $full_name);

        if ($user_id) {
            header("Location: index.php?page=admins&success=created");
            exit();
        }

        header("Location: index.php?page=admins&error=creation_failed");
        exit();
    }

    private function update()
    {
        $id = $_POST['id'] ?? null; // For Admins, this is actually the user_id since they are just users
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($id) || empty($full_name) || empty($username)) {
            header("Location: index.php?page=admins&error=missing_fields_update");
            exit();
        }

        $usuarioModel = new Usuario();

        // Update User Data
        $userUpdated = $usuarioModel->update($id, $username, !empty($password) ? $password : null, $full_name);

        if ($userUpdated) {
            header("Location: index.php?page=admins&success=updated");
            exit();
        }

        header("Location: index.php?page=admins&error=update_failed");
        exit();
    }

    private function destroy()
    {
        // For Admins, the ID passed is the user_id (since they are just entries in users table)
        $id = $_POST['id'] ?? null;

        if (empty($id)) {
            header("Location: index.php?page=admins&error=missing_id_delete");
            exit();
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->delete($id)) {
            header("Location: index.php?page=admins&success=deleted");
            exit();
        }

        header("Location: index.php?page=admins&error=delete_failed");
        exit();
    }
}
?>