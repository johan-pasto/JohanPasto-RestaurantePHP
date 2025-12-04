<?php
session_start();
require_once __DIR__ . '/../model/usuario.php';
require_once '../model/platos.php';
require_once __DIR__ . '/../model/Reserva.php';
require_once __DIR__ . '/../model/pedido.php';
require_once __DIR__ . '/../model/Mesa.php';

$modelPlatos = new Plato();
$platos = $modelPlatos->obtenerTodosLosPlatos(); 

$reservaModel = new ReservaModel();
$pedidoModel = new PedidoModel();
$mesaModel = new MesaModel();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$userModel = new UsuarioModel();

if ($usuario['rol'] !== 'Admin') {
    die("Acceso denegado. Esta sección es solo para administradores.");
}

// Procesar búsqueda
$searchTerm = '';
$searchResults = [
    'usuarios' => [],
    'platos' => [],
    'pedidos' => [],
    'reservas' => [],
    'mesas' => []
];

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = trim($_GET['search']);
    
    // Buscar en usuarios
    $usuariosAll = $userModel->listarusuarios();
    foreach ($usuariosAll as $usuarioItem) {
        if (stripos($usuarioItem['Nombre'], $searchTerm) !== false || 
            stripos($usuarioItem['apellido'], $searchTerm) !== false ||
            stripos($usuarioItem['Correo'], $searchTerm) !== false ||
            stripos($usuarioItem['rol'], $searchTerm) !== false) {
            $searchResults['usuarios'][] = $usuarioItem;
        }
    }
    
    // Buscar en platos
    $platosAll = $modelPlatos->obtenerTodosLosPlatos();
    foreach ($platosAll as $plato) {
        if (stripos($plato['nombre_plato'], $searchTerm) !== false || 
            stripos($plato['descripcion'], $searchTerm) !== false) {
            $searchResults['platos'][] = $plato;
        }
    }
    
    // Buscar en pedidos
    $pedidosAll = $pedidoModel->obtenerTodosLosPedidos();
    foreach ($pedidosAll as $pedido) {
        if (stripos($pedido['usuario_nombre'], $searchTerm) !== false || 
            stripos($pedido['usuario_email'], $searchTerm) !== false ||
            stripos($pedido['estado'], $searchTerm) !== false ||
            stripos($pedido['id_pedido'], $searchTerm) !== false) {
            $searchResults['pedidos'][] = $pedido;
        }
    }
    
    // Buscar en reservas
    $reservasAll = $reservaModel->listarTodasLasReservas();
    foreach ($reservasAll as $reserva) {
        $nombreCompleto = ($reserva['Nombre'] ?? '') . ' ' . ($reserva['apellido'] ?? '');
        if (stripos($nombreCompleto, $searchTerm) !== false || 
            stripos($reserva['estado'], $searchTerm) !== false ||
            stripos($reserva['id_reserva'], $searchTerm) !== false) {
            $searchResults['reservas'][] = $reserva;
        }
    }
    
    // Buscar en mesas
    $mesasAll = $mesaModel->listarMesas();
    foreach ($mesasAll as $mesa) {
        if (stripos($mesa['Numero_mesa'], $searchTerm) !== false || 
            stripos($mesa['ubicacion'], $searchTerm) !== false ||
            stripos($mesa['capacidad'], $searchTerm) !== false) {
            $searchResults['mesas'][] = $mesa;
        }
    }
}

// Procesar acciones
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'eliminar' && isset($_GET['id'])) {
        $id = intval($_GET['id']);

        if ($id === intval($usuario['id_usuario'])) {
            echo "❌ No puedes eliminar tu propia cuenta.";
            exit;
        }

        if ($userModel->eliminarUsuario($id)) {
            header("Location: index.php?msg=eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el usuario.";
        }
    }

    if ($action === 'eliminarPlato' && isset($_GET['id'])) {
        $id_plato = intval($_GET['id']);
        
        if ($modelPlatos->eliminarPlato($id_plato)) {
            header("Location: index.php?msg=plato_eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el plato.";
        }
    }

    if ($action === 'editar' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        header("Location: editarUsuario.php?id=$id");
        exit;
    }

    if ($action === 'editarPlato' && isset($_GET['id'])) {
        $id_plato = intval($_GET['id']);
        header("Location: editarPlato.php?id=$id_plato");
        exit;
    }

    if ($action === 'cancelarReserva' && isset($_GET['id'])) {
        $id_reserva = intval($_GET['id']);
        
        if ($reservaModel->cambiarEstadoReserva($id_reserva, 'cancelada')) {
            header("Location: index.php?msg=reserva_cancelada");
            exit;
        } else {
            echo "❌ Error al cancelar la reserva.";
        }
    }

    if ($action === 'eliminarReserva' && isset($_GET['id'])) {
        $id_reserva = intval($_GET['id']);
        
        if ($reservaModel->eliminarReserva($id_reserva)) {
            header("Location: index.php?msg=reserva_eliminada");
            exit;
        } else {
            echo "❌ Error al eliminar la reserva.";
        }
    }

    if ($action === 'actualizarEstadoPedido' && isset($_GET['id']) && isset($_GET['estado'])) {
        $id_pedido = intval($_GET['id']);
        $nuevo_estado = $_GET['estado'];
        
        if ($pedidoModel->actualizarEstadoPedido($id_pedido, $nuevo_estado)) {
            header("Location: index.php?msg=estado_pedido_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar el estado del pedido.";
        }
    }

    if ($action === 'cancelarPedido' && isset($_GET['id'])) {
        $id_pedido = intval($_GET['id']);
        
        if ($pedidoModel->actualizarEstadoPedido($id_pedido, 'cancelado')) {
            header("Location: index.php?msg=pedido_cancelado");
            exit;
        } else {
            echo "❌ Error al cancelar el pedido.";
        }
    }

    // Acciones para mesas
    if ($action === 'eliminarMesa' && isset($_GET['id'])) {
        $id_mesa = intval($_GET['id']);
        
        if ($mesaModel->eliminarMesa($id_mesa)) {
            header("Location: index.php?msg=mesa_eliminada");
            exit;
        } else {
            echo "❌ Error al eliminar la mesa.";
        }
    }

    if ($action === 'editarMesa' && isset($_GET['id'])) {
        $id_mesa = intval($_GET['id']);
        header("Location: editarMesa.php?id=$id_mesa");
        exit;
    }

    if ($action === 'cambiarEstadoMesa' && isset($_GET['id']) && isset($_GET['estado'])) {
        $id_mesa = intval($_GET['id']);
        $nuevo_estado = ($_GET['estado'] === 'true');
        
        if ($mesaModel->cambiarEstadoMesa($id_mesa, $nuevo_estado)) {
            header("Location: index.php?msg=estado_mesa_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar el estado de la mesa.";
        }
    }
}

// Si no hay búsqueda activa, cargar todos los datos
if (empty($searchTerm)) {
    $usuarios = $userModel->listarusuarios();
    $reservas = $reservaModel->listarTodasLasReservas();
    $pedidos = $pedidoModel->obtenerTodosLosPedidos();
    $mesas = $mesaModel->listarMesas();
} else {
    // Usar resultados de búsqueda
    $usuarios = $searchResults['usuarios'];
    $reservas = $searchResults['reservas'];
    $pedidos = $searchResults['pedidos'];
    $platos = $searchResults['platos'];
    $mesas = $searchResults['mesas'];
}

$estadisticas = $pedidoModel->obtenerEstadisticas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PANEL DE ADMINISTRADOR - RESTAURANTE</title>
    <link rel="stylesheet" href="../css/usuarios.css">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="dashboard">
        <!-- Perfil del Administrador -->
        <div class="perfil-container">
            <h2>BIENVENIDO, <?= htmlspecialchars($usuario['Nombre']) ?></h2>
            <p>ROL: <?= $usuario['rol'] ?></p>
            <p>ID: #<?= $usuario['id_usuario'] ?></p>
            
            <!-- Barra de Búsqueda -->
            <div class="search-container">
                <form method="GET" action="" class="search-form">
                    <div class="search-group">
                        <input type="text" 
                               name="search" 
                               value="<?= htmlspecialchars($searchTerm) ?>" 
                               placeholder="🔍 BUSCAR EN TODAS LAS SECCIONES..."
                               class="search-input">
                        <button type="submit" class="search-btn">BUSCAR</button>
                        <?php if (!empty($searchTerm)): ?>
                            <a href="index.php" class="clear-search" title="Limpiar búsqueda">❌</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="button-group">
                <a href="../html/RegistrarUsuario.php" class="btn">➕ REGISTRAR USUARIO</a>
                <a href="crearMesa.php" class="btn">➕ Registrar MESA</a>
                <a href="FormularioMenu.php?action=crear" class="btn">➕ REGISTRAR PLATOS</a>
                <a href="../Controller/logout.php" class="btn btn-red">🚪 CERRAR SESIÓN</a>
            </div>
        </div>

        <!-- Sección Principal de Contenido -->
        <div class="main-content">
            <!-- Resultados de Búsqueda -->
            <?php if (!empty($searchTerm)): ?>
                <div class="search-results-header">
                    <h3>🔍 RESULTADOS DE BÚSQUEDA PARA: "<?= htmlspecialchars($searchTerm) ?>"</h3>
                    <div class="search-stats">
                        <span class="search-stat">Usuarios: <?= count($searchResults['usuarios']) ?></span>
                        <span class="search-stat">Platos: <?= count($searchResults['platos']) ?></span>
                        <span class="search-stat">Pedidos: <?= count($searchResults['pedidos']) ?></span>
                        <span class="search-stat">Reservas: <?= count($searchResults['reservas']) ?></span>
                        <span class="search-stat">Mesas: <?= count($searchResults['mesas']) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Estadísticas de Pedidos -->
            <div class="stats-container">
                <h3>📊 ESTADÍSTICAS DEL SISTEMA</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h4>TOTAL PEDIDOS</h4>
                        <p class="stat-number"><?= $estadisticas['total_pedidos'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>PENDIENTES</h4>
                        <p class="stat-number"><?= $estadisticas['pendientes'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>CONFIRMADOS</h4>
                        <p class="stat-number"><?= $estadisticas['confirmados'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>COMPLETADOS</h4>
                        <p class="stat-number"><?= $estadisticas['completados'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>CANCELADOS</h4>
                        <p class="stat-number"><?= $estadisticas['cancelados'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>TOTAL MESAS</h4>
                        <p class="stat-number"><?= count($mesas) ?></p>
                    </div>
                </div>
            </div>

            <!-- Gestión de Pedidos -->
            <div class="section-container">
                <h3>📦 GESTIÓN DE PEDIDOS <?php if (!empty($searchTerm)): ?><span class="search-badge"><?= count($pedidos) ?> resultados</span><?php endif; ?></h3>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'estado_pedido_actualizado'): ?>
                    <div class="msg success">✅ ESTADO DEL PEDIDO ACTUALIZADO CORRECTAMENTE</div>
                <?php endif; ?>
                
                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'pedido_cancelado'): ?>
                    <div class="msg success">✅ PEDIDO CANCELADO CORRECTAMENTE</div>
                <?php endif; ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>FECHA</th>
                                <th>HORA</th>
                                <th>USUARIO</th>
                                <th>EMAIL</th>
                                <th>ITEMS</th>
                                <th>TOTAL</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pedidos)): ?>
                                <?php foreach ($pedidos as $pedido): ?>
                                    <tr>
                                        <td>#<?= $pedido['id_pedido'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($pedido['fecha'])) ?></td>
                                        <td><?= date('H:i', strtotime($pedido['hora'])) ?></td>
                                        <td><?= htmlspecialchars($pedido['usuario_nombre']) ?></td>
                                        <td><?= htmlspecialchars($pedido['usuario_email']) ?></td>
                                        <td><?= $pedido['total_items'] ?> ITEMS</td>
                                        <td>
                                        <?php
                                        // Asegurar que el total sea un número válido
                                        $total = $pedido['total_pedido'] ?? 0;
                                        $total_numerico = is_numeric($total) ? floatval($total) : 0;
                                        ?>
                                        $<?= number_format($total_numerico, 2) ?>
                                        </td>
                                        <td>
                                        <span class="status-badge status-<?= $pedido['estado'] ?>">
                                            <?= strtoupper($pedido['estado']) ?>
                                        </span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?= $pedido['estado'] ?>">
                                                <?= strtoupper($pedido['estado']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="status-select" onchange="actualizarEstado(<?= $pedido['id_pedido'] ?>, this.value)">
                                                <option value="pendiente" <?= $pedido['estado'] === 'pendiente' ? 'selected' : ''; ?>>PENDIENTE</option>
                                                <option value="confirmado" <?= $pedido['estado'] === 'confirmado' ? 'selected' : ''; ?>>CONFIRMADO</option>
                                                <option value="completado" <?= $pedido['estado'] === 'completado' ? 'selected' : ''; ?>>COMPLETADO</option>
                                                <option value="cancelado" <?= $pedido['estado'] === 'cancelado' ? 'selected' : ''; ?>>CANCELADO</option>
                                            </select>
                                            <a href="index.php?action=cancelarPedido&id=<?= $pedido['id_pedido'] ?>" 
                                               class="btn btn-small btn-red" 
                                               onclick="return confirm('¿ESTÁS SEGURO DE CANCELAR ESTE PEDIDO?')">
                                                ❌
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="no-data">
                                        <?php if (!empty($searchTerm)): ?>
                                            NO SE ENCONTRARON PEDIDOS PARA "<?= htmlspecialchars($searchTerm) ?>"
                                        <?php else: ?>
                                            NO HAY PEDIDOS REGISTRADOS
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gestión de Usuarios -->
            <div class="section-container">
                <h3>👥 GESTIÓN DE USUARIOS <?php if (!empty($searchTerm)): ?><span class="search-badge"><?= count($usuarios) ?> resultados</span><?php endif; ?></h3>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
                    <div class="msg success">✅ USUARIO ELIMINADO CORRECTAMENTE</div>
                <?php endif; ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE</th>
                                <th>EMAIL</th>
                                <th>ROL</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td><?= $u['id_usuario'] ?></td>
                                    <td><?= htmlspecialchars($u['Nombre'] . ' ' . $u['apellido']) ?></td>
                                    <td><?= htmlspecialchars($u['Correo']) ?></td>
                                    <td>
                                        <span class="role-badge role-<?= strtolower($u['rol']) ?>">
                                            <?= htmlspecialchars($u['rol']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="index.php?action=editar&id=<?= $u['id_usuario'] ?>" class="btn btn-small">✏️</a>
                                        <a href="index.php?action=eliminar&id=<?= $u['id_usuario'] ?>" class="btn btn-small btn-red" onclick="return confirm('¿ESTÁS SEGURO DE ELIMINAR ESTE USUARIO?');">🗑️</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($usuarios)): ?>
                                <tr>
                                    <td colspan="5" class="no-data">
                                        <?php if (!empty($searchTerm)): ?>
                                            NO SE ENCONTRARON USUARIOS PARA "<?= htmlspecialchars($searchTerm) ?>"
                                        <?php else: ?>
                                            NO HAY USUARIOS REGISTRADOS
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gestión de Platos -->
            <div class="section-container">
                <h3>🍽️ GESTIÓN DE PLATOS <?php if (!empty($searchTerm)): ?><span class="search-badge"><?= count($platos) ?> resultados</span><?php endif; ?></h3>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'plato_eliminado'): ?>
                    <div class="msg success">✅ PLATO ELIMINADO CORRECTAMENTE</div>
                <?php endif; ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE</th>
                                <th>DESCRIPCIÓN</th>
                                <th>PRECIO</th>
                                <th>DISPONIBLE</th>
                                <th>IMAGEN</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($platos)): ?>
                                <?php foreach ($platos as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['id_menu']) ?></td>
                                        <td><?= htmlspecialchars($p['nombre_plato']) ?></td>
                                        <td class="description-cell"><?= htmlspecialchars($p['descripcion']) ?></td>
                                        <td>$<?= number_format($p['precio'], 2) ?></td>
                                        <td>
                                            <span class="availability-badge <?= $p['disponible'] ? 'available' : 'unavailable' ?>">
                                                <?= $p['disponible'] ? 'DISPONIBLE' : 'NO DISPONIBLE' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($p['imagen'])): ?>
                                                <img src="../img/platos/<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre_plato']) ?>" class="plato-image">
                                            <?php else: ?>
                                                <span class="no-image">SIN IMAGEN</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="index.php?action=editarPlato&id=<?= $p['id_menu'] ?>" class="btn btn-small">✏️</a>
                                            <a href="index.php?action=eliminarPlato&id=<?= $p['id_menu'] ?>" class="btn btn-small btn-red" onclick="return confirm('¿SEGURO QUE DESEAS ELIMINAR ESTE PLATO?');">🗑️</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="no-data">
                                        <?php if (!empty($searchTerm)): ?>
                                            NO SE ENCONTRARON PLATOS PARA "<?= htmlspecialchars($searchTerm) ?>"
                                        <?php else: ?>
                                            NO HAY PLATOS REGISTRADOS
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gestión de Reservas -->
            <div class="section-container">
                <h3>📋 GESTIÓN DE RESERVAS <?php if (!empty($searchTerm)): ?><span class="search-badge"><?= count($reservas) ?> resultados</span><?php endif; ?></h3>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'reserva_cancelada'): ?>
                    <div class="msg success">✅ RESERVA CANCELADA CORRECTAMENTE</div>
                <?php endif; ?>
                
                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'reserva_eliminada'): ?>
                    <div class="msg success">✅ RESERVA ELIMINADA CORRECTAMENTE</div>
                <?php endif; ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>USUARIO</th>
                                <th>FECHA</th>
                                <th>HORA</th>
                                <th>MESA</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reservas)): ?>
                                <?php foreach ($reservas as $reserva): ?>
                                    <tr>
                                        <td><?= $reserva['id_reserva'] ?></td>
                                        <td>
                                            <?= htmlspecialchars($reserva['Nombre'] ?? 'N/A') ?> 
                                            <?= htmlspecialchars($reserva['apellido'] ?? '') ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($reserva['fecha'])) ?></td>
                                        <td><?= date('H:i', strtotime($reserva['hora'])) ?></td>
                                        <td>MESA <?= $reserva['Numero_mesa'] ?? $reserva['numero_mesa'] ?? 'N/A' ?></td>
                                        <td>
                                            <span class="status-badge status-<?= $reserva['estado'] ?>">
                                                <?= strtoupper($reserva['estado']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($reserva['estado'] == 'confirmada'): ?>
                                                <a href="index.php?action=cancelarReserva&id=<?= $reserva['id_reserva'] ?>" 
                                                   class="btn btn-small btn-warning" 
                                                   onclick="return confirm('¿ESTÁS SEGURO DE CANCELAR ESTA RESERVA?')">
                                                    ❌
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="index.php?action=eliminarReserva&id=<?= $reserva['id_reserva'] ?>" 
                                               class="btn btn-small btn-red" 
                                               onclick="return confirm('¿ESTÁS SEGURO DE ELIMINAR PERMANENTEMENTE ESTA RESERVA?')">
                                                🗑️
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="no-data">
                                        <?php if (!empty($searchTerm)): ?>
                                            NO SE ENCONTRARON RESERVAS PARA "<?= htmlspecialchars($searchTerm) ?>"
                                        <?php else: ?>
                                            NO HAY RESERVAS REGISTRADAS
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gestión de Mesas -->
            <div class="section-container">
                <h3>🪑 GESTIÓN DE MESAS <?php if (!empty($searchTerm)): ?><span class="search-badge"><?= count($mesas) ?> resultados</span><?php endif; ?></h3>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'mesa_eliminada'): ?>
                    <div class="msg success">✅ MESA ELIMINADA CORRECTAMENTE</div>
                <?php endif; ?>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'estado_mesa_actualizado'): ?>
                    <div class="msg success">✅ ESTADO DE MESA ACTUALIZADO CORRECTAMENTE</div>
                <?php endif; ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NÚMERO</th>
                                <th>CAPACIDAD</th>
                                <th>UBICACIÓN</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($mesas)): ?>
                                <?php foreach ($mesas as $mesa): ?>
                                    <tr>
                                        <td>#<?= $mesa['id_mesa'] ?></td>
                                        <td>MESA <?= $mesa['Numero_mesa'] ?></td>
                                        <td><?= $mesa['capacidad'] ?> PERSONAS</td>
                                        <td><?= htmlspecialchars($mesa['ubicacion']) ?></td>
                                        <td>
                                            <span class="status-badge <?= $mesa['estado'] ? 'status-disponible' : 'status-cancelado' ?>">
                                                <?= $mesa['estado'] ? 'DISPONIBLE' : 'NO DISPONIBLE' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button onclick="cambiarEstadoMesa(<?= $mesa['id_mesa'] ?>, <?= $mesa['estado'] ? 'false' : 'true' ?>)" 
                                                    class="btn btn-small <?= $mesa['estado'] ? 'btn-warning' : 'btn-success' ?>">
                                                <?= $mesa['estado'] ? '❌ NO DISP.' : '✅ DISP.' ?>
                                            </button>
                                            <a href="index.php?action=editarMesa&id=<?= $mesa['id_mesa'] ?>" class="btn btn-small">✏️</a>
                                            <a href="index.php?action=eliminarMesa&id=<?= $mesa['id_mesa'] ?>" 
                                               class="btn btn-small btn-red" 
                                               onclick="return confirm('¿ESTÁS SEGURO DE ELIMINAR LA MESA <?= $mesa['Numero_mesa'] ?>? SE PERDERÁN TODOS LOS DATOS RELACIONADOS.');">
                                                🗑️
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="no-data">
                                        <?php if (!empty($searchTerm)): ?>
                                            NO SE ENCONTRARON MESAS PARA "<?= htmlspecialchars($searchTerm) ?>"
                                        <?php else: ?>
                                            NO HAY MESAS REGISTRADAS
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function actualizarEstado(idPedido, nuevoEstado) {
            if (confirm('¿ESTÁS SEGURO DE CAMBIAR EL ESTADO DEL PEDIDO?')) {
                window.location.href = `index.php?action=actualizarEstadoPedido&id=${idPedido}&estado=${nuevoEstado}`;
            }
        }

        function cambiarEstadoMesa(idMesa, nuevoEstado) {
            if (confirm('¿ESTÁS SEGURO DE CAMBIAR EL ESTADO DE LA MESA?')) {
                window.location.href = `index.php?action=cambiarEstadoMesa&id=${idMesa}&estado=${nuevoEstado}`;
            }
        }

        // Auto-focus en la barra de búsqueda
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.focus();
            }
        });
    </script>
</body>
</html>