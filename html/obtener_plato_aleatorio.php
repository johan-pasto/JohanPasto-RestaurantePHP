<?php


// Limpiar buffer para evitar errores
if (ob_get_length()) ob_clean();

// Incluir el modelo
require_once __DIR__ . '/../models/platos.php';

// Configurar headers para JSON
header('Content-Type: application/json; charset=utf-8');

try {
    // Crear instancia del modelo
    $platoModel = new Plato();
    
    // Obtener plato aleatorio de la base de datos
    $plato = $platoModel->obtenerPlatoAleatorio();
    
    if ($plato) {
        // Procesar la imagen BLOB si existe
        if (!empty($plato['imagen'])) {
            $plato['imagen_base64'] = base64_encode($plato['imagen']);
            $plato['imagen_tipo'] = 'image/jpeg'; // Ajusta según tu tipo de imagen
        }
        
        // Asegurarse de que el precio es numérico
        $plato['precio'] = floatval($plato['precio']);
        
        $response = [
            'success' => true,
            'plato' => $plato
        ];
        
    } else {
        $response = [
            'success' => false,
            'message' => 'No hay platos disponibles en este momento'
        ];
    }
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ];
}

// Enviar respuesta JSON
echo json_encode($response);
exit;
?>