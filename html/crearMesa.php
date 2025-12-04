<?php
session_start();
require_once __DIR__ . '/../model/Mesa.php';
require_once __DIR__ . '/../model/usuario.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$userModel = new UsuarioModel();

if ($usuario['rol'] !== 'Admin') {
    die("Acceso denegado. Esta sección es solo para administradores.");
}

$mesaModel = new MesaModel();
$error = '';
$success = '';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_mesa = trim($_POST['numero_mesa']);
    $ubicacion = trim($_POST['ubicacion']);
    $capacidad = intval($_POST['capacidad']);
    $estado = isset($_POST['estado']) ? true : false;

    // Validaciones
    if (empty($numero_mesa) || empty($ubicacion) || $capacidad <= 0) {
        $error = '❌ TODOS LOS CAMPOS SON OBLIGATORIOS Y LA CAPACIDAD DEBE SER MAYOR A 0';
    } elseif ($mesaModel->existeNumeroMesa($numero_mesa)) {
        $error = '❌ YA EXISTE UNA MESA CON ESE NÚMERO';
    } else {
        // Crear la mesa
        if ($mesaModel->crearMesa($numero_mesa, $ubicacion, $capacidad, $estado)) {
            $success = '✅ MESA CREADA CORRECTAMENTE';
            // Limpiar campos
            $_POST = array();
        } else {
            $error = '❌ ERROR AL CREAR LA MESA';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CREAR NUEVA MESA - ADMIN</title>
    <link rel="stylesheet" href="../css/usuarios.css">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #00f3ff;
        }
        
        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #00f3ff;
            box-shadow: 0 0 10px rgba(0, 243, 255, 0.3);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-checkbox {
            width: 20px;
            height: 20px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn-full {
            flex: 1;
        }
    </style>
</head>
<body>
    
    <div class="dashboard">
        <!-- Perfil del Administrador -->
        <div class="perfil-container">
            <h2>CREAR NUEVA MESA</h2>
            <p>ADMIN: <?= htmlspecialchars($usuario['Nombre']) ?></p>
            
            <div class="button-group">
                <a href="index.php" class="btn">← VOLVER AL PANEL</a>
                <a href="../Controller/logout.php" class="btn btn-red">🚪 CERRAR SESIÓN</a>
            </div>
        </div>

        <!-- Formulario de creación -->
        <div class="main-content">
            <div class="form-container">
                <h3 style="text-align: center; margin-bottom: 30px; color: #00f3ff;">➕ AÑADIR NUEVA MESA</h3>

                <?php if ($error): ?>
                    <div class="msg error"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="msg success"><?= $success ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label" for="numero_mesa">NÚMERO DE MESA *</label>
                        <input type="number" 
                               id="numero_mesa" 
                               name="numero_mesa" 
                               value="<?= htmlspecialchars($_POST['numero_mesa'] ?? '') ?>" 
                               class="form-input" 
                               min="1" 
                               max="999"
                               required
                               placeholder="EJ: 1, 2, 3...">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ubicacion">UBICACIÓN *</label>
                        <select id="ubicacion" name="ubicacion" class="form-input" required>
                            <option value="">SELECCIONA UNA UBICACIÓN</option>
                            <option value="Interior" <?= ($_POST['ubicacion'] ?? '') === 'Interior' ? 'selected' : '' ?>>INTERIOR</option>
                            <option value="Terraza" <?= ($_POST['ubicacion'] ?? '') === 'Terraza' ? 'selected' : '' ?>>TERRAZA</option>
                            <option value="Ventana" <?= ($_POST['ubicacion'] ?? '') === 'Ventana' ? 'selected' : '' ?>>VENTANA</option>
                            <option value="Salón Principal" <?= ($_POST['ubicacion'] ?? '') === 'Salón Principal' ? 'selected' : '' ?>>SALÓN PRINCIPAL</option>
                            <option value="Zona VIP" <?= ($_POST['ubicacion'] ?? '') === 'Zona VIP' ? 'selected' : '' ?>>ZONA VIP</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="capacidad">CAPACIDAD (PERSONAS) *</label>
                        <input type="number" 
                               id="capacidad" 
                               name="capacidad" 
                               value="<?= htmlspecialchars($_POST['capacidad'] ?? '') ?>" 
                               class="form-input" 
                               min="1" 
                               max="20"
                               required
                               placeholder="EJ: 2, 4, 6...">
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" 
                                   id="estado" 
                                   name="estado" 
                                   class="form-checkbox"
                                   <?= isset($_POST['estado']) ? 'checked' : 'checked' ?>>
                            <label class="form-label" for="estado" style="margin: 0;">MESA DISPONIBLE</label>
                        </div>
                        <small style="color: #aaa; font-size: 12px;">Si no está marcada, la mesa no estará disponible para reservas</small>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-full">💾 GUARDAR MESA</button>
                        <a href="index.php" class="btn btn-red btn-full">❌ CANCELAR</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus en el primer campo
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('numero_mesa').focus();
        });
    </script>
</body>
</html>