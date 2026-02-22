<?php
/**
 * Funciones auxiliares del sistema
 */

/**
 * Calcular edad a partir de fecha de nacimiento
 */
function calcularEdad($fecha_nacimiento) {
    $fecha = new DateTime($fecha_nacimiento);
    $hoy = new DateTime();
    $edad = $hoy->diff($fecha);
    return $edad->y;
}

/**
 * Generar JWT token (básico, para producción usar librería)
 */
function generarToken($data, $secret = null) {
    if (!$secret) {
        $secret = Config::get('API_SECRET_KEY', 'secret123');
    }

    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payload = json_encode($data);

    $headerEncoded = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
    $payloadEncoded = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

    $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
    $signatureEncoded = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

    return "$headerEncoded.$payloadEncoded.$signatureEncoded";
}

/**
 * Validar JWT token
 */
function validarToken($token, $secret = null) {
    if (!$secret) {
        $secret = Config::get('API_SECRET_KEY', 'secret123');
    }

    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return false;
    }

    list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

    $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
    $signatureEncoded2 = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

    return $signatureEncoded === $signatureEncoded2;
}

/**
 * Obtener payload del token
 */
function getTokenPayload($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }

    list($headerEncoded, $payloadEncoded) = $parts;
    $payloadDecoded = base64_decode(strtr($payloadEncoded, '-_', '+/'));
    return json_decode($payloadDecoded, true);
}

/**
 * Enviar email (estructura básica)
 */
function enviarEmail($para, $asunto, $mensaje, $headers = []) {
    $default_headers = "MIME-Version: 1.0" . "\r\n";
    $default_headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $default_headers .= "From: " . Config::get('MAIL_FROM', 'noreply@pasarela.com') . "\r\n";

    $all_headers = array_merge($default_headers, $headers);

    return mail($para, $asunto, $mensaje, implode("\r\n", $all_headers));
}

/**
 * Formatear respuesta de error
 */
function formatoError($mensaje, $campo = null) {
    if ($campo) {
        return ['campo' => $campo, 'mensaje' => $mensaje];
    }
    return ['mensaje' => $mensaje];
}

/**
 * Limpiar datos de entrada (ya lo hace Validator, pero aquí hay una versión simple)
 */
function limpiarDatos($data) {
    if (is_array($data)) {
        return array_map('limpiarDatos', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Obtener esquema HTTP o HTTPS
 */
function getScheme() {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
}

/**
 * Obtener URL base de la API
 */
function getApiBaseUrl() {
    $scheme = getScheme();
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = '/backend/api';
    return "$scheme://$host$basePath";
}

/**
 * Registrar error en archivo log
 */
function registrarError($mensaje, $contexto = []) {
    $logFile = __DIR__ . '/../logs/errors.log';
    
    // Crear carpeta si no existe
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }

    $fecha = date('Y-m-d H:i:s');
    $contextoStr = !empty($contexto) ? ' - ' . json_encode($contexto) : '';
    $linea = "[$fecha] $mensaje$contextoStr\n";

    file_put_contents($logFile, $linea, FILE_APPEND);
}

/**
 * Validar IP en lista de permitidas (para webhooks)
 */
function validarIPWebhook($ip, $ips_permitidas) {
    return in_array($ip, $ips_permitidas);
}

/**
 * Generar referencia de pago única
 */
function generarReferenciaPago($inscripcion_id) {
    return 'PAG-' . date('YmdHis') . '-' . $inscripcion_id . '-' . substr(md5(uniqid()), 0, 4);
}

/**
 * Generar código de inscripción
 */
function generarCodigoInscripcion() {
    return 'INS-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
}
?>
