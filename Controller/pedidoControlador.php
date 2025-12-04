<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php?error=no_autenticado");
    exit;
}

require_once __DIR__ . '../model/pedido.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'crear':
            crearPedido();
            break;
        
        case 'cancelar':
            cancelarPedido();
            break;
        
        default:
            header("Location: ../html/pedido.php?error=accion_invalida");
            exit;
    }
}

function crearPedido() {
    if (!isset($_POST['pedido_data'])) {
        header("Location: ../html/pedido.php?error=platos_requeridos");
        exit;
    }

    $pedidoData = json_decode($_POST['pedido_data'], true);
    
    if (empty($pedidoData)) {
        header("Location: ../html/pedido.php?error=platos_requeridos");
        exit;
    }

    try {
        $pedidoModel = new PedidoModel();
        $id_pedido = $pedidoModel->crearPedido($_SESSION['usuario']['id_usuario'], $pedidoData);
        header("Location: ../html/pedido.php?success=pedido_creado");
        exit;
    } catch (Exception $e) {
        error_log("Error al crear pedido: " . $e->getMessage());
        header("Location: ../html/pedido.php?error=error_crear_pedido");
        exit;
    }
}

function cancelarPedido() {
    if (!isset($_POST['id_pedido'])) {
        header("Location: ../html/pedido.php?error=pedido_no_valido");
        exit;
    }

    $id_pedido = $_POST['id_pedido'];
    
    try {
        $pedidoModel = new PedidoModel();
        if ($pedidoModel->cancelarPedido($id_pedido, $_SESSION['usuario']['id_usuario'])) {
            header("Location: ../html/pedido.php?success=pedido_cancelado");
        } else {
            header("Location: ../html/pedido.php?error=error_cancelar_pedido");
        }
        exit;
    } catch (Exception $e) {
        error_log("Error al cancelar pedido: " . $e->getMessage());
        header("Location: ../html/pedidos.php?error=error_cancelar_pedido");
        exit;
    }
}
?>