<?php
/**
 * API Endpoint: Consultar inscripción por documento
 * GET /api/consultar?tipo_doc=CC&documento=1234567890&evento_id=1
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

    // Obtener parámetros
    $tipo_doc = $_GET['tipo_doc'] ?? null;
    $documento = $_GET['documento'] ?? null;
    $evento_id = $_GET['evento_id'] ?? 1;

    // Validar parámetros
    if (!$tipo_doc || !$documento) {
        echo ApiResponse::error('Falta tipo_doc o documento', 400);
        exit;
    }

    $controller = new InscripcionController();
    $resultado = $controller->consultarPorDocumento($tipo_doc, $documento, $evento_id);

    if ($resultado['encontrado']) {
        echo ApiResponse::success(
            $resultado['inscripcion'],
            $resultado['mensaje'],
            200
        );
    } else {
        echo ApiResponse::success(
            null,
            $resultado['mensaje'],
            200
        );
    }

} catch(Exception $e) {
    registrarError('Error en consultar inscripción', ['error' => $e->getMessage()]);
    echo ApiResponse::serverError('Error al consultar inscripción');
}
?>
