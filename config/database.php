<?php
/**
 * Clase para gestionar conexión a MySQL con PDO
 * Incluye manejo seguro de conexiones y errores
 */

require_once __DIR__ . '/Config.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;
    public $conn;
    private $error;

    public function __construct() {
        $this->host = Config::get('DB_HOST', 'localhost');
        $this->db_name = Config::get('DB_NAME', 'pasarela_eventos');
        $this->username = Config::get('DB_USER', 'root');
        $this->password = Config::get('DB_PASSWORD', '');
        $this->charset = Config::get('DB_CHARSET', 'utf8mb4');
        $this->conn = null;
    }

    /**
     * Conectar a la base de datos
     */
    public function getConnection() {
        try {
            $dsn = "mysql:host=" . $this->host . 
                   ";dbname=" . $this->db_name . 
                   ";charset=" . $this->charset;

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false,
                ]
            );

            return $this->conn;

        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            
            if (Config::getBoolean('APP_DEBUG')) {
                throw new Exception("Error de conexión a BD: " . $e->getMessage());
            } else {
                throw new Exception("Error al conectar a la base de datos");
            }
        }
    }

    /**
     * Ejecutar query preparada
     */
    public function execute($query, $params = []) {
        try {
            if (!$this->conn) {
                $this->getConnection();
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt;

        } catch(PDOException $e) {
            throw new Exception("Error en consulta: " . $e->getMessage());
        }
    }

    /**
     * Obtener el último ID insertado
     */
    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }

    /**
     * Iniciar transacción
     */
    public function beginTransaction() {
        return $this->conn->beginTransaction();
    }

    /**
     * Confirmar transacción
     */
    public function commit() {
        return $this->conn->commit();
    }

    /**
     * Revertir transacción
     */
    public function rollback() {
        return $this->conn->rollback();
    }

    /**
     * Cerrar conexión
     */
    public function closeConnection() {
        $this->conn = null;
    }

    /**
     * Obtener último error
     */
    public function getError() {
        return $this->error;
    }
}