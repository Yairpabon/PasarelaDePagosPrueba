<?php
/**
 * API Endpoint: Crear nueva inscripción
 * POST /api/inscribirse
 * 
 * Body (JSON):
 * {
 *   "nombres": "Juan",
 *   "apellidos": "Pérez",
 *   "documento": "1234567890",
 *   "tipo_documento_id": 1,
 *   "genero": "M",
 *   "fecha_nacimiento": "1990-01-15",
 *   "correo": "juan@email.com",
 *   "telefono": "3101234567",
 *   "direccion": "Calle 123",
 *   "ciudad": "Medellín",
 *   "modalidad_id": 1,
 *   "talla_camisa_id": 3,
 *   "eps_id": 1,
 *   "grupo_sanguineo_id": 1,
 *   "telefono_emergencia": "3109876543",
 *   "alergias": "Ninguna",
 *   "acepta_terminos": true,
 *   "acepta_privacidad": true
 * }
 */

require_once __DIR__ . '/../core/SecurityHeaders.php';
require_once __DIR__ . '/../core/ApiResponse.php';
require_once __DIR__ . '/../controllers/InscripcionController.php';

try {
    // Validar método
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo ApiResponse::error('Solo se permite POST', 405);
        exit;
    }

    // Obtener datos JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data) {
        echo ApiResponse::error('JSON inválido', 400);
        exit;
    }

    // Crear inscripción
    $controller = new InscripcionController();
    $resultado = $controller->crear($data);

    if ($resultado['success']) {
        echo ApiResponse::success(
            $resultado['data'],
            $resultado['message'],
            $resultado['statusCode']
        );
    } else {
        if (isset($resultado['errors'])) {
            echo ApiResponse::validationError($resultado['errors']);
        } else {
            echo ApiResponse::error(
                $resultado['message'],
                $resultado['statusCode']
            );
        }
    }

} catch(Exception $e) {
    registrarError('Error al crear inscripción', ['error' => $e->getMessage()]);
    echo ApiResponse::serverError('Error al crear inscripción: ' . $e->getMessage());
}
?>
