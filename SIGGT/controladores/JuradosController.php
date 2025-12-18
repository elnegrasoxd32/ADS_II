<?php
require_once __DIR__ . '/../modelos/Jurado.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class JuradosController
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

        $juradoModel = new Jurado();
        $jurados = $juradoModel->getAll();

        require_once __DIR__ . '/../vistas/jurados/index.php';
    }

    private function store()
    {
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? ''; // This is "Usuario / DNI"
        $password = $_POST['password'] ?? '';

        // Basic validation
        if (empty($full_name) || empty($username) || empty($password)) {
            header("Location: index.php?page=jurados&error=missing_fields");
            exit();
        }

        $usuarioModel = new Usuario();
        // Create user with role 'jury'
        $user_id = $usuarioModel->create($username, $password, 'jury', $full_name);

        if ($user_id) {
            $juradoModel = new Jurado();
            // We pass empty specialty as before, plus username and password
            if ($juradoModel->create($user_id, '', $username, $password)) {
                header("Location: index.php?page=jurados&success=created");
                exit();
            }
        }

        header("Location: index.php?page=jurados&error=creation_failed");
        exit();
    }

    private function update()
    {
        $id = $_POST['id'] ?? null; // Jurado ID
        $user_id = $_POST['user_id'] ?? null;
        $full_name = $_POST['full_name'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($id) || empty($user_id) || empty($full_name) || empty($username)) {
            header("Location: index.php?page=jurados&error=missing_fields_update");
            exit();
        }

        $juradoModel = new Jurado();
        $usuarioModel = new Usuario();

        // Update Jurado Data: pass username and password to keep redundant table in sync
        $juradoUpdated = $juradoModel->update($id, '', $username, $password);

        // Update User Data (Central Auth Table)
        // Ensure Usuario model supports this signature: update($id, $username, $password, $full_name)
        $userUpdated = $usuarioModel->update($user_id, $username, !empty($password) ? $password : null, $full_name);

        if ($juradoUpdated && $userUpdated) {
            header("Location: index.php?page=jurados&success=updated");
            exit();
        }

        header("Location: index.php?page=jurados&error=update_failed");
        exit();
    }

    private function destroy()
    {
        $user_id = $_POST['user_id'] ?? null;

        if (empty($user_id)) {
            header("Location: index.php?page=jurados&error=missing_id_delete");
            exit();
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->delete($user_id)) {
            header("Location: index.php?page=jurados&success=deleted");
            exit();
        }

        header("Location: index.php?page=jurados&error=delete_failed");
        exit();
    }
}
?>