<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../model/platos.php';

class PlatoControlador{
private $modelplato;

public function __construct(){
    $this->modelplato = new Plato();
}
public function registrarPlato(){
 
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $nombre_plato = $_POST['nombre_plato'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        
        

        

        $imagen=($_FILES['imagen']['name']);     
        $ruta = __DIR__ ."/../img/platos/". basename($imagen);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
        $disponible = isset($_POST['disponible']) ? 1 : 0;


        
        $plato = $this ->modelplato->RegistroPlato($nombre_plato, $descripcion, $precio, $imagen, $disponible);
        header("Location: ../html/formularioMenu.php");
    }
    }
}

require_once __DIR__ . '/../model/platos.php';

header('Content-Type: application/json');

try {
    $platoModel = new Plato();
    $plato = $platoModel->obtenerPlatoAleatorio();
    
    if ($plato) {
        // Convertir el BLOB de imagen a base64 si existe
        if ($plato['imagen']) {
            $plato['imagen_base64'] = base64_encode($plato['imagen']);
            $plato['imagen_tipo'] = 'image/jpeg'; // Ajusta según el tipo de imagen
        }
        
        echo json_encode([
            'success' => true,
            'plato' => $plato
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No se encontraron platos disponibles'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$objeto = new PlatoControlador();
$objeto->registrarPlato();
?>