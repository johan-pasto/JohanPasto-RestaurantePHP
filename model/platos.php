<?php
require_once __DIR__ . '/../config/conexion.php';

class Plato {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function eliminarPlato($id) {
        $sql = "DELETE FROM plato WHERE id_menu = ?";  
        $stmt = $this->db->prepare($sql);             
        return $stmt->execute([$id]);   
    }

    // Función para el registro de los platos en la db
    public function RegistroPlato($nombre_plato, $descripcion, $precio, $imagen, $disponible) {
        // Asegurar que el precio sea válido
        $precio = $precio ?? 0;
        
        $sql = "INSERT INTO plato (nombre_plato, descripcion, precio, imagen, disponible) 
                VALUES (:nombre_plato, :descripcion, :precio, :imagen, :disponible)";
        $res = $this->db->prepare($sql);
        $res->bindParam(':nombre_plato', $nombre_plato);
        $res->bindParam(':descripcion', $descripcion);
        $res->bindParam(':precio', $precio);
        $res->bindParam(':imagen', $imagen);
        $res->bindParam(':disponible', $disponible);
        $res->execute();
        return true;
    }

    public function obtenerPlatoAleatorio() {
        $sql = "SELECT 
                    id_menu, 
                    nombre_plato, 
                    descripcion, 
                    COALESCE(precio, 0.00) as precio,
                    disponible, 
                    imagen 
                FROM plato 
                WHERE disponible = true 
                ORDER BY RAND() 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodosLosPlatos() {
        $sql = "SELECT 
                    id_menu, 
                    nombre_plato, 
                    descripcion, 
                    COALESCE(precio, 0.00) as precio,
                    disponible, 
                    imagen 
                FROM plato 
                ORDER BY id_menu";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPlatoPorId($id) {
        $sql = "SELECT 
                    id_menu, 
                    nombre_plato, 
                    descripcion, 
                    COALESCE(precio, 0.00) as precio,
                    disponible, 
                    imagen 
                FROM plato 
                WHERE id_menu = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarPlato($id, $nombre_plato, $descripcion, $precio, $disponible, $imagen = null) {
        // Asegurar que el precio sea válido
        $precio = $precio ?? 0;
        
        if ($imagen) {
            // Si hay nueva imagen, actualizar con imagen
            $sql = "UPDATE plato SET nombre_plato = ?, descripcion = ?, precio = ?, disponible = ?, imagen = ? WHERE id_menu = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$nombre_plato, $descripcion, $precio, $disponible, $imagen, $id]);
        } else {
            // Si no hay nueva imagen, mantener la imagen actual
            $sql = "UPDATE plato SET nombre_plato = ?, descripcion = ?, precio = ?, disponible = ? WHERE id_menu = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$nombre_plato, $descripcion, $precio, $disponible, $id]);
        }
    }
}
?>