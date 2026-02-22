<?php
/**
 * Clase para configurar headers de seguridad
 * CORS, CSP, HTTPS, etc.
 */

require_once __DIR__ . '/../config/Config.php';

class SecurityHeaders {
    
    /**
     * Configurar headers de seguridad
     */
    public static function setHeaders() {
        // CORS - Permitir solo orígenes específicos
        $allowedOrigins = explode(',', Config::get('ALLOWED_ORIGINS', 'localhost'));
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, $allowedOrigins)) {
            header('Access-Control-Allow-Origin: ' . $origin);
        }

        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Max-Age: 3600');

        // Prevenir HTTP
        if (Config::getBoolean('USE_HTTPS')) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }

        // Content Security Policy
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self'; connect-src 'self'");

        // Prevenir clickjacking
        header('X-Frame-Options: DENY');

        // Prevenir MIME type sniffing
        header('X-Content-Type-Options: nosniff');

        // Prevenir XSS
        header('X-XSS-Protection: 1; mode=block');

        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // JSON por defecto
        header('Content-Type: application/json; charset=utf-8');
    }

    /**
     * Manejar CORS preflight request
     */
    public static function handlePreflight() {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            self::setHeaders();
            http_response_code(200);
            exit();
        }
    }

    /**
     * Validar HTTPS en producción
     */
    public static function validateHTTPS() {
        if (Config::getBoolean('USE_HTTPS') && empty($_SERVER['HTTPS'])) {
            header('HTTP/1.1 403 Forbidden');
            http_response_code(403);
            echo json_encode(['error' => 'HTTPS requerido']);
            exit();
        }
    }

    /**
     * Validar token CSRF (si se usa)
     */
    public static function validateCSRFToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $validToken = $_SESSION['csrf_token'] ?? null;
        return hash_equals($validToken ?? '', $token ?? '');
    }

    /**
     * Generar token CSRF
     */
    public static function generateCSRFToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

// Ejecutar automáticamente cuando se incluya
SecurityHeaders::setHeaders();
SecurityHeaders::handlePreflight();
?>
