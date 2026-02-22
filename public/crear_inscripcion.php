<?php
/**
 * Punto de entrada LEGACY - Ahora usa /api/
 * Este archivo está aquí solo para compatibilidad backwards
 * 
 * NUEVO: Usa los endpoints de /api/ directamente
 */

// Redirigir a documentación
header('Location: /backend/docs/api.md');
exit;

?>
<!-- 

ENDPOINTS DISPONIBLES:

1. CONSULTAR INSCRIPCIÓN
   GET /backend/api/consultar.php?tipo_doc=CC&documento=1234567890&evento_id=1
   
   Respuesta exitosa:
   {
     "success": true,
     "statusCode": 200,
     "data": {
       "id": 1,
       "documento": "1234567890",
       "nombres": "Juan",
       "apellidos": "Pérez",
       "estado": "pendiente"
     }
   }

2. CREAR INSCRIPCIÓN
   POST /backend/api/inscribirse.php
   Content-Type: application/json
   
   Body:
   {
     "nombres": "Juan",
     "apellidos": "Pérez",
     "documento": "1234567890",
     "tipo_documento_id": 1,
     "genero": "M",
     "fecha_nacimiento": "1990-01-15",
     "correo": "juan@email.com",
     "telefono": "3101234567",
     "modalidad_id": 1,
     "grupo_sanguineo_id": 1,
     "eps_id": 1,
     "telefono_emergencia": "3109876543",
     "acepta_terminos": true,
     "acepta_privacidad": true
   }

3. OBTENER CATÁLOGOS
   GET /backend/api/catalogos.php

-->
