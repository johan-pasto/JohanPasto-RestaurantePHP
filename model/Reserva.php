<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/conexion.php';

class ReservaModel {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Crear nueva reserva
    public function crearReserva($id_usuario, $fecha, $hora, $id_mesa) {
        $sql = "INSERT INTO Reservas (fecha, hora, id_mesa, id_usuario, estado) 
                VALUES (:fecha, :hora, :id_mesa, :id_usuario, 'confirmada')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':id_mesa' => $id_mesa,
            ':id_usuario' => $id_usuario
        ]);
    }

    // Listar todas las reservas de un usuario
    public function listarReservasUsuario($id_usuario) {
        $sql = "SELECT r.*, m.Numero_mesa, m.capacidad 
                FROM Reservas r 
                INNER JOIN mesas m ON r.id_mesa = m.id_mesa 
                WHERE r.id_usuario = :id_usuario 
                ORDER BY r.fecha DESC, r.hora DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener reserva por ID
    public function obtenerReservaPorId($id_reserva) {
        $sql = "SELECT r.*, m.Numero_mesa, m.capacidad 
                FROM Reservas r 
                INNER JOIN mesas m ON r.id_mesa = m.id_mesa 
                WHERE r.id_reserva = :id_reserva";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_reserva' => $id_reserva]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar reserva
    public function actualizarReserva($id_reserva, $fecha, $hora, $id_mesa) {
        $sql = "UPDATE Reservas 
                SET fecha = :fecha, hora = :hora, id_mesa = :id_mesa 
                WHERE id_reserva = :id_reserva";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':id_mesa' => $id_mesa,
            ':id_reserva' => $id_reserva
        ]);
    }

    // Eliminar reserva
    public function eliminarReserva($id_reserva) {
        $sql = "DELETE FROM Reservas WHERE id_reserva = :id_reserva";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_reserva' => $id_reserva]);
    }

    // Listar mesas disponibles
    public function listarMesas() {
        $sql = "SELECT * FROM mesas WHERE estado = 1 ORDER BY Numero_mesa";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Verificar disponibilidad de mesa
    public function verificarDisponibilidad($fecha, $hora, $id_mesa, $excluir_reserva = null) {
        $sql = "SELECT COUNT(*) as count FROM Reservas 
                WHERE fecha = :fecha AND hora = :hora AND id_mesa = :id_mesa 
                AND estado = 'confirmada'";
        
        if ($excluir_reserva) {
            $sql .= " AND id_reserva != :excluir_reserva";
        }
        
        $stmt = $this->db->prepare($sql);
        $params = [
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':id_mesa' => $id_mesa
        ];
        
        if ($excluir_reserva) {
            $params[':excluir_reserva'] = $excluir_reserva;
        }
        
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] == 0;
    }

  
    public function cambiarEstadoReserva($id_reserva, $estado) {
        $sql = "UPDATE Reservas SET estado = :estado WHERE id_reserva = :id_reserva";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $estado,
            ':id_reserva' => $id_reserva
        ]);
    }
    

// Listar todas las reservas (para admin)
        public function listarTodasLasReservas() {
            $sql = "SELECT r.*, m.Numero_mesa, u.Nombre, u.apellido 
                    FROM Reservas r 
                    INNER JOIN mesas m ON r.id_mesa = m.id_mesa 
                    INNER JOIN usuario u ON r.id_usuario = u.id_usuario 
                    ORDER BY r.fecha DESC, r.hora DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Obtener reserva con información de usuario
        public function obtenerReservaConUsuario($id_reserva) {
            $sql = "SELECT r.*, m.Numero_mesa, u.Nombre, u.apellido, u.Correo 
                    FROM Reservas r 
                    INNER JOIN mesas m ON r.id_mesa = m.id_mesa 
                    INNER JOIN usuario u ON r.id_usuario = u.id_usuario 
                    WHERE r.id_reserva = :id_reserva";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_reserva' => $id_reserva]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
?>