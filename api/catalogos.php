<?php
/**
 * API Endpoint: Obtener catálogos (selectores)
 * GET /api/catalogos
 */

require_once __DIR__ . '/../core/SecurityHeaders.php';
require_once __DIR__ . '/../core/ApiResponse.php';
require_once __DIR__ . '/../controllers/InscripcionController.php';

try {
    // Validar método
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        echo ApiResponse::error('Solo se permite GET', 405);
        exit;
    }

    $controller = new InscripcionController();
    $resultado = $controller->obtenerCatalogos();

    if ($resultado['success']) {
        echo ApiResponse::success(
            $resultado['data'],
            'Catálogos obtenidos exitosamente',
            200
        );
    } else {
        echo ApiResponse::error('Error al obtener catálogos', 500);
    }

} catch(Exception $e) {
    registrarError('Error al obtener catálogos', ['error' => $e->getMessage()]);
    echo ApiResponse::serverError('Error al obtener catálogos');
}
?>
