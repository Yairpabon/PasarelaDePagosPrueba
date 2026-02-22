<?php
/**
 * Controlador para inscripciones
 * Maneja creación, consulta y actualización de inscripciones
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/ApiResponse.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/Logger.php';
require_once __DIR__ . '/../helpers/funciones.php';

class InscripcionController {
    private $db;
    private $conn;
    private $logger;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
        $this->logger = new Logger($this->conn);
    }

    /**
     * Consultar si una persona ya está inscrita
     */
    public function consultarPorDocumento($tipo_doc, $documento, $evento_id = 1) {
        try {
            $query = "SELECT i.id, i.documento, i.nombres, i.apellidos, i.estado,
                             m.nombre as modalidad, m.precio,
                             e.nombre as evento
                      FROM inscripciones i
                      JOIN modalidades_evento m ON i.modalidad_id = m.id
                      JOIN eventos e ON i.evento_id = e.id
                      WHERE i.documento = :documento 
                      AND i.evento_id = :evento_id 
                      AND i.tipo_documento_id = :tipo_doc_id";

            // Obtener ID del tipo de documento
            $stmtTipo = $this->conn->prepare("SELECT id FROM tipos_documento WHERE nombre = :nombre LIMIT 1");
            $stmtTipo->execute([':nombre' => $tipo_doc]);
            $tipo = $stmtTipo->fetch();

            if (!$tipo) {
                return [
                    'encontrado' => false,
                    'mensaje' => 'Tipo de documento no válido'
                ];
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':documento' => $documento,
                ':evento_id' => $evento_id,
                ':tipo_doc_id' => $tipo['id']
            ]);

            $inscripcion = $stmt->fetch();

            if ($inscripcion) {
                return [
                    'encontrado' => true,
                    'inscripcion' => $inscripcion,
                    'mensaje' => '¡Ya estás inscrito en este evento!'
                ];
            }

            return [
                'encontrado' => false,
                'mensaje' => 'No hay inscripción registrada'
            ];

        } catch(\Exception $e) {
            throw new Exception("Error en consulta: " . $e->getMessage());
        }
    }

    /**
     * Crear nueva inscripción
     */
    public function crear($data) {
        try {
            // Validar datos de entrada
            $validator = new Validator($data);
            
            // Validaciones requeridas
            $validator->required('nombres', 'El nombre es requerido');
            $validator->required('apellidos', 'El apellido es requerido');
            $validator->required('documento', 'El documento es requerido');
            $validator->required('tipo_documento_id', 'El tipo de documento es requerido');
            $validator->required('fecha_nacimiento', 'La fecha de nacimiento es requerida');
            $validator->required('correo', 'El correo es requerido');
            $validator->required('telefono', 'El teléfono es requerido');
            $validator->required('modalidad_id', 'La modalidad es requerida');
            $validator->required('genero', 'El género es requerido');
            $validator->required('telefono_emergencia', 'El teléfono de emergencia es requerido');
            $validator->required('eps_id', 'La EPS es requerida');
            $validator->required('grupo_sanguineo_id', 'El grupo sanguíneo es requerido');

            // Validaciones específicas
            $validator->email('correo', 'El correo no es válido');
            $validator->phone('telefono', 'El teléfono no es válido');
            $validator->phone('telefono_emergencia', 'El teléfono de emergencia no es válido');
            $validator->date('fecha_nacimiento', 'Y-m-d', 'Fecha de nacimiento inválida');
            $validator->minAge('fecha_nacimiento', 8, 'Debes tener al menos 8 años');
            $validator->documento('documento', 'Número de documento inválido');
            $validator->in('genero', ['M', 'F', 'Otro'], 'Género no válido');

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'statusCode' => 422,
                    'message' => 'Errores de validación',
                    'errors' => $validator->getErrors()
                ];
            }

            $dataLimpia = $validator->getData();

            // Verificar si documento ya existe
            $query = "SELECT id FROM inscripciones 
                      WHERE documento = :documento 
                      AND evento_id = :evento_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':documento' => $dataLimpia['documento'],
                ':evento_id' => $dataLimpia['evento_id'] ?? 1
            ]);

            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'statusCode' => 409,
                    'message' => 'Este documento ya está inscrito en el evento'
                ];
            }

            // Calcular edad y obtener categoría
            $edad = calcularEdad($dataLimpia['fecha_nacimiento']);
            
            $queryCategoria = "SELECT id FROM categorias 
                               WHERE edad_min <= :edad 
                               AND edad_max >= :edad
                               LIMIT 1";

            $stmtCategoria = $this->conn->prepare($queryCategoria);
            $stmtCategoria->execute([':edad' => $edad]);
            $categoria = $stmtCategoria->fetch();

            if (!$categoria) {
                return [
                    'success' => false,
                    'statusCode' => 400,
                    'message' => 'No hay categoría disponible para tu edad'
                ];
            }

            // Generar código único de inscripción
            $codigo = 'PAE-' . date('YmdHis') . '-' . substr(md5(uniqid()), 0, 6);

            // Preparar datos para insertar
            $evento_id = $dataLimpia['evento_id'] ?? 1;
            $acepta_terminos = isset($dataLimpia['acepta_terminos']) ? (bool)$dataLimpia['acepta_terminos'] : false;
            $acepta_privacidad = isset($dataLimpia['acepta_privacidad']) ? (bool)$dataLimpia['acepta_privacidad'] : false;

            if (!$acepta_terminos || !$acepta_privacidad) {
                return [
                    'success' => false,
                    'statusCode' => 400,
                    'message' => 'Debes aceptar los términos y la política de privacidad'
                ];
            }

            // Iniciar transacción
            $this->conn->beginTransaction();

            // Insertar inscripción
            $query = "INSERT INTO inscripciones (
                evento_id, modalidad_id, nombres, apellidos,
                documento, tipo_documento_id, genero, fecha_nacimiento,
                correo, telefono, direccion, ciudad,
                talla_camisa_id, categoria_id,
                telefonoemergencia, eps_id,
                grupo_sanguineo_id, alergias,
                acepta_terminos, acepta_privacidad,
                codigo_inscripcion
            ) VALUES (
                :evento_id, :modalidad_id, :nombres, :apellidos,
                :documento, :tipo_documento_id, :genero, :fecha_nacimiento,
                :correo, :telefono, :direccion, :ciudad,
                :talla_camisa_id, :categoria_id,
                :telefonoemergencia, :eps_id,
                :grupo_sanguineo_id, :alergias,
                :acepta_terminos, :acepta_privacidad,
                :codigo_inscripcion
            )";

            $stmt = $this->conn->prepare($query);
            
            $stmt->execute([
                ':evento_id' => $evento_id,
                ':modalidad_id' => $dataLimpia['modalidad_id'],
                ':nombres' => $dataLimpia['nombres'],
                ':apellidos' => $dataLimpia['apellidos'],
                ':documento' => $dataLimpia['documento'],
                ':tipo_documento_id' => $dataLimpia['tipo_documento_id'],
                ':genero' => $dataLimpia['genero'],
                ':fecha_nacimiento' => $dataLimpia['fecha_nacimiento'],
                ':correo' => $dataLimpia['correo'],
                ':telefono' => $dataLimpia['telefono'],
                ':direccion' => $dataLimpia['direccion'] ?? null,
                ':ciudad' => $dataLimpia['ciudad'] ?? null,
                ':talla_camisa_id' => $dataLimpia['talla_camisa_id'] ?? null,
                ':categoria_id' => $categoria['id'],
                ':telefonoemergencia' => $dataLimpia['telefono_emergencia'],
                ':eps_id' => $dataLimpia['eps_id'],
                ':grupo_sanguineo_id' => $dataLimpia['grupo_sanguineo_id'],
                ':alergias' => $dataLimpia['alergias'] ?? null,
                ':acepta_terminos' => $acepta_terminos ? 1 : 0,
                ':acepta_privacidad' => $acepta_privacidad ? 1 : 0,
                ':codigo_inscripcion' => $codigo
            ]);

            $inscripcion_id = $this->conn->lastInsertId();

            // Registrar en logs
            $this->logger->logInscripcion($inscripcion_id, 'CREAR', $dataLimpia);

            // Obtener detalles del pago (modalidad con precio)
            $stmtModalidad = $this->conn->prepare("SELECT precio FROM modalidades_evento WHERE id = :id");
            $stmtModalidad->execute([':id' => $dataLimpia['modalidad_id']]);
            $modalidad = $stmtModalidad->fetch();

            // Crear registro de pago pendiente
            $referencia = 'PAG-' . date('YmdHis') . '-' . $inscripcion_id;
            
            $querPago = "INSERT INTO pagos (inscripcion_id, referencia, monto, estado)
                         VALUES (:inscripcion_id, :referencia, :monto, 'pendiente')";
            
            $stmtPago = $this->conn->prepare($querPago);
            $stmtPago->execute([
                ':inscripcion_id' => $inscripcion_id,
                ':referencia' => $referencia,
                ':monto' => $modalidad['precio'] ?? 0
            ]);

            $pago_id = $this->conn->lastInsertId();

            // Confirmar transacción
            $this->conn->commit();

            return [
                'success' => true,
                'statusCode' => 201,
                'message' => 'Inscripción creada exitosamente',
                'data' => [
                    'inscripcion_id' => $inscripcion_id,
                    'codigo_inscripcion' => $codigo,
                    'pago_id' => $pago_id,
                    'referencia_pago' => $referencia,
                    'monto' => $modalidad['precio'] ?? 0
                ]
            ];

        } catch(\Exception $e) {
            if ($this->conn) {
                $this->conn->rollback();
            }
            throw $e;
        }
    }

    /**
     * Obtener catalogo de opciones (selectores)
     */
    public function obtenerCatalogos() {
        try {
            $catalogos = [];

            // Tipos documento
            $stmt = $this->conn->prepare("SELECT id, nombre FROM tipos_documento WHERE activo = 1");
            $stmt->execute();
            $catalogos['tipos_documento'] = $stmt->fetchAll();

            // EPS
            $stmt = $this->conn->prepare("SELECT id, nombre FROM eps WHERE activo = 1");
            $stmt->execute();
            $catalogos['eps'] = $stmt->fetchAll();

            // Grupos sanguíneos
            $stmt = $this->conn->prepare("SELECT id, tipo FROM grupos_sanguineos WHERE activo = 1");
            $stmt->execute();
            $catalogos['grupos_sanguineos'] = $stmt->fetchAll();

            // Tallas
            $stmt = $this->conn->prepare("SELECT id, talla FROM tallas_camisa WHERE activo = 1 ORDER BY orden");
            $stmt->execute();
            $catalogos['tallas'] = $stmt->fetchAll();

            // Modalidades
            $stmt = $this->conn->prepare("SELECT id, nombre, precio, incluye_camisa FROM modalidades_evento WHERE estado = 'activa' ORDER BY precio");
            $stmt->execute();
            $catalogos['modalidades'] = $stmt->fetchAll();

            return [
                'success' => true,
                'data' => $catalogos
            ];

        } catch(\Exception $e) {
            throw $e;
        }
    }
}