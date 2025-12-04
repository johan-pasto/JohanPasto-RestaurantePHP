<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Cargar modelos
require_once __DIR__ . '/../model/platos.php';
require_once __DIR__ . '/../model/pedido.php';

$platoModel = new Plato();
$pedidoModel = new PedidoModel();
$platos = $platoModel->obtenerTodosLosPlatos();

// Filtrar solo platos disponibles
$platosDisponibles = array_filter($platos, function($plato) {
    return $plato['disponible'] == 1;
});

// Manejar mensajes
$mensaje = '';
$tipoMensaje = '';
if (isset($_GET['success'])) {
    $tipoMensaje = 'success';
    $mensaje = '✅ Pedido realizado exitosamente';
} elseif (isset($_GET['error'])) {
    $tipoMensaje = 'error';
    switch ($_GET['error']) {
        case 'platos_requeridos': $mensaje = '❌ Debes seleccionar al menos un plato'; break;
        case 'error_crear_pedido': $mensaje = '❌ Error al crear el pedido'; break;
        default: $mensaje = '❌ Error al procesar el pedido'; break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a href="./secreto.php"><title>Menu - Pollo Eats</title></a>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
        :root {
            --primary: #d4a574;
            --secondary: #8b4513;
            --accent: #e6b89c;
            --success: #a8c686;
            --danger: #d4a574;
            --dark: #2d1b0e;
            --light: #f5f1e8;
            --card-bg: #ffffff;
        }
        
        body {
            background: linear-gradient(135deg, #f9f5f0 0%, #f0e6d6 100%);
            color: #333;
            min-height: 100vh;
            padding-top: 60px;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 25px;
        }
        
        .header h1 {
            color: var(--dark);
            font-size: 2.2em;
            margin-bottom: 8px;
            font-weight: 300;
            letter-spacing: -0.5px;
        }
        
        .platos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .plato-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 0;
            border: 1px solid #e8e0d5;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
        }
        
        .plato-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }
        
        .plato-imagen-container {
            position: relative;
            height: 140px;
            overflow: hidden;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .plato-imagen {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .plato-card:hover .plato-imagen {
            transform: scale(1.05);
        }
        
        .imagen-default {
            width: 100%;
            height: 140px;
            background: linear-gradient(135deg, var(--light) 0%, var(--accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            color: var(--secondary);
            opacity: 0.7;
        }
        
        .plato-content {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .plato-info h5 {
            color: var(--dark);
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1.1em;
            line-height: 1.3;
        }
        
        .plato-descripcion {
            color: #666;
            font-size: 0.85em;
            margin-bottom: 12px;
            line-height: 1.4;
            flex-grow: 1;
        }
        
        .plato-precio {
            color: var(--secondary);
            font-weight: 600;
            font-size: 1.2em;
            margin-bottom: 12px;
        }
        
        .cantidad-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding: 10px 0 0 0;
            border-top: 1px solid #f0f0f0;
        }
        
        .cantidad-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9em;
        }
        
        .cantidad-btn:hover {
            background: var(--secondary);
            transform: scale(1.05);
        }
        
        .cantidad-display {
            font-size: 1em;
            font-weight: 600;
            min-width: 25px;
            text-align: center;
            color: var(--dark);
        }
        
        .resumen-section {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #e8e0d5;
        }
        
        .resumen-section h3 {
            color: var(--dark);
            margin-bottom: 15px;
            text-align: center;
            font-weight: 400;
            font-size: 1.3em;
        }
        
        .lista-pedidos {
            min-height: 80px;
            margin-bottom: 15px;
        }
        
        .item-pedido {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }
        
        .item-pedido:last-child {
            border-bottom: none;
        }
        
        .item-nombre {
            flex: 2;
            color: #555;
            font-size: 0.9em;
        }
        
        .item-cantidad {
            flex: 1;
            text-align: center;
            color: var(--primary);
            font-weight: 500;
            font-size: 0.9em;
        }
        
        .item-subtotal {
            flex: 1;
            text-align: right;
            color: var(--secondary);
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .total-pedido {
            text-align: center;
            padding: 12px;
            background: rgba(212, 165, 116, 0.1);
            border-radius: 8px;
            border: 1px solid var(--primary);
            margin-top: 12px;
        }
        
        .total-pedido strong {
            color: var(--secondary);
            font-size: 1.2em;
        }
        
        .button-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 25px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 25px;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }
        
        .btn-primary:hover:not(:disabled) {
            background: var(--secondary);
            transform: translateY(-1px);
        }
        
        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .btn-secondary {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 10px 25px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.9em;
        }
        
        .btn-secondary:hover {
            background: rgba(212, 165, 116, 0.1);
        }

        /* Layout con dos columnas para tarjetas y resumen */
        .main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }
        
        .platos-section {
            grid-column: 1;
        }
        
        .resumen-container {
            grid-column: 2;
            position: sticky;
            top: 80px;
        }
        .inter{
            color:gray;
            font-size:10px;
            margin: 0 10px
        }
        
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .platos-section {
                grid-column: 1;
            }
            
            .resumen-container {
                grid-column: 1;
                position: static;
            }
            
            .platos-grid {
                grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .platos-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .header h1 {
                font-size: 1.8em;
            }
            
            .container {
                padding: 0 15px;
            }
            
            .plato-content {
                padding: 12px;
            }
            
            .plato-imagen-container {
                height: 120px;
            }
            
            .imagen-default {
                height: 120px;
                font-size: 1.8em;
            }
           
        }
        
        @media (max-width: 480px) {
            .platos-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar (usa el mismo que en menu.php) -->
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
                    

                    <li class="nav-item"><a class="nav-link active" href="./pedidos.php">MENU</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Reser_Dom.php">Reservas/Domicilio</a></li>
                </ul>
                
                <div class="navbar-nav">
                    <?php if ($_SESSION['usuario']): ?>
                        <span class="navbar-text me-3">Hola, <?= htmlspecialchars($_SESSION['usuario']['Nombre']) ?></span>
                        <a class="nav-link" href="../Controller/logout.php">Cerrar sesión</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <a href="./secreto.php"><h1 class="inter">?</h1></a>
    </nav>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1> MENU</h1>
            
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipoMensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Formulario de Pedido -->
        <form method="POST" action="../controller/PedidoControlador.php" id="formulario-pedido">
            <input type="hidden" name="action" value="crear">
            <input type="hidden" name="pedido_data" id="pedido-data">

            <!-- Lista de Platos Disponibles -->
            <div class="mb-4">
                <h3 class="text-center mb-4" style="color: var(--primary);">🍽️ Platos Disponibles</h3>
                
                <?php if (empty($platosDisponibles)): ?>
                    <div class="alert alert-info text-center">
                        <h4>😔 No hay platos disponibles</h4>
                        <p>Por favor, vuelve más tarde.</p>
                    </div>
                <?php else: ?>
                    <div class="platos-grid">
                        <?php foreach ($platosDisponibles as $plato): ?>
                            <div class="plato-card" data-id="<?php echo $plato['id_menu']; ?>">
                                <!-- Imagen del plato -->
                                <div class="plato-imagen-container">
                                    <?php if (!empty($plato['imagen'])): ?>
                                        <img src="../img/platos/<?php echo htmlspecialchars($plato['imagen']); ?>" 
                                             alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                                             class="plato-imagen">
                                    <?php else: ?>
                                        <div class="imagen-default">🍽️</div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="plato-info">
                                    <h5><?php echo htmlspecialchars($plato['nombre_plato']); ?></h5>
                                    <p class="plato-descripcion"><?php echo htmlspecialchars($plato['descripcion']); ?></p>
                                    <p class="plato-precio">$<?php echo number_format($plato['precio'], 2); ?></p>
                                </div>
                                
                                <div class="cantidad-control">
                                    <button type="button" class="cantidad-btn disminuir">-</button>
                                    <span class="cantidad-display">0</span>
                                    <button type="button" class="cantidad-btn aumentar">+</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Resumen del Pedido -->
            <div class="resumen-section">
                <h3>📋 Resumen de tu Pedido</h3>
                <div id="lista-pedidos" class="lista-pedidos">
                    <p class="mensaje-vacio">No hay productos seleccionados</p>
                </div>
                <div class="total-pedido">
                    <strong>Total: $<span id="total">0.00</span></strong>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="button-group">
                <button type="submit" class="btn btn-primary" id="confirmar-pedido" disabled>
                    ✅ Confirmar Pedido
                </button>
                <button type="button" class="btn btn-secondary" id="limpiar-pedido">
                    🗑️ Limpiar Pedido
                </button>
            </div>
        </form>

        <!-- Enlace para volver -->
        <div class="text-center mt-4">
            <a href="./menu.php" class="volver">← Volver al Menú</a>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const platos = document.querySelectorAll('.plato-card');
            const listaPedidos = document.getElementById('lista-pedidos');
            const totalElement = document.getElementById('total');
            const btnConfirmar = document.getElementById('confirmar-pedido');
            const btnLimpiar = document.getElementById('limpiar-pedido');
            const mensajeVacio = listaPedidos.querySelector('.mensaje-vacio');
            const pedidoDataInput = document.getElementById('pedido-data');
            
            let pedido = {};
            let total = 0;
            
            // Precios y nombres de los platos
            const precios = {};
            const nombres = {};
            
            <?php foreach ($platosDisponibles as $plato): ?>
                precios[<?php echo $plato['id_menu']; ?>] = <?php echo $plato['precio']; ?>;
                nombres[<?php echo $plato['id_menu']; ?>] = '<?php echo addslashes($plato['nombre_plato']); ?>';
            <?php endforeach; ?>
            
            // Función para actualizar el resumen del pedido
            function actualizarResumen() {
                listaPedidos.innerHTML = '';
                total = 0;
                
                if (Object.keys(pedido).length === 0) {
                    listaPedidos.appendChild(mensajeVacio);
                    btnConfirmar.disabled = true;
                    totalElement.textContent = '0.00';
                    pedidoDataInput.value = '';
                    return;
                }
                
                let hayProductos = false;
                
                for (const id in pedido) {
                    if (pedido[id] > 0) {
                        hayProductos = true;
                        const item = document.createElement('div');
                        item.className = 'item-pedido';
                        
                        const cantidad = pedido[id];
                        const precio = precios[id];
                        const subtotal = cantidad * precio;
                        total += subtotal;
                        
                        item.innerHTML = `
                            <span class="item-nombre">${nombres[id]}</span>
                            <span class="item-cantidad">${cantidad} x $${precio.toFixed(2)}</span>
                            <span class="item-subtotal">$${subtotal.toFixed(2)}</span>
                        `;
                        
                        listaPedidos.appendChild(item);
                    }
                }
                
                if (hayProductos) {
                    totalElement.textContent = total.toFixed(2);
                    btnConfirmar.disabled = false;
                    
                    // Preparar datos para enviar al servidor
                    const pedidoArray = [];
                    for (const id in pedido) {
                        if (pedido[id] > 0) {
                            pedidoArray.push({
                                id_menu: parseInt(id),
                                cantidad: pedido[id]
                            });
                        }
                    }
                    pedidoDataInput.value = JSON.stringify(pedidoArray);
                } else {
                    listaPedidos.appendChild(mensajeVacio);
                    btnConfirmar.disabled = true;
                    totalElement.textContent = '0.00';
                    pedidoDataInput.value = '';
                }
            }
            
            // Añadir event listeners a los botones de cantidad
            platos.forEach(plato => {
                const id = plato.getAttribute('data-id');
                const btnAumentar = plato.querySelector('.aumentar');
                const btnDisminuir = plato.querySelector('.disminuir');
                const display = plato.querySelector('.cantidad-display');
                
                // Inicializar el pedido para este plato
                pedido[id] = 0;
                
                btnAumentar.addEventListener('click', function() {
                    pedido[id]++;
                    display.textContent = pedido[id];
                    actualizarResumen();
                });
                
                btnDisminuir.addEventListener('click', function() {
                    if (pedido[id] > 0) {
                        pedido[id]--;
                        display.textContent = pedido[id];
                        actualizarResumen();
                    }
                });
            });
            
            // Botón limpiar pedido
            btnLimpiar.addEventListener('click', function() {
                platos.forEach(plato => {
                    const id = plato.getAttribute('data-id');
                    const display = plato.querySelector('.cantidad-display');
                    pedido[id] = 0;
                    display.textContent = '0';
                });
                actualizarResumen();
            });
            
            // Validación del formulario
            document.getElementById('formulario-pedido').addEventListener('submit', function(e) {
                if (Object.keys(pedido).length === 0 || total === 0) {
                    e.preventDefault();
                    alert('Por favor, selecciona al menos un plato.');
                    return false;
                }
            });

            // Auto-ocultar mensajes después de 5 segundos
            setTimeout(() => {
                const mensajes = document.querySelectorAll('.mensaje');
                mensajes.forEach(mensaje => {
                    mensaje.style.transition = 'opacity 0.5s ease';
                    mensaje.style.opacity = '0';
                    setTimeout(() => mensaje.remove(), 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>