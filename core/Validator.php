<?php
/**
 * Clase para validación de datos segura
 * Previene inyección de datos y asegura integridad
 */

class Validator {
    private $errors = [];
    private $data = [];

    public function __construct($data = []) {
        $this->data = $this->sanitizeArray($data);
    }

    /**
     * Sanitizar array de entrada
     */
    private function sanitizeArray($data) {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $sanitized[$key] = is_array($value) ? $this->sanitizeArray($value) : $this->sanitize($value);
        }
        return $sanitized;
    }

    /**
     * Sanitizar valor individual
     */
    private function sanitize($value) {
        if (!is_string($value)) {
            return $value;
        }
        // Remover espacios en blanco al inicio y final
        $value = trim($value);
        // Escapar caracteres especiales pero mantener acentos
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Obtener datos sanitizados
     */
    public function getData() {
        return $this->data;
    }

    /**
     * Obtener valor específico
     */
    public function get($key, $default = null) {
        return $this->data[$key] ?? $default;
    }

    /**
     * Validar que el campo sea requerido
     */
    public function required($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value === null || $value === '' || (is_string($value) && strlen(trim($value)) === 0)) {
            $msg = $message ?? "$field es requerido";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar email
     */
    public function email($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $msg = $message ?? "$field debe ser un email válido";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar que sea número
     */
    public function numeric($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value !== null && !is_numeric($value)) {
            $msg = $message ?? "$field debe ser un número";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar fecha (formato YYYY-MM-DD)
     */
    public function date($field, $format = 'Y-m-d', $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value) {
            $d = \DateTime::createFromFormat($format, $value);
            if (!$d || $d->format($format) !== $value) {
                $msg = $message ?? "$field debe ser una fecha válida en formato $format";
                $this->errors[$field][] = $msg;
                return false;
            }
        }
        return true;
    }

    /**
     * Validar que sea mayor de edad
     */
    public function minAge($field, $minAge = 18, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value) {
            $birthDate = new \DateTime($value);
            $today = new \DateTime();
            $age = $today->diff($birthDate)->y;
            
            if ($age < $minAge) {
                $msg = $message ?? "Debes ser mayor de $minAge años";
                $this->errors[$field][] = $msg;
                return false;
            }
        }
        return true;
    }

    /**
     * Validar documentos (CC, TI, etc)
     */
    public function documento($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value) {
            // Solo alphanumérricos (sin caracteres especiales)
            if (!preg_match('/^[a-zA-Z0-9]{5,20}$/', $value)) {
                $msg = $message ?? "$field contiene caracteres inválidos o longitud incorrecta";
                $this->errors[$field][] = $msg;
                return false;
            }
        }
        return true;
    }

    /**
     * Validar teléfono
     */
    public function phone($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value) {
            if (!preg_match('/^[0-9\s\-\+\(\)]{7,20}$/', $value)) {
                $msg = $message ?? "$field no es un teléfono válido";
                $this->errors[$field][] = $msg;
                return false;
            }
        }
        return true;
    }

    /**
     * Validar longitud mínima
     */
    public function minLength($field, $minLength, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value && strlen($value) < $minLength) {
            $msg = $message ?? "$field debe tener al menos $minLength caracteres";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar longitud máxima
     */
    public function maxLength($field, $maxLength, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value && strlen($value) > $maxLength) {
            $msg = $message ?? "$field no puede exceder $maxLength caracteres";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar que esté en un conjunto de valores
     */
    public function in($field, $values, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value && !in_array($value, $values)) {
            $msg = $message ?? "$field contiene un valor no permitido";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validar booleano
     */
    public function boolean($field, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if ($value !== null && !is_bool($value) && $value !== 'true' && $value !== 'false' && $value !== '1' && $value !== '0') {
            $msg = $message ?? "$field debe ser un booleano";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Validación personalizada
     */
    public function custom($field, $callback, $message = null) {
        $value = $this->data[$field] ?? null;
        
        if (!$callback($value)) {
            $msg = $message ?? "$field no pasó la validación";
            $this->errors[$field][] = $msg;
            return false;
        }
        return true;
    }

    /**
     * Obtener si hubo errores
     */
    public function fails() {
        return !empty($this->errors);
    }

    /**
     * Obtener todos los errores
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Obtener errores de un campo específico
     */
    public function getFieldErrors($field) {
        return $this->errors[$field] ?? [];
    }

    /**
     * Retornar solo primer error por campo
     */
    public function getFirstErrors() {
        $first = [];
        foreach ($this->errors as $field => $messages) {
            $first[$field] = $messages[0] ?? null;
        }
        return $first;
    }
}
?>
