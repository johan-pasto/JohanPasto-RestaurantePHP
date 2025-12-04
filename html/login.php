<?php
// Mostrar mensajes de error
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'credenciales_invalidas':
            $error_message = '❌ Correo electrónico o contraseña incorrectos. Por favor, inténtalo de nuevo.';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema FNAF</title>
    
    <style>
        /* ESTILOS BASE PARA EL FORMULARIO */
        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        form {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }
        
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00f3ff;
            text-shadow: 0 0 10px rgba(0, 243, 255, 0.5);
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #a8dadc;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #00f3ff, #0077ff);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 243, 255, 0.4);
        }
        
        a {
            color: #b967ff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
        }
        
        a:hover {
            text-decoration: underline;
            text-shadow: 0 0 10px rgba(185, 103, 255, 0.8);
        }

        /* ESTILOS SOLO PARA MENSAJES - VERSIÓN SEGURA */
        .messages-container {
            margin: 20px 0;
            position: relative;
            z-index: 10;
        }

        .alert {
            position: relative;
            padding: 15px 20px 15px 50px;
            border-radius: 8px;
            margin: 15px 0;
            font-weight: 600;
            text-align: center;
            font-size: 14px;
            border: 1px solid;
            backdrop-filter: blur(10px);
        }

        .alert-error {
            background: rgba(255, 0, 60, 0.1);
            color: #ff003c;
            border-color: #ff003c;
            text-shadow: 0 0 8px rgba(255, 0, 60, 0.5);
            animation: errorPulse 2s infinite alternate;
        }

        .alert::before {
            content: '⚠';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }

        @keyframes errorPulse {
            0% { box-shadow: 0 0 10px rgba(255, 0, 60, 0.3); }
            100% { box-shadow: 0 0 20px rgba(255, 0, 60, 0.6); }
        }

        /* Responsive */
        @media (max-width: 480px) {
            form {
                padding: 20px;
                margin: 10px;
            }
            
            .alert {
                padding: 12px 15px 12px 45px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    
<form action="../Controller/usuarioControlador.php" method="POST">
    <h2>Login</h2>
    <label for="correo">Correo</label>
    <input type="email" id="correo" name="Correo" required>
    <br>
    <label for="Contrasena">Contraseña</label>
    <input type="password" id="Contrasena" name="Contrasena" required>
    <br>
    <input type="submit" value="Inicia Sesion">
    <a href="../html/registro.php">no tiene cuenta !REGISTRATE!</a>

    <br>
    <div class="messages-container">
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
    </div>
</form>

</body>
</html>