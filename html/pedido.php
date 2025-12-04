<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Cargar modelos
require_once __DIR__ . '/../model/pedido.php';
$pedidoModel = new PedidoModel();

// Obtener pedidos del usuario
$pedidosUsuario = $pedidoModel->listarPedidosUsuario($_SESSION['usuario']['id_usuario']);

// Manejar mensajes
$mensaje = '';
$tipoMensaje = '';
if (isset($_GET['success'])) {
    $tipoMensaje = 'success';
    switch ($_GET['success']) {
        case 'pedido_cancelado': $mensaje = '✅ Pedido cancelado exitosamente'; break;
        case 'pedido_actualizado': $mensaje = '✅ Pedido actualizado exitosamente'; break;
    }
} elseif (isset($_GET['error'])) {
    $tipoMensaje = 'error';
    switch ($_GET['error']) {
        case 'error_cancelar_pedido': $mensaje = '❌ Error al cancelar el pedido'; break;
        case 'error_actualizar_pedido': $mensaje = '❌ Error al actualizar el pedido'; break;
        case 'pedido_no_encontrado': $mensaje = '❌ Pedido no encontrado'; break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - Pollo Eats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #00f3ff;
            --secondary: #b967ff;
            --success: #00ff00;
            --warning: #ffa500;
            --danger: #ff0000;
            --dark: #1a1a2e;
            --light: #a8dadc;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark) 0%, #16213e 100%);
            color: white;
            min-height: 100vh;
            padding-top: 80px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .header h1 {
            color: var(--primary);
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 0 0 10px var(--primary);
        }
        
        .mensaje {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .mensaje.success {
            background: rgba(0, 255, 0, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }
        
        .mensaje.error {
            background: rgba(255, 0, 0, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .pedidos-grid {
            display: grid;
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .pedido-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .pedido-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 25px rgba(0, 243, 255, 0.2);
        }
        
        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .pedido-info h3 {
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .pedido-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .meta-item {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .meta-label {
            color: var(--light);
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .meta-value {
            color: white;
            font-weight: bold;
            font-size: 1.1em;
        }
        
        .estado {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9em;
            text-transform: uppercase;
        }
        
        .estado-pendiente {
            background: rgba(255, 165, 0, 0.2);
            color: var(--warning);
            border: 1px solid var(--warning);
        }
        
        .estado-confirmado {
            background: rgba(0, 243, 255, 0.2);
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .estado-completado {
            background: rgba(0, 255, 0, 0.2);
            color: var(--success);
            border: 1px solid var(--success);
        }
        
        .estado-cancelado {
            background: rgba(255, 0, 0, 0.2);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .detalles-pedido {
            margin: 20px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .detalles-pedido h5 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .detalle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            margin-bottom: 8px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 8px;
        }
        
        .detalle-nombre {
            flex: 2;
            color: var(--light);
        }
        
        .detalle-cantidad {
            flex: 1;
            text-align: center;
            color: var(--primary);
        }
        
        .detalle-precio {
            flex: 1;
            text-align: right;
            color: var(--secondary);
            font-weight: bold;
        }
        
        .pedido-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-editar {
            background: rgba(0, 243, 255, 0.2);
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .btn-editar:hover {
            background: rgba(0, 243, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .btn-cancelar {
            background: rgba(255, 0, 0, 0.2);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .btn-cancelar:hover {
            background: rgba(255, 0, 0, 0.3);
            transform: translateY(-2px);
        }
        
        .btn-eliminar {
            background: rgba(255, 0, 0, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .btn-eliminar:hover {
            background: rgba(255, 0, 0, 0.2);
            transform: translateY(-2px);
        }
        
        .volver {
            color: var(--light);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 1px solid var(--light);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .volver:hover {
            color: var(--primary);
            border-color: var(--primary);
        }
        
        .mensaje-vacio {
            text-align: center;
            padding: 60px 40px;
            color: var(--light);
            font-size: 1.2em;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 2px dashed rgba(255, 255, 255, 0.2);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-number {
            font-size: 2em;
            color: var(--primary);
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--light);
            font-size: 0.9em;
        }
        
        @media (max-width: 768px) {
            .pedido-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .pedido-meta {
                grid-template-columns: 1fr;
            }
            
            .pedido-actions {
                flex-direction: column;
            }
            
            .header h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="./indexP.php">
                <img src="../img/pixelcut-export.jpeg" alt="Logo" width="40" height="40" class="rounded-circle me-2">
                Pollo Eats
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPedidos">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarPedidos">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="./indexP.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                    
                    <li class="nav-item"><a class="nav-link active" href="./pedidos.php">Mis Pedidos</a></li>
                </ul>
                
                <div class="navbar-nav">
                    <?php if ($_SESSION['usuario']): ?>
                        <span class="navbar-text me-3">Hola, <?= htmlspecialchars($_SESSION['usuario']['Nombre']) ?></span>
                        <a class="nav-link" href="../Controller/logout.php">Cerrar sesión</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Mis Pedidos</h1>
            <p class="text-light">Gestiona y revisa el estado de tus pedidos</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipoMensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <?php if (!empty($pedidosUsuario)): ?>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($pedidosUsuario); ?></div>
                <div class="stat-label">Total de Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php echo count(array_filter($pedidosUsuario, function($p) { return $p['estado'] == 'pendiente'; })); ?>
                </div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php echo count(array_filter($pedidosUsuario, function($p) { return $p['estado'] == 'completado'; })); ?>
                </div>
                <div class="stat-label">Completados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    $<?php echo number_format(array_sum(array_column($pedidosUsuario, 'total')), 2); ?>
                </div>
                <div class="stat-label">Total Gastado</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Lista de Pedidos -->
        <div class="pedidos-section">
            <?php if (empty($pedidosUsuario)): ?>
                <div class="mensaje-vacio">
                    <h4>📭 No tienes pedidos</h4>
                    <p>Realiza tu primer pedido desde nuestro menú</p>
                    <a href="./menu.php" class="btn btn-editar mt-3">Ir al Menú</a>
                </div>
            <?php else: ?>
                <div class="pedidos-grid">
                    <?php foreach ($pedidosUsuario as $pedido): ?>
                        <div class="pedido-card">
                            <!-- Header del pedido -->
                            <div class="pedido-header">
                                <div class="pedido-info">
                                    <h3>Pedido #<?php echo $pedido['id_pedido']; ?></h3>
                                    <span class="estado estado-<?php echo $pedido['estado']; ?>">
                                        <?php echo ucfirst($pedido['estado']); ?>
                                    </span>
                                </div>
                                <div class="pedido-total">
                                    <strong style="color: var(--secondary); font-size: 1.3em;">
                                        $<?php echo number_format($pedido['total'], 2); ?>
                                    </strong>
                                </div>
                            </div>

                            <!-- Información del pedido -->
                            <div class="pedido-meta">
                                <div class="meta-item">
                                    <div class="meta-label">📅 Fecha</div>
                                    <div class="meta-value"><?php echo date('d/m/Y', strtotime($pedido['fecha'])); ?></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">🕒 Hora</div>
                                    <div class="meta-value"><?php echo date('H:i', strtotime($pedido['hora'])); ?></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">📦 Items</div>
                                    <div class="meta-value">
                                        <?php 
                                        $detalles = $pedidoModel->obtenerDetallePedido($pedido['id_pedido']);
                                        echo array_sum(array_column($detalles, 'cantidad'));
                                        ?>
                                    </div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">👤 Atendido por</div>
                                    <div class="meta-value"><?php echo htmlspecialchars($pedido['usuario_nombre'] ?? 'Sistema'); ?></div>
                                </div>
                            </div>

                            <!-- Detalles del pedido -->
                            <?php if (!empty($detalles)): ?>
                                <div class="detalles-pedido">
                                    <h5>🍽️ Detalles del Pedido</h5>
                                    <?php foreach ($detalles as $detalle): ?>
                                        <div class="detalle-item">
                                            <span class="detalle-nombre"><?php echo htmlspecialchars($detalle['nombre_plato']); ?></span>
                                            <span class="detalle-cantidad"><?php echo $detalle['cantidad']; ?> x $<?php echo number_format($detalle['precio'], 2); ?></span>
                                            <span class="detalle-precio">$<?php echo number_format($detalle['subtotal'], 2); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Acciones del pedido -->
                            <div class="pedido-actions">
                                <?php if ($pedido['estado'] == 'pendiente'): ?>
                                    
                                    <form method="POST" action="../controller/PedidoControlador.php" style="display: inline;">
                                        <input type="hidden" name="action" value="cancelar">
                                        <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">
                                        <button type="submit" class="btn btn-cancelar" 
                                                onclick="return confirm('¿Estás seguro de que quieres cancelar este pedido?')">
                                            ❌ Cancelar
                                        </button>
                                    </form>
                                <?php elseif ($pedido['estado'] == 'completado'): ?>
                                    <button type="button" class="btn btn-editar" disabled>
                                        ✅ Completado
                                    </button>
                                    <form method="POST" action="../controller/PedidoControlador.php" style="display: inline;">
                                        <input type="hidden" name="action" value="eliminar">
                                        <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">
                                        <button type="submit" class="btn btn-eliminar" 
                                                onclick="return confirm('¿Estás seguro de que quieres eliminar este pedido? Esta acción no se puede deshacer.')">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-editar" disabled>
                                        📊 En Proceso
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Enlace para volver -->
        <div class="text-center mt-4">
            <a href="./indexP.php" class="volver">
                ← Volver al Inicio
            </a>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Función para editar pedido (puedes implementar la lógica según tus necesidades)
        function editarPedido(idPedido) {
            // Aquí puedes redirigir a una página de edición o mostrar un modal
            alert(`Funcionalidad de edición para el pedido #${idPedido}\n\nEsta característica estará disponible pronto.`);
            
            // Ejemplo de redirección:
            // window.location.href = `editar_pedido.php?id=${idPedido}`;
        }

        // Auto-ocultar mensajes después de 5 segundos
        setTimeout(() => {
            const mensajes = document.querySelectorAll('.mensaje');
            mensajes.forEach(mensaje => {
                mensaje.style.transition = 'opacity 0.5s ease';
                mensaje.style.opacity = '0';
                setTimeout(() => mensaje.remove(), 500);
            });
        }, 5000);

        // Actualizar página cada 30 segundos para ver cambios de estado
        setInterval(() => {
            // location.reload(); // Descomenta si quieres auto-actualizar
        }, 30000);
    </script>
</body>
</html>