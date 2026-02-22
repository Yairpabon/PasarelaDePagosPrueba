<?php
/**
 * Clase para respuestas API estandarizadas
 * Asegura que todas las respuestas tengan el mismo formato
 */

class ApiResponse {
    
    /**
     * Respuesta exitosa
     */
    public static function success($data = null, $message = 'Operación exitosa', $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        
        return json_encode([
            'success' => true,
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('c')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Respuesta de error
     */
    public static function error($message = 'Error en la operación', $statusCode = 400, $errors = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        
        $response = [
            'success' => false,
            'statusCode' => $statusCode,
            'message' => $message,
            'timestamp' => date('c')
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Validación fallida
     */
    public static function validationError($errors) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        
        return json_encode([
            'success' => false,
            'statusCode' => 422,
            'message' => 'Errores de validación',
            'errors' => $errors,
            'timestamp' => date('c')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * No autorizado
     */
    public static function unauthorized($message = 'No autorizado') {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        
        return json_encode([
            'success' => false,
            'statusCode' => 401,
            'message' => $message,
            'timestamp' => date('c')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Recurso no encontrado
     */
    public static function notFound($message = 'Recurso no encontrado') {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        
        return json_encode([
            'success' => false,
            'statusCode' => 404,
            'message' => $message,
            'timestamp' => date('c')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Error del servidor
     */
    public static function serverError($message = 'Error interno del servidor') {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        
        return json_encode([
            'success' => false,
            'statusCode' => 500,
            'message' => $message,
            'timestamp' => date('c')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>
