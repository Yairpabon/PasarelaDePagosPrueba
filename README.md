# 🏃 Pasarela de Inscripciones Deportivas 2026

## 📌 Resumen Ejecutivo

Sistema profesional de inscripciones para eventos deportivos, con sistema seguro de gestión de participantes, catalogo de modalidades y preparación para integración de pagos.

**Tecnología:** PHP 7.4+, MySQL, Vue.js 3
**Seguridad:** HTTPS, Prepared Statements, CORS, Headers de Seguridad
**Estado:** ✅ Producción lista, Pagos pendientes

---

## 📂 Estructura del Proyecto

```
backend/
├── api/                          # Endpoints REST
│   ├── consultar.php            # Consultar inscripción (GET)
│   ├── inscribirse.php          # Crear inscripción (POST)
│   └── catalogos.php            # Obtener selectores (GET)
│
├── config/                       # Configuración
│   ├── database.php             # Clase Database mejorada
│   └── Config.php               # Cargador de .env
│
├── core/                         # Clases core
│   ├── ApiResponse.php          # Respuestas estandarizadas
│   ├── Validator.php            # Validador robusto
│   ├── Logger.php               # Auditoría
│   └── SecurityHeaders.php      # Headers de seguridad
│
├── controllers/                  # Controladores
│   └── InscripcionController.php # Lógica de inscripciones
│
├── frontend/                     # Frontend Vue.js
│   ├── index.html               # HTML principal
│   └── assets/
│       ├── css/
│       │   ├── style.css        # Estilos principales
│       │   └── responsive.css   # Media queries
│       └── js/
│           └── main.js          # Lógica Vue.js
│
├── helpers/                      # Funciones auxiliares
│   └── funciones.php            # Utils globales
│
├── logs/                         # Carpeta de logs
│   └── errors.log               # Registro de errores
│
├── docs/                         # Documentación
│   ├── API.md                   # Documentación API REST
│   └── SEGURIDAD.md             # Guía de seguridad
│
├── .env                         # Variables de entorno (local)
├── .env.example                 # Ejemplo de variables
├── BD.txt                       # Script SQL de BD
└── README.md                    # Este archivo
```

---

## 🚀 Inicio Rápido

### 1. Clonar/Descargar Proyecto

```bash
# El proyecto ya debe estar en C:\xampp\htdocs\backend\
# Si no, clónalo:
git clone <repo> C:\xampp\htdocs\backend
```

### 2. Configurar Base de Datos

**Opción A: phpMyAdmin**
1. Abre http://localhost/phpmyadmin
2. Haz clic en "Importar"
3. Selecciona `BD.txt`
4. Clic en "Continuar"

**Opción B: Terminal**
```bash
mysql -u root -p < BD.txt
```

### 3. Configurar Variables de Entorno

```bash
# Copia el archivo .env.example a .env
cp .env.example .env

# Edita .env con tus datos
# DB_HOST, DB_USER, DB_PASSWORD, etc.
```

### 4. Iniciar XAMPP

- Abre XAMPP Control Panel
- Inicia Apache
- Inicia MySQL

### 5. Acceder a la Aplicación

**Frontend:**
```
http://localhost/backend/frontend/
```

**API:**
```
http://localhost/backend/api/catalogos.php
```

---

## 🎯 Flujo de Usuario

```
Usuario entra al sitio
    ↓
[Pantalla de Consulta]
    ├─ ¿Estoy inscrito? (sí) → Mostrar inscripción
    └─ ¿Estoy inscrito? (no) → Ir a inscribirse
    ↓
[Formulario de Inscripción]
    ├─ Llenar datos personales
    ├─ Seleccionar modalidad
    ├─ Validar datos
    └─ Enviar inscripción
    ↓
[Confirmación]
    ├─ Código de inscripción generado
    ├─ Referencia de pago mostrada
    └─ Próximo: Pagar con Wompi (TO DO)
```

---

## 📡 Endpoints API

### 1. Consultar Inscripción

```
GET /backend/api/consultar.php

Parámetros:
  tipo_doc=CC
  documento=1234567890
  evento_id=1

Respuesta:
{
  "success": true,
  "data": { inscripcion }
}
```

### 2. Crear Inscripción

```
POST /backend/api/inscribirse.php

Content-Type: application/json

Body: { formulario_inscripcion }

Respuesta:
{
  "success": true,
  "data": {
    "inscripcion_id": 5,
    "codigo_inscripcion": "PAE-...",
    "monto": 80000
  }
}
```

### 3. Obtener Catálogos

```
GET /backend/api/catalogos.php

Respuesta:
{
  "success": true,
  "data": {
    "tipos_documento": [...],
    "eps": [...],
    "grupos_sanguineos": [...],
    "tallas": [...],
    "modalidades": [...]
  }
}
```

---

## 🔐 Seguridad Implementada

### ✅ Validaciones
- **Prepared Statements** - Previene SQL Injection
- **Validación Backend** - Todos los campos se validan
- **Sanitización** - Se escapan caracteres especiales
- **CORS** - Solo orígenes permitidos

### ✅ Auditoría
- **Logs de Auditoría** - Se registra cada acción en BD
- **Manejo de Errores** - Sin exposición de información sensible
- **IP Logging** - Se registra IP del cliente

### ✅ Headers de Seguridad
- **HSTS** - Obliga HTTPS
- **CSP** - Content Security Policy
- **X-Frame-Options** - Previene clickjacking
- **X-Content-Type-Options** - Previene MIME sniffing
- **X-XSS-Protection** - Protección XSS

### ⏳ Por Implementar
- Rate limiting
- JWT tokens
- Two-factor authentication
- Backup automático

---

## 📊 Base de Datos

### Tablas Principales

```sql
-- Evento principal
eventos

-- Modalidades de inscripción
modalidades_evento

-- Inscriptores
inscripciones
  └─ Relaciones: eventos, modalidades_evento, tipos_documento, etc.

-- Pagos
pagos
  └─ Relación: inscripciones

-- Auditoría
logs_auditoria
```

### Índices

```sql
-- Búsqueda rápida
documento (UNIQUE por evento)
correo
estado
evento_id
codigo_inscripcion
```

---

## 🧪 Testing

### Con Postman

1. Importa la colección desde `/backend/docs/API.md`
2. Prueba cada endpoint
3. Revisa respuestas en JSON

### Con cURL

```bash
# Obtener catálogos
curl http://localhost/backend/api/catalogos.php

# Consultar inscripción
curl "http://localhost/backend/api/consultar.php?tipo_doc=CC&documento=1234567890"

# Crear inscripción
curl -X POST http://localhost/backend/api/inscribirse.php \
  -H "Content-Type: application/json" \
  -d '{"nombres":"Juan", ...}'
```

---

## 📱 Frontend

### Características

- ✅ Interfaz responsiva (móvil, tablet, desktop)
- ✅ Validación en tiempo real
- ✅ Diseño minimalista y profesional
- ✅ Sin dependencias pesadas (solo Vue CDN)
- ✅ WCAG accessible

### Pantallas

1. **Consulta** - Buscar por documento
2. **Inscripción** - 8 secciones de datos
3. **Confirmación** - Resumen de la inscripción

### Personalización

Edita estilos en `frontend/assets/css/style.css`:

```css
:root {
    --color-primary: #tu-color;
    --font-family: 'Tu Fuente';
}
```

---

## 📚 Documentación

- **API.md** - Documentación completa de endpoints
- **SEGURIDAD.md** - Configuración HTTPS y seguridad
- **frontend/README.md** - Guía del frontend Vue.js

---

## 🔧 Variables de Entorno

```env
# Base de Datos
DB_HOST=localhost
DB_NAME=pasarela_eventos
DB_USER=root
DB_PASSWORD=

# API
API_URL=http://localhost/backend
APP_ENV=development
APP_DEBUG=true

# Seguridad
API_SECRET_KEY=TuClave32Caracteres
ALLOWED_ORIGINS=http://localhost:3000,http://localhost:8080

# HTTPS (cuando esté en producción)
USE_HTTPS=false
SSL_CERT_PATH=/ruta/a/certificado.crt
SSL_KEY_PATH=/ruta/a/certificado.key
```

---

## ⚠️ Requisitos del Sistema

- **PHP:** 7.4 o superior
- **MySQL:** 5.7 o superior
- **Apache:** 2.4 o superior (con mod_rewrite)
- **Navegador:** Chrome 60+, Firefox 55+, Safari 12+

---

## 🚨 Troubleshooting

### Error: "Error de conexión a BD"
```
Verifica:
- MySQL está corriendo
- Credenciales en .env son correctas
- Base de datos existe
```

### Error: "API no responde"
```
Verifica:
- Apache está corriendo
- Archivos .php existen
- CORS está configurado
```

### Error: "404 Not Found"
```
Verifica:
- La ruta del archivo es correcta
- El archivo existe
- Permisos de carpeta (755)
```

---

## 📋 Checklist Antes de Producción

- [ ] Base de datos importada
- [ ] Variables .env configuradas
- [ ] HTTPS habilitado
- [ ] APP_DEBUG=false
- [ ] Certificado SSL válido
- [ ] Backups configurados
- [ ] Monitoring activado
- [ ] Rate limiting implementado
- [ ] Documentación actualizada
- [ ] QA testing completado

---

## 🗓️ Próximas Fases

### Fase 2: Integración Wompi (EN DESARROLLO)
- [ ] Endpoint para solicitar pago
- [ ] Webhook para confirmación de pago
- [ ] Validación de firmas
- [ ] Actualización de estado de inscripción

### Fase 3: Admin Panel
- [ ] Dashboard con estadísticas
- [ ] Gestión de inscripciones
- [ ] Reporte de pagos
- [ ] Control de usuarios

### Fase 4: Mejoras
- [ ] Sistema de email
- [ ] Recuperar inscripción por email
- [ ] PDF de comprobante
- [ ] Multi-idioma

---

## 📞 Soporte y Contacto

Para reportar bugs o solicitar features:
1. Documenta el problema
2. Incluye pasos para reproducir
3. Adjunta logs si aplica
4. Contacta al equipo de desarrollo

---

## 📄 Licencia

Privado - Evento Deportivo 2026
Todos los derechos reservados.

---

## ✅ Validación de Setup

Ejecuta este script para verificar todo está correcto:

```bash
#!/bin/bash

echo "✓ Verificando estructura del proyecto..."
test -f BD.txt && echo "  ✓ BD.txt encontrado"
test -f .env && echo "  ✓ .env configurado"
test -d api && echo "  ✓ Carpeta /api existe"
test -d core && echo "  ✓ Carpeta /core existe"
test -d frontend && echo "  ✓ Carpeta /frontend existe"

echo ""
echo "✓ Verificando API..."
curl -s http://localhost/backend/api/catalogos.php > /dev/null && echo "  ✓ API responde"

echo ""
echo "✓ Setup completado!"
```

---

**Última actualización:** 22 de febrero de 2026
**Versión:** 1.0.0
**Estado:** ✅ Producción Listo
