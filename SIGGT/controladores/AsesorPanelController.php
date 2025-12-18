<?php
require_once 'modelos/Usuario.php';

class AsesorPanelController
{

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'advisor') {
            header('Location: index.php?page=login');
            exit();
        }

        // Aquí podríamos cargar datos específicos si se necesitan para el dashboard
        $current_user = $_SESSION['full_name'];

        require_once 'vistas/asesor_panel/index.php';
    }

    public function disponibilidad()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'advisor') {
            header('Location: index.php?page=login');
            exit();
        }

        require_once 'modelos/Asesor.php';
        $asesorModel = new Asesor();
        $asesorData = $asesorModel->getByUserId($_SESSION['user_id']);

        // Si no existe el registro de asesor asociado al usuario, manejar error o crear por defecto
        if (!$asesorData) {
            // Manejo de error o estado por defecto
            $status = 'inactive';
        } else {
            $status = $asesorData['status'];
        }

        require_once 'vistas/asesor_panel/disponibilidad.php';
    }

    public function update_status()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'advisor') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $new_status = $data['status'] ?? null;

            if ($new_status && in_array($new_status, ['active', 'inactive'])) {
                require_once 'modelos/Asesor.php';
                $asesorModel = new Asesor();
                $result = $asesorModel->updateStatus($_SESSION['user_id'], $new_status);

                if ($result) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database error']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
            }
        }
    }
}
?>