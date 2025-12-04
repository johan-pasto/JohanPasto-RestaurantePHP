<?php
require_once __DIR__ . '/../config/conexion.php';

class PedidoModel {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // ========== FUNCIONES PARA USUARIOS ==========
    
    public function listarPlatosDisponibles() {
        $sql = "SELECT id_menu, nombre_plato, descripcion, precio, imagen 
                FROM plato 
                WHERE disponible = 1
                ORDER BY nombre_plato";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPedidosUsuario($id_usuario) {
        $sql = "
            SELECT p.id_pedido, p.fecha, p.hora, p.estado,
                COALESCE(SUM(dp.cantidad * m.precio), 0) as total  -- Añade COALESCE aquí
            FROM Pedidos p
            LEFT JOIN Detalle_Pedido dp ON p.id_pedido = dp.id_pedido
            LEFT JOIN plato m ON dp.id_menu = m.id_menu
            WHERE p.id_usuario = ?
            GROUP BY p.id_pedido, p.fecha, p.hora, p.estado
            ORDER BY p.fecha DESC, p.hora DESC
            LIMIT 10
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function crearPedido($id_usuario, $platos) {
        try {
            $this->db->beginTransaction();

            // Insertar pedido principal
            $sql = "INSERT INTO Pedidos (id_usuario, fecha, hora, estado) 
                    VALUES (?, CURDATE(), CURTIME(), 'pendiente')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_usuario]);
            $id_pedido = $this->db->lastInsertId();

            // Insertar detalles del pedido
            $sqlDetalle = "INSERT INTO Detalle_Pedido (id_pedido, id_menu, cantidad) 
                           VALUES (?, ?, ?)";
            $stmtDetalle = $this->db->prepare($sqlDetalle);

            foreach ($platos as $plato) {
                $stmtDetalle->execute([
                    $id_pedido,
                    $plato['id_menu'],
                    $plato['cantidad']
                ]);
            }

            $this->db->commit();
            return $id_pedido;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function cancelarPedido($id_pedido, $id_usuario) {
        $sql = "UPDATE Pedidos 
                SET estado = 'cancelado' 
                WHERE id_pedido = ? AND id_usuario = ? AND estado = 'pendiente'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_pedido, $id_usuario]);
    }

    public function obtenerDetallePedido($id_pedido) {
        $sql = "
            SELECT dp.id_menu, p.nombre_plato, dp.cantidad, p.precio, 
                   (dp.cantidad * p.precio) as subtotal
            FROM Detalle_Pedido dp
            JOIN plato p ON dp.id_menu = p.id_menu
            WHERE dp.id_pedido = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_pedido]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ========== FUNCIONES PARA ADMINISTRADOR ==========

    // Obtener todos los pedidos con información de usuario
    
    public function obtenerTodosLosPedidos() {
        $sql = "
            SELECT 
                p.id_pedido,
                p.fecha,
                p.hora,
                p.estado,
                u.Nombre as usuario_nombre,
                u.Correo as usuario_email,
                u.id_usuario,
                COALESCE(COUNT(dp.id_detalle), 0) as total_items,  -- Usa COALESCE
                COALESCE(SUM(dp.cantidad * pl.precio), 0) as total_pedido  -- Usa COALESCE aquí también
            FROM Pedidos p
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            LEFT JOIN Detalle_Pedido dp ON p.id_pedido = dp.id_pedido
            LEFT JOIN plato pl ON dp.id_menu = pl.id_menu
            GROUP BY p.id_pedido, p.fecha, p.hora, p.estado, u.Nombre, u.Correo, u.id_usuario
            ORDER BY p.fecha DESC, p.hora DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener detalles completos de un pedido específico
    public function obtenerDetallePedidoCompleto($id_pedido) {
        $sql = "
            SELECT 
                p.id_pedido,
                p.fecha,
                p.hora,
                p.estado,
                u.Nombre as usuario_nombre,
                u.Correo as usuario_email,
                u.telefono as usuario_telefono,
                dp.id_menu,
                pl.nombre_plato,
                pl.precio,
                dp.cantidad,
                (dp.cantidad * pl.precio) as subtotal
            FROM Pedidos p
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            LEFT JOIN Detalle_Pedido dp ON p.id_pedido = dp.id_pedido
            LEFT JOIN plato pl ON dp.id_menu = pl.id_menu
            WHERE p.id_pedido = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_pedido]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar estado del pedido
    public function actualizarEstadoPedido($id_pedido, $estado) {
        $sql = "UPDATE Pedidos SET estado = ? WHERE id_pedido = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$estado, $id_pedido]);
    }

    // Obtener estadísticas de pedidos
    public function obtenerEstadisticas() {
        $sql = "
            SELECT 
                COUNT(*) as total_pedidos,
                SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                SUM(CASE WHEN estado = 'confirmado' THEN 1 ELSE 0 END) as confirmados,
                SUM(CASE WHEN estado = 'completado' THEN 1 ELSE 0 END) as completados,
                SUM(CASE WHEN estado = 'cancelado' THEN 1 ELSE 0 END) as cancelados,
                COALESCE(AVG(
                    (SELECT SUM(dp.cantidad * pl.precio) 
                     FROM Detalle_Pedido dp 
                     JOIN plato pl ON dp.id_menu = pl.id_menu 
                     WHERE dp.id_pedido = p.id_pedido)
                ), 0) as promedio_pedido
            FROM Pedidos p
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener pedidos por estado

    public function obtenerPedidosPorEstado($estado) {
        $sql = "
            SELECT 
                p.id_pedido,
                p.fecha,
                p.hora,
                p.estado,
                u.Nombre as usuario_nombre,
                u.Correo as usuario_email,
                COALESCE(COUNT(dp.id_detalle), 0) as total_items,
                COALESCE(SUM(dp.cantidad * pl.precio), 0) as total_pedido
            FROM Pedidos p
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            LEFT JOIN Detalle_Pedido dp ON p.id_pedido = dp.id_pedido
            LEFT JOIN plato pl ON dp.id_menu = pl.id_menu
            WHERE p.estado = ?
            GROUP BY p.id_pedido, p.fecha, p.hora, p.estado, u.Nombre, u.Correo
            ORDER BY p.fecha DESC, p.hora DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$estado]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener pedidos por fecha
    public function obtenerPedidosPorFecha($fecha) {
        $sql = "
            SELECT 
                p.id_pedido,
                p.fecha,
                p.hora,
                p.estado,
                u.Nombre as usuario_nombre,
                u.Correo as usuario_email,
                COALESCE(COUNT(dp.id_detalle), 0) as total_items,
                COALESCE(SUM(dp.cantidad * pl.precio), 0) as total_pedido
            FROM Pedidos p
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            LEFT JOIN Detalle_Pedido dp ON p.id_pedido = dp.id_pedido
            LEFT JOIN plato pl ON dp.id_menu = pl.id_menu
            WHERE p.fecha = ?
            GROUP BY p.id_pedido, p.fecha, p.hora, p.estado, u.Nombre, u.Correo
            ORDER BY p.hora DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Método alternativo si hay problemas con la consulta compleja
    public function listarPedidosUsuarioSimple($id_usuario) {
        $sql = "
            SELECT id_pedido, fecha, hora, estado
            FROM Pedidos 
            WHERE id_usuario = ?
            ORDER BY fecha DESC, hora DESC
            LIMIT 10
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>