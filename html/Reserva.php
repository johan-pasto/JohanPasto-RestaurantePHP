<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../model/reserva.php';
$reservaModel = new ReservaModel();
$reservas = $reservaModel->listarReservasUsuario($_SESSION['usuario']['id_usuario']);
$mesas = $reservaModel->listarMesas();

// Manejar mensajes
$mensaje = '';
$tipoMensaje = '';
if (isset($_GET['success'])) {
    $tipoMensaje = 'success';
    switch ($_GET['success']) {
        case 'reserva_creada': $mensaje = '✅ Reserva creada exitosamente'; break;
        case 'reserva_actualizada': $mensaje = '✅ Reserva actualizada exitosamente'; break;
        case 'reserva_eliminada': $mensaje = '✅ Reserva eliminada exitosamente'; break;
        case 'reserva_cancelada': $mensaje = '✅ Reserva cancelada exitosamente'; break;
    }
} elseif (isset($_GET['error'])) {
    $tipoMensaje = 'error';
    switch ($_GET['error']) {
        case 'campos_requeridos': $mensaje = '❌ Todos los campos son requeridos'; break;
        case 'mesa_no_disponible': $mensaje = '❌ La mesa no está disponible en esa fecha y hora'; break;
        case 'error_crear_reserva': $mensaje = '❌ Error al crear la reserva'; break;
        case 'no_autenticado': $mensaje = '❌ Debes iniciar sesión para hacer reservas'; break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservas</title>
    <link rel="stylesheet" href="../css/reservas.css">
</head>
<body>
    <div class="container">
        <div class="header">

            
            <h2>📅 Sistema de Reservas</h2>
            <p>Gestiona tus reservas de manera eficiente</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipoMensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Formulario Agendar/Editar Reserva -->
        <div class="form-section">
            <h3><?php echo isset($_GET['editar']) ? '✏️ Editar Reserva' : '➕ Agendar Nueva Reserva'; ?></h3>
            <form method="POST" action="../controller/reservaControlador.php">
                <input type="hidden" name="action" value="<?php echo isset($_GET['editar']) ? 'editar' : 'crear'; ?>">
                <?php if (isset($_GET['editar'])): ?>
                    <input type="hidden" name="id_reserva" value="<?php echo $_GET['editar']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="fecha">📅 Fecha:</label>
                    <input type="date" id="fecha" name="fecha" required 
                           value="<?php echo $_GET['fecha_editar'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label for="hora">⏰ Hora:</label>
                    <input type="time" id="hora" name="hora" required
                           value="<?php echo $_GET['hora_editar'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label for="mesa">🍽️ Mesa:</label>
                    <select id="mesa" name="id_mesa" required>
                        <option value="">Selecciona una mesa</option>
                        <?php foreach ($mesas as $mesa): ?>
                            <option value="<?php echo $mesa['id_mesa']; ?>"
                                <?php echo (isset($_GET['mesa_editar']) && $_GET['mesa_editar'] == $mesa['id_mesa']) ? 'selected' : ''; ?>>
                                Mesa <?php echo $mesa['Numero_mesa']; ?> - (<?php echo $mesa['capacidad']; ?> personas)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <?php echo isset($_GET['editar']) ? '💾 Actualizar Reserva' : '✅ Agendar Reserva'; ?>
                    </button>
                    
                    <?php if (isset($_GET['editar'])): ?>
                        <a href="reservas.php" class="btn btn-secondary">❌ Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Lista de Reservas Existentes -->
        <div class="reservas-section">
            <h3>📋 Mis Reservas</h3>
            
            <?php if (empty($reservas)): ?>
                <p>No tienes reservas activas.</p>
            <?php else: ?>
                <?php foreach ($reservas as $reserva): ?>
                    <div class="reserva-card">
                        <div class="reserva-info">
                            <h4>Reserva #<?php echo $reserva['id_reserva']; ?></h4>
                            <p><strong>Fecha:</strong> <?php echo date('d M Y', strtotime($reserva['fecha'])); ?></p>
                            <p><strong>Hora:</strong> <?php echo date('H:i', strtotime($reserva['hora'])); ?></p>
                            <p><strong>Mesa:</strong> Mesa <?php echo $reserva['Numero_mesa']; ?> (<?php echo $reserva['capacidad']; ?> personas)</p>
                            <p><strong>Estado:</strong> 
                                <span class="estado estado-<?php echo $reserva['estado']; ?>">
                                    <?php echo ucfirst($reserva['estado']); ?>
                                </span>
                            </p>
                        </div>
                        <div class="reserva-actions">
                            <?php if ($reserva['estado'] == 'confirmada'): ?>
                                <a href="Reserva.php?editar=<?php echo $reserva['id_reserva']; ?>&fecha_editar=<?php echo $reserva['fecha']; ?>&hora_editar=<?php echo $reserva['hora']; ?>&mesa_editar=<?php echo $reserva['id_mesa']; ?>" 
                                   class="btn btn-edit">✏️ Editar</a>
                                
                                <form method="POST" action="../controller/reservaControlador.php" style="display: inline;">
                                    <input type="hidden" name="action" value="cancelar">
                                    <input type="hidden" name="id_reserva" value="<?php echo $reserva['id_reserva']; ?>">
                                    <button type="submit" class="btn btn-cancel" 
                                            onclick="return confirm('¿Estás seguro de que quieres cancelar esta reserva?')">
                                        ❌ Cancelar
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <form method="POST" action="../controller/reservaControlador.php" style="display: inline;">
                                <input type="hidden" name="action" value="eliminar">
                                <input type="hidden" name="id_reserva" value="<?php echo $reserva['id_reserva']; ?>">
                                <button type="submit" class="btn btn-delete" 
                                        onclick="return confirm('¿Estás seguro de que quieres ELIMINAR permanentemente esta reserva?')">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="button-group">
        <a href="./indexP.php" class="volver">Volver</a>
        </div>
    </div>

    <script>
        // Validación básica del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const fecha = document.getElementById('fecha').value;
            const hora = document.getElementById('hora').value;
            const mesa = document.getElementById('mesa').value;
            
            if (!fecha || !hora || !mesa) {
                e.preventDefault();
                alert('Por favor, completa todos los campos requeridos.');
                return false;
            }
            
            // Validar que la fecha no sea en el pasado
            const fechaReserva = new Date(fecha + 'T' + hora);
            const ahora = new Date();
            
            if (fechaReserva < ahora) {
                e.preventDefault();
                alert('No puedes hacer reservas en fechas pasadas.');
                return false;
            }
        });

        // Funcionalidad para mensajes de éxito/error
        setTimeout(() => {
            const mensajes = document.querySelectorAll('.mensaje');
            mensajes.forEach(mensaje => {
                mensaje.style.transition = 'opacity 0.5s ease';
                mensaje.style.opacity = '0';
                setTimeout(() => mensaje.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>