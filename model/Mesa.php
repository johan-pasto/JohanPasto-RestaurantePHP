<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/conexion.php';

class MesaModel {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Listar todas las mesas
    public function listarMesas() {
        $sql = "SELECT * FROM mesas ORDER BY Numero_mesa";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener mesa por ID
    public function obtenerMesaPorId($id_mesa) {
        $sql = "SELECT * FROM mesas WHERE id_mesa = :id_mesa";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_mesa' => $id_mesa]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear nueva mesa
    public function crearMesa($numero_mesa, $ubicacion, $capacidad, $estado = true) {
        $sql = "INSERT INTO mesas (Numero_mesa, ubicacion, capacidad, estado) 
                VALUES (:numero_mesa, :ubicacion, :capacidad, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':numero_mesa' => $numero_mesa,
            ':ubicacion' => $ubicacion,
            ':capacidad' => $capacidad,
            ':estado' => $estado
        ]);
    }

    // Actualizar mesa
    public function actualizarMesa($id_mesa, $numero_mesa, $ubicacion, $capacidad, $estado) {
        $sql = "UPDATE mesas 
                SET Numero_mesa = :numero_mesa, ubicacion = :ubicacion, capacidad = :capacidad, estado = :estado 
                WHERE id_mesa = :id_mesa";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':numero_mesa' => $numero_mesa,
            ':ubicacion' => $ubicacion,
            ':capacidad' => $capacidad,
            ':estado' => $estado,
            ':id_mesa' => $id_mesa
        ]);
    }

    // Eliminar mesa
    public function eliminarMesa($id_mesa) {
        $sql = "DELETE FROM mesas WHERE id_mesa = :id_mesa";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_mesa' => $id_mesa]);
    }

    // Cambiar estado de la mesa (disponible/no disponible)
    public function cambiarEstadoMesa($id_mesa, $estado) {
        $sql = "UPDATE mesas SET estado = :estado WHERE id_mesa = :id_mesa";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $estado,
            ':id_mesa' => $id_mesa
        ]);
    }

    // Verificar si número de mesa ya existe
    public function existeNumeroMesa($numero_mesa, $id_mesa_excluir = null) {
        $sql = "SELECT COUNT(*) as count FROM mesas WHERE Numero_mesa = :numero_mesa";
        $params = [':numero_mesa' => $numero_mesa];
        
        if ($id_mesa_excluir) {
            $sql .= " AND id_mesa != :id_mesa_excluir";
            $params[':id_mesa_excluir'] = $id_mesa_excluir;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    // Obtener mesas disponibles para reservas
    public function obtenerMesasDisponibles() {
        $sql = "SELECT * FROM mesas WHERE estado = true ORDER BY Numero_mesa";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener mesas por ubicación
    public function obtenerMesasPorUbicacion($ubicacion) {
        $sql = "SELECT * FROM mesas WHERE ubicacion = :ubicacion AND estado = true ORDER BY Numero_mesa";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':ubicacion' => $ubicacion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>