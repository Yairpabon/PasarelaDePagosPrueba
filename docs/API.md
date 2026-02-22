# 📚 API REST - Pasarela de Inscripciones

## Configuración Inicial

### 1. Variables de Entorno

Copia el archivo `.env.example` a `.env` y completa los valores:

```bash
cp .env.example .env
```

Edita `.env` con tus datos:
```
DB_HOST=localhost
DB_NAME=pasarela_eventos
DB_USER=root
DB_PASSWORD=
API_SECRET_KEY=TuClaveSecretaAqui32Caracteres
ALLOWED_ORIGINS=http://localhost:3000,http://localhost:8080
```

### 2. Base de Datos

Ejecuta el script SQL en phpMyAdmin:
```sql
DROP DATABASE IF EXISTS pasarela_eventos;
CREATE DATABASE pasarela_eventos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pasarela_eventos;
-- (ejecuta el resto del script BD.txt)
```

---

## Endpoints Disponibles

### 1️⃣ Consultar Inscripción

**URL:** `GET /backend/api/consultar.php`

**Parámetros Query:**
```
tipo_doc=CC              (obligatorio)
documento=1234567890     (obligatorio)
evento_id=1              (opcional, default=1)
```

**Ejemplo:**
```bash
curl "http://localhost/backend/api/consultar.php?tipo_doc=CC&documento=1234567890&evento_id=1"
```

**Respuesta - Encontrado:**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "¡Ya estás inscrito en este evento!",
  "data": {
    "id": 1,
    "documento": "1234567890",
    "nombres": "Juan",
    "apellidos": "Pérez",
    "estado": "pendiente",
    "modalidad": "General",
    "precio": 80000,
    "evento": "Pasarela Deportiva 2026"
  },
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

**Respuesta - No Encontrado:**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "No hay inscripción registrada",
  "data": null,
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

---

### 2️⃣ Crear Inscripción

**URL:** `POST /backend/api/inscribirse.php`

**Content-Type:** `application/json`

**Body:**
```json
{
  "nombres": "Juan",
  "apellidos": "Pérez",
  "documento": "1234567890",
  "tipo_documento_id": 1,
  "genero": "M",
  "fecha_nacimiento": "1990-01-15",
  "correo": "juan@email.com",
  "telefono": "3101234567",
  "direccion": "Calle 123 #45",
  "ciudad": "Medellín",
  "modalidad_id": 1,
  "talla_camisa_id": 3,
  "eps_id": 1,
  "grupo_sanguineo_id": 1,
  "telefono_emergencia": "3109876543",
  "alergias": "Ninguna",
  "acepta_terminos": true,
  "acepta_privacidad": true
}
```

**Ejemplo (cURL):**
```bash
curl -X POST http://localhost/backend/api/inscribirse.php \
  -H "Content-Type: application/json" \
  -d '{"nombres":"Juan", ...}'
```

**Respuesta - Exitosa (201):**
```json
{
  "success": true,
  "statusCode": 201,
  "message": "Inscripción creada exitosamente",
  "data": {
    "inscripcion_id": 5,
    "codigo_inscripcion": "PAE-20260222103000-a1b2c3",
    "pago_id": 7,
    "referencia_pago": "PAG-20260222103000-5-x9y8",
    "monto": 80000
  },
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

**Respuesta - Error de Validación (422):**
```json
{
  "success": false,
  "statusCode": 422,
  "message": "Errores de validación",
  "errors": {
    "correo": ["El correo no es válido"],
    "fecha_nacimiento": ["Debes tener al menos 8 años"]
  },
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

**Respuesta - Ya Inscrito (409):**
```json
{
  "success": false,
  "statusCode": 409,
  "message": "Este documento ya está inscrito en el evento",
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

---

### 3️⃣ Obtener Catálogos

**URL:** `GET /backend/api/catalogos.php`

**Parámetros:** Ninguno

**Ejemplo:**
```bash
curl http://localhost/backend/api/catalogos.php
```

**Respuesta:**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Catálogos obtenidos exitosamente",
  "data": {
    "tipos_documento": [
      {"id": 1, "nombre": "CC"},
      {"id": 2, "nombre": "TI"},
      {"id": 3, "nombre": "CE"},
      {"id": 4, "nombre": "Pasaporte"}
    ],
    "eps": [
      {"id": 1, "nombre": "Sura"},
      {"id": 2, "nombre": "Sanitas"},
      {"id": 3, "nombre": "Nueva EPS"}
    ],
    "grupos_sanguineos": [
      {"id": 1, "tipo": "O+"},
      {"id": 2, "tipo": "O-"},
      ...
    ],
    "tallas": [
      {"id": 1, "talla": "XS"},
      {"id": 2, "talla": "S"},
      ...
    ],
    "modalidades": [
      {
        "id": 1,
        "nombre": "VIP",
        "precio": "150000.00",
        "incluye_camisa": 1
      },
      {
        "id": 2,
        "nombre": "General",
        "precio": "80000.00",
        "incluye_camisa": 1
      }
    ]
  },
  "timestamp": "2026-02-22T10:30:00+00:00"
}
```

---

## Códigos de Error HTTP

| Código | Descripción |
|--------|-------------|
| 200 | OK - Solicitud exitosa |
| 201 | Created - Recurso creado |
| 400 | Bad Request - Datos inválidos |
| 401 | Unauthorized - No autorizado |
| 404 | Not Found - No encontrado |
| 405 | Method Not Allowed - Método no permitido |
| 409 | Conflict - Recurso duplicado |
| 422 | Unprocessable Entity - Errores de validación |
| 500 | Internal Server Error - Error del servidor |

---

## Validaciones de Campos

### Nombres y Apellidos
- Requerido
- Mínimo 3 caracteres
- Máximo 100 caracteres

### Documento
- Requerido
- Formato: 5-20 caracteres alfanuméricos
- Válido: 1234567, 1023456789
- Inválido: 123-456-789, CC-1234567

### Email
- Requerido
- Formato válido de email

### Teléfono
- Requerido
- Formato: 7-20 caracteres (números, espacios, guiones, paréntesis, +)
- Válido: 3101234567, +57 310 1234567, (310) 1234567

### Fecha de Nacimiento
- Requerido
- Formato: YYYY-MM-DD
- Edad mínima: 8 años

### Género
- Requerido
- Valores: M, F, Otro

### Checkboxes
- `acepta_terminos`: obligatorio (true)
- `acepta_privacidad`: obligatorio (true)

---

## Seguridad Implementada

✅ **Prepared Statements** - Previne SQL Injection
✅ **Validación de Datos** - Todos los campos se validan
✅ **Sanitización** - Se escapan caracteres especiales
✅ **CORS Configurado** - Solo orígenes permitidos
✅ **Headers de Seguridad** - CSP, X-Frame-Options, etc.
✅ **Logs de Auditoría** - Se registra cada acción
✅ **Manejo de Transacciones** - Inscripción + Pago atómicos

---

## Testing con Postman

### Colección JSON
Importa esta colección en Postman:

```json
{
  "info": {
    "name": "Pasarela de Inscripciones",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Consultar Inscripción",
      "request": {
        "method": "GET",
        "url": "http://localhost/backend/api/consultar.php?tipo_doc=CC&documento=1234567890"
      }
    },
    {
      "name": "Obtener Catálogos",
      "request": {
        "method": "GET",
        "url": "http://localhost/backend/api/catalogos.php"
      }
    },
    {
      "name": "Crear Inscripción",
      "request": {
        "method": "POST",
        "url": "http://localhost/backend/api/inscribirse.php",
        "header": [
          {"key": "Content-Type", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{...}"
        }
      }
    }
  ]
}
```

---

## Próximos Pasos

- [ ] Integración con Wompi (cuando esté listo)
- [ ] Sistema de emails
- [ ] Panel de administración
- [ ] Reportes y estadísticas
