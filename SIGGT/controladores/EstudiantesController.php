<?php
require_once __DIR__ . '/../modelos/Estudiante.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class EstudiantesController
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

        $estudianteModel = new Estudiante();
        $estudiantes = $estudianteModel->getAll();

        // Get schools for career dropdown
        require_once __DIR__ . '/../modelos/Escuela.php';
        $escuelaModel = new Escuela();
        $escuelas = $escuelaModel->getAll();

        require_once __DIR__ . '/../vistas/estudiantes/index.php';
    }

    private function store()
    {
        // Recopilar todos los campos del formulario
        $student_code = $_POST['student_code'] ?? '';
        $apellido_paterno = $_POST['apellido_paterno'] ?? '';
        $apellido_materno = $_POST['apellido_materno'] ?? '';
        $nombres = $_POST['nombres'] ?? '';
        $dni = $_POST['dni'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $distrito = $_POST['distrito'] ?? '';
        $provincia = $_POST['provincia'] ?? '';
        $departamento = $_POST['departamento'] ?? '';
        $career = $_POST['career'] ?? '';
        $current_semester = $_POST['current_semester'] ?? '';

        // Validación básica de campos requeridos
        if (
            empty($apellido_paterno) || empty($apellido_materno) || empty($nombres) ||
            empty($dni) || empty($username) || empty($password) || empty($career)
        ) {
            header("Location: index.php?page=estudiantes&error=missing_fields");
            exit();
        }

        // Crear nombre completo
        $full_name = trim($apellido_paterno . ' ' . $apellido_materno . ' ' . $nombres);

        $usuarioModel = new Usuario();
        // Crear usuario con rol 'student'
        $user_id = $usuarioModel->create($username, $password, 'student', $full_name, $email);

        if ($user_id) {
            $estudianteModel = new Estudiante();

            $data = [
                'student_code' => !empty($student_code) ? $student_code : $username,
                'apellido_paterno' => $apellido_paterno,
                'apellido_materno' => $apellido_materno,
                'nombres' => $nombres,
                'dni' => $dni,
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'distrito' => $distrito,
                'provincia' => $provincia,
                'departamento' => $departamento,
                'career' => $career,
                'current_semester' => $current_semester
            ];

            if ($estudianteModel->create($user_id, $data)) {
                header("Location: index.php?page=estudiantes&success=created");
                exit();
            }
        }

        header("Location: index.php?page=estudiantes&error=creation_failed");
        exit();
    }

    private function update()
    {
        $id = $_POST['id'] ?? null; // Student ID
        $user_id = $_POST['user_id'] ?? null;

        // Recopilar todos los campos del formulario
        $student_code = $_POST['student_code'] ?? '';
        $apellido_paterno = $_POST['apellido_paterno'] ?? '';
        $apellido_materno = $_POST['apellido_materno'] ?? '';
        $nombres = $_POST['nombres'] ?? '';
        $dni = $_POST['dni'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $distrito = $_POST['distrito'] ?? '';
        $provincia = $_POST['provincia'] ?? '';
        $departamento = $_POST['departamento'] ?? '';
        $career = $_POST['career'] ?? '';
        $current_semester = $_POST['current_semester'] ?? '';

        // Validación básica
        if (
            empty($id) || empty($user_id) || empty($apellido_paterno) ||
            empty($apellido_materno) || empty($nombres) || empty($dni) || empty($username)
        ) {
            header("Location: index.php?page=estudiantes&error=missing_fields_update");
            exit();
        }

        // Crear nombre completo
        $full_name = trim($apellido_paterno . ' ' . $apellido_materno . ' ' . $nombres);

        $estudianteModel = new Estudiante();
        $usuarioModel = new Usuario();

        $data = [
            'student_code' => !empty($student_code) ? $student_code : $username,
            'apellido_paterno' => $apellido_paterno,
            'apellido_materno' => $apellido_materno,
            'nombres' => $nombres,
            'dni' => $dni,
            'username' => $username,
            'password' => $password,
            'email' => $email,
            'telefono' => $telefono,
            'direccion' => $direccion,
            'distrito' => $distrito,
            'provincia' => $provincia,
            'departamento' => $departamento,
            'career' => $career,
            'current_semester' => $current_semester
        ];

        // Actualizar datos del estudiante
        $estudianteUpdated = $estudianteModel->update($id, $data);

        // Actualizar datos del usuario
        $userUpdated = $usuarioModel->update($user_id, $username, !empty($password) ? $password : null, $full_name, $email);

        if ($estudianteUpdated && $userUpdated) {
            header("Location: index.php?page=estudiantes&success=updated");
            exit();
        }

        header("Location: index.php?page=estudiantes&error=update_failed");
        exit();
    }

    private function destroy()
    {
        $user_id = $_POST['user_id'] ?? null;

        if (empty($user_id)) {
            header("Location: index.php?page=estudiantes&error=missing_id_delete");
            exit();
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->delete($user_id)) {
            header("Location: index.php?page=estudiantes&success=deleted");
            exit();
        }

        header("Location: index.php?page=estudiantes&error=delete_failed");
        exit();
    }
}
?>