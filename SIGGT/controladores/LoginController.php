<?php
require_once __DIR__ . '/../modelos/Usuario.php';

class LoginController
{

    public function index()
    {
        // Si ya está logueado, redirigir al dashboard
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['user_id'])) {
            switch ($_SESSION['role']) {
                case 'advisor':
                    header("Location: index.php?page=advisor_dashboard");
                    break;
                case 'student':
                    header("Location: index.php?page=student_dashboard");
                    break;
                case 'school':
                    header("Location: index.php?page=school_dashboard");
                    break;
                default:
                    header("Location: index.php?page=dashboard");
                    break;
            }
            exit();
        }

        // Mostrar la vista de login
        require_once __DIR__ . '/../vistas/login.php';
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = new Usuario();
            if ($user->login($username, $password)) {
                // Login exitoso
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['role'] = $user->role;
                $_SESSION['full_name'] = $user->full_name;

                // Redirección basada en rol
                switch ($user->role) {
                    case 'advisor':
                        header("Location: index.php?page=advisor_dashboard");
                        break;
                    case 'student':
                        header("Location: index.php?page=student_dashboard");
                        break;
                    case 'school':
                        header("Location: index.php?page=school_dashboard");
                        break;
                    default: // admin
                        header("Location: index.php?page=dashboard");
                        break;
                }
                exit();
            } else {
                // Login fallido
                $error = "Usuario o contraseña incorrectos";
                require_once __DIR__ . '/../vistas/login.php';
            }
        } else {
            // Si intentan acceder por GET a auth, redirigir al form
            header("Location: index.php?page=login");
            exit();
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
}
?>