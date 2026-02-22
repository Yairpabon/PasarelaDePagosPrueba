<?php
/**
 * Cargador de variables de entorno (.env)
 * Lee el archivo .env y lo carga en $_ENV y como constantes
 */

class Config {
    private static $instance = null;
    private static $variables = [];

    private function __construct() {
        $this->loadEnv();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadEnv() {
        $envFile = dirname(__FILE__) . '/../.env';
        
        if (!file_exists($envFile)) {
            throw new Exception(".env file not found at $envFile");
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Ignorar comentarios
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parsear KEY=VALUE
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);

                // Remover comillas si las hay
                if (preg_match('/^["\'](.*)["\']/s', $value, $matches)) {
                    $value = $matches[1];
                }

                self::$variables[$key] = $value;
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }

    /**
     * Obtener variable de entorno
     */
    public static function get($key, $default = null) {
        return self::$variables[$key] ?? $default;
    }

    /**
     * Verificar si existe una variable
     */
    public static function has($key) {
        return isset(self::$variables[$key]);
    }

    /**
     * Obtener variable de entorno booleana
     */
    public static function getBoolean($key, $default = false) {
        $value = self::get($key, $default);
        if (is_bool($value)) {
            return $value;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}

// Cargar configuración al incluir este archivo
Config::getInstance();
?>
