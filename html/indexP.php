<?php
// SESIÓN DEBE IR AL INICIO, ANTES DE CUALQUIER OUTPUT
session_start();
$usuario = $_SESSION['usuario'] ?? null;

// Cargar modelo de platos
try {
    $ruta_modelo = __DIR__ . '/../model/platos.php';
    require_once $ruta_modelo;
    $platoModel = new Plato();
    $platos = $platoModel->obtenerTodosLosPlatos();
    
    // Filtrar solo platos disponibles
    $platosDisponibles = array_filter($platos, function($plato) {
        return $plato['disponible'] == 1;
    });
    
    // Procesar imágenes BLOB - VERSIÓN MEJORADA
    foreach ($platosDisponibles as &$plato) {
        if (!empty($plato['imagen']) && strlen($plato['imagen']) > 100) {
            // Solo procesar si la imagen tiene un tamaño razonable
            $plato['imagen_base64'] = base64_encode($plato['imagen']);
        }
    }
    unset($plato);
    
    // Tomar máximo 6 platos como destacados
    shuffle($platosDisponibles);
    $platosDestacados = array_slice($platosDisponibles, 0, 6);
    
} catch (Exception $e) {
    $platosDestacados = [];
    $error_modelo = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante don pollo</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Big+Shoulders+Inline:opsz,wght@10..72,100..900&display=swap');
        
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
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
        }
        
        .plato-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            border-color: var(--primary);
        }
        
        .plato-imagen-container {
            position: relative;
            height: 200px;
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
            height: 200px;
            background: linear-gradient(135deg, var(--light) 0%, var(--accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            color: var(--secondary);
            opacity: 0.7;
        }
        
        .plato-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .plato-info h5 {
            color: var(--dark);
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1.2em;
            line-height: 1.3;
        }
        
        .plato-descripcion {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 12px;
            line-height: 1.4;
            flex-grow: 1;
        }
        
        .plato-precio {
            color: var(--secondary);
            font-weight: 600;
            font-size: 1.3em;
            margin-bottom: 15px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-1px);
            color: white;
        }
        
        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 12px 30px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-secondary:hover {
            background: rgba(212, 165, 116, 0.1);
            color: var(--secondary);
        }
        
        .titulo-principal {
            font-family: 'Big Shoulders Inline', sans-serif;
            color: red;
            font-size: 80px;
            text-align: center;
            margin: 20px 0;
        }
        
        .slogan {
            text-align: center;
            font-size: 1.5em;
            color: var(--secondary);
            margin-bottom: 40px;
        }
        
        .seccion-titulo {
            text-align: center;
            color: var(--dark);
            margin: 40px 0 30px 0;
            font-size: 2em;
            font-weight: 300;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .platos-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .plato-imagen-container {
                height: 180px;
            }
            
            .imagen-default {
                height: 180px;
                font-size: 2.5em;
            }
            
            .titulo-principal {
                font-size: 50px;
            }
            
            .slogan {
                font-size: 1.2em;
            }
        }
    </style>
</head>
<body>

<!-- Barra de navegacion -->
<nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        
        <!-- Usuario y logout a la izquierda -->
        <?php if ($usuario): ?>
            <div class="d-flex align-items-center me-auto">
                <span class="navbar-text text-white me-3">
                    Bienvenido, <?= htmlspecialchars($usuario['Nombre']) ?>
                </span>
                <a href="../Controller/logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        <?php endif; ?>

        <!-- Marca -->
        <a class="navbar-brand ms-auto" href="#" style="font-size: 30px;">
            Pollo Eats
            <img src="../img/pixelcut-export.jpeg" alt="Logo" style="width: 40px;" class="rounded-pill">
        </a>

        <!-- Botón para móviles -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menú -->
        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./sobre nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link active" href="./indexP.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./contacto.php">Contacto</a></li>
                <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="./Reser_Dom.php">reservas/Domicilio</a></li>
                <?php if (!$usuario): ?>
                    <li class="nav-item"><a class="nav-link" href="./login.php">Inicio/Registro</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- Fin de barra -->

<!-- Contenido principal -->
<div class="container">
    
    <!-- Encabezado principal -->
    <div class="row">
        <div class="col-12">
            <h1 class="titulo-principal">POLLITO EATS</h1>
            <p class="slogan">Sabor que te abraza, momentos que te enamoran</p>
        </div>
    </div>

    <!-- Sección de Platos Destacados -->
    <h2 class="seccion-titulo">Nuestros Platos Destacados</h2>
    
    <?php if (isset($error_modelo)): ?>
        <div class="alert alert-warning text-center">
            <h4>⚠️ Error cargando platos</h4>
            <p>No se pudieron cargar los platos del menú.</p>
            <small><?php echo htmlspecialchars($error_modelo); ?></small>
            <div class="mt-3">
                <a href="menu.php" class="btn btn-primary">Ir al Menú</a>
            </div>
        </div>
    <?php elseif (empty($platosDestacados)): ?>
        <div class="alert alert-info text-center">
            <h4>😔 No hay platos disponibles</h4>
            <p>Por favor, vuelve más tarde.</p>
            <div class="mt-3">
                <a href="menu.php" class="btn btn-primary">Ver Menú Completo</a>
            </div>
        </div>
    <?php else: ?>
 <div class="platos-grid">
    <?php foreach ($platosDestacados as $plato): ?>
        <div class="plato-card">
            <!-- Imagen del plato - LEE DESDE ARCHIVOS -->
            <div class="plato-imagen-container">
                <?php 
                // Verificar si hay imagen como archivo
                $ruta_imagen = '../img/platos/' . $plato['imagen'];
                $tieneImagen = !empty($plato['imagen']) && file_exists($ruta_imagen);
                ?>
                
                <?php if ($tieneImagen): ?>
                    <img src="<?php echo $ruta_imagen; ?>" 
                         alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                         class="plato-imagen">
                <?php else: ?>
                    <div class="imagen-default">🍽️</div>
                <?php endif; ?>
            </div>
            
            <div class="plato-content">
                <div class="plato-info">
                    <h5><?php echo htmlspecialchars($plato['nombre_plato']); ?></h5>
                    <p class="plato-descripcion"><?php echo htmlspecialchars($plato['descripcion']); ?></p>
                    <p class="plato-precio">$<?php echo number_format($plato['precio'] ?? 0, 2); ?></p>
                </div>
                
                <div class="text-center mt-auto">
                    <a href="menu.php" class="btn btn-primary">
                        Ver en Menú
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
        
        <div class="text-center mt-4">
            <a href="menu.php" class="btn btn-secondary btn-lg">
                Ver Menú Completo
            </a>
        </div>
    <?php endif; ?>

    <!-- Slider -->
    <div id="demo" class="carousel slide carousel-fade mt-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../img/restauranteimg.jpg" alt="Restaurante" data-bs-interval="2000" class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="../img/restaurante3.jpg" alt="Ambiente" data-bs-interval="2000" class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="../img/restaurante2.jpg" alt="Comida" data-bs-interval="2000" class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="../img/img-20190812-185301-largejpg.jpg" alt="Experiencia" data-bs-interval="2000" class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
    <!-- Fin slider -->
</div>

<!-- Footer -->
<footer class="footer extend text-center mt-5">
    <div class="container p-4 my-4 bg-dark text-white">
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <h3>carrera 43 #542 7A</h3>
                <h3>carrera 34 #415 12</h3>
                <h3>carrera 24 #424 3b</h3>
            </div>
            <div class="col-md-6 col-lg-4" id="redes">
                <img src="../img/red1.png" alt="Facebook" height="30px" class="me-2"><h5 class="d-inline">@pollo_restaurant34</h5><br>
                <img src="../img/red2.png" alt="Instagram" height="30px" class="me-2"><h5 class="d-inline">@pollo_restaurant34</h5><br>
                <img src="../img/red3.png" alt="Twitter" height="30px" class="me-2"><h5 class="d-inline">@pollo_restaurant34</h5><br>
                <img src="../img/red4.jpg" alt="WhatsApp" height="30px" class="me-2"><h5 class="d-inline">313151517</h5>
            </div>
            <div class="col-md-6 col-lg-4">
                <h4>Teléfono</h4>
                <h3>321441515</h3>
            </div>
        </div>
    </div>
</footer>

</body>
</html>