<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../model/Reserva.php';

class ReservaController {

    private $model;

    public function __construct() {
        $this->model = new ReservaModel();
    }

    // Crear reserva
    public function crearReserva() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();
            $id_usuario = $_SESSION['usuario']['id_usuario'] ?? null;
            
            if (!$id_usuario) {
                header("Location: ../html/login.php?error=no_autenticado");
                exit;
            }

            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';
            $id_mesa = $_POST['id_mesa'] ?? '';

            // Validaciones básicas
            if (empty($fecha) || empty($hora) || empty($id_mesa)) {
                header("Location: ../html/Reserva.php?error=campos_requeridos");
                exit;
            }

            // Verificar disponibilidad
            if (!$this->model->verificarDisponibilidad($fecha, $hora, $id_mesa)) {
                header("Location: ../html/Reserva.php?error=mesa_no_disponible");
                exit;
            }

            // Crear reserva
            if ($this->model->crearReserva($id_usuario, $fecha, $hora, $id_mesa)) {
                header("Location: ../html/Reserva.php?success=reserva_creada");
            } else {
                header("Location: ../html/Reserva.php?error=error_crear_reserva");
            }
            exit;
        }
    }

    // Editar reserva
    public function editarReserva() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_reserva = $_POST['id_reserva'] ?? '';
            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';
            $id_mesa = $_POST['id_mesa'] ?? '';

            if (empty($id_reserva) || empty($fecha) || empty($hora) || empty($id_mesa)) {
                header("Location: ../html/Reserva.php?error=campos_requeridos");
                exit;
            }

            // Verificar disponibilidad excluyendo la reserva actual
            if (!$this->model->verificarDisponibilidad($fecha, $hora, $id_mesa, $id_reserva)) {
                header("Location: ../html/Reserva.php?error=mesa_no_disponible");
                exit;
            }

            if ($this->model->actualizarReserva($id_reserva, $fecha, $hora, $id_mesa)) {
                header("Location: ../html/Reserva.php?success=reserva_actualizada");
            } else {
                header("Location: ../html/Reserva.php?error=error_actualizar_reserva");
            }
            exit;
        }
    }

    // Eliminar reserva
    public function eliminarReserva() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_reserva = $_POST['id_reserva'] ?? '';
            
            if (empty($id_reserva)) {
                header("Location: ../html/Reserva.php?error=id_no_valido");
                exit;
            }

            if ($this->model->eliminarReserva($id_reserva)) {
                header("Location: ../html/Reserva.php?success=reserva_eliminada");
            } else {
                header("Location: ../html/Reserva.php?error=error_eliminar_reserva");
            }
            exit;
        }
    }

    // Cancelar reserva (cambiar estado)
    public function cancelarReserva() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_reserva = $_POST['id_reserva'] ?? '';
            
            if (empty($id_reserva)) {
                header("Location: ../html/Reserva.php?error=id_no_valido");
                exit;
            }

            if ($this->model->cambiarEstadoReserva($id_reserva, 'cancelada')) {
                header("Location: ../html/Reserva.php?success=reserva_cancelada");
            } else {
                header("Location: ../html/Reserva.php?error=error_cancelar_reserva");
            }
            exit;
        }
    }
}

// Procesar requests
$controller = new ReservaController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'crear':
                $controller->crearReserva();
                break;
            case 'editar':
                $controller->editarReserva();
                break;
            case 'eliminar':
                $controller->eliminarReserva();
                break;
            case 'cancelar':
                $controller->cancelarReserva();
                break;
        }
    }
}
?>