<?php
require_once __DIR__ . '/../config/db.php';

class AsesoresEstudianteController
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar sesión de estudiante
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header("Location: index.php?page=login");
            exit();
        }

        // Obtener lista de asesores
        $asesores = $this->getAsesores();

        require_once __DIR__ . '/../vistas/estudiantes/asesores.php';
    }

    private function getAsesores()
    {
        try {
            $query = "SELECT a.id, a.user_id, a.specialty, a.department, a.advisor_type, a.status, u.full_name 
                      FROM advisors a 
                      INNER JOIN users u ON a.user_id = u.id 
                      WHERE a.status = 'active'
                      ORDER BY u.full_name ASC";

            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting asesores: " . $e->getMessage());
            return [];
        }
    }
}
?>