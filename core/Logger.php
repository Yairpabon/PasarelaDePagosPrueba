<?php
/**
 * Clase para logging de auditoría
 * Registra acciones en la BD para auditoría
 */

class Logger {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    /**
     * Registrar acción en auditoría
     */
    public function log($tabla, $id_registro, $accion, $datos = [], $id_usuario = null) {
        try {
            $ip_cliente = $this->getClientIP();
            $datos_json = json_encode($datos);

            $query = "INSERT INTO logs_auditoria 
                      (tabla_afectada, id_registro, accion, datos_json, ip_cliente) 
                      VALUES (:tabla, :id, :accion, :datos, :ip)";

            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':tabla' => $tabla,
                ':id' => $id_registro,
                ':accion' => $accion,
                ':datos' => $datos_json,
                ':ip' => $ip_cliente
            ]);

        } catch(\PDOException $e) {
            // No fallar la app si el log falla
            error_log("Error logging: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener IP del cliente
     */
    private function getClientIP() {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED'])) {
            return $_SERVER['HTTP_X_FORWARDED'];
        } elseif (!empty($_SERVER['HTTP_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['HTTP_FORWARDED'])) {
            return $_SERVER['HTTP_FORWARDED'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            return $_SERVER['REMOTE_ADDR'];
        }
        return 'UNKNOWN';
    }

    /**
     * Registrar inscripción
     */
    public function logInscripcion($id, $accion, $datos) {
        return $this->log('inscripciones', $id, $accion, $datos);
    }

    /**
     * Registrar pago
     */
    public function logPago($id, $accion, $datos) {
        return $this->log('pagos', $id, $accion, $datos);
    }

    /**
     * Obtener logs de auditoría
     */
    public function getLogs($tabla = null, $limite = 100, $offset = 0) {
        try {
            $query = "SELECT * FROM logs_auditoria";
            $params = [];

            if ($tabla) {
                $query .= " WHERE tabla_afectada = :tabla";
                $params[':tabla'] = $tabla;
            }

            $query .= " ORDER BY creado_en DESC LIMIT :limite OFFSET :offset";

            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

            if ($tabla) {
                $stmt->bindValue(':tabla', $tabla);
            }

            $stmt->execute();
            return $stmt->fetchAll();

        } catch(\PDOException $e) {
            error_log("Error fetching logs: " . $e->getMessage());
            return [];
        }
    }
}
?>
