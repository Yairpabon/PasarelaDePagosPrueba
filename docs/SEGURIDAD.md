# 🔐 Configuración HTTPS y Seguridad

## Descripción General

Esta guía proporciona instrucciones para configurar HTTPS en el servidor Apache con XAMPP y aplicar las mejores prácticas de seguridad.

---

## 📋 Checklist de Seguridad

- [x] Prepared Statements (SQL Injection)
- [x] Validación de entrada
- [x] Sanitización de datos
- [x] CORS configurado
- [x] Headers de seguridad
- [x] Logs de auditoría
- [x] Manejo de excepciones
- [ ] HTTPS (próximos pasos)
- [ ] Rate limiting (próximos pasos)
- [ ] JWT tokens (próximos pasos)

---

## 🔒 HTTPS en XAMPP

### PASO 1: Generar Certificado SSL Autofirmado

En Windows, abre PowerShell como administrador:

```powershell
# Navega a la carpeta de Apache
cd C:\xampp\apache\conf\ssl

# Generar certificado válido por 365 días
openssl req -x509 -nodes -days 365 -newkey rsa:2048 `
  -keyout server.key -out server.crt `
  -subj "/C=CO/ST=Antioquia/L=Medellin/O=Evento/CN=localhost"
```

**En Mac/Linux:**
```bash
cd /Applications/XAMPP/etc/ssl
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout server.key -out server.crt \
  -subj "/C=CO/ST=Antioquia/L=Medellin/O=Evento/CN=localhost"
```

### PASO 2: Configurar Apache

Edita `C:\xampp\apache\conf\extra\httpd-ssl.conf`:

```apache
<VirtualHost _default_:443>
    DocumentRoot "C:/xampp/htdocs"
    ServerName localhost:443
    
    # Certificados SSL
    SSLEngine on
    SSLCertificateFile "C:/xampp/apache/conf/ssl/server.crt"
    SSLCertificateKeyFile "C:/xampp/apache/conf/ssl/server.key"
    
    # Configuración de seguridad SSL
    SSLProtocol TLSv1.2 TLSv1.3
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLHonorCipherOrder on
    
    # Headers de seguridad
    Header set Strict-Transport-Security "max-age=31536000; includeSubDomains" env=HTTPS
    Header set X-Content-Type-Options nosniff
    Header set X-Frame-Options DENY
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    
    <Directory "C:/xampp/htdocs">
        Require all granted
    </Directory>
</VirtualHost>
```

### PASO 3: Habilitar Módulos SSL

Edita `C:\xampp\apache\conf\httpd.conf`:

Descomenta estas líneas:
```apache
LoadModule ssl_module modules/mod_ssl.so
LoadModule socache_shmcb_module modules/mod_socache_shmcb.so
Include conf/extra/httpd-ssl.conf
```

### PASO 4: Redirigir HTTP a HTTPS

Agrega en `C:\xampp\apache\conf\httpd.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs"
    ServerName localhost
    
    # Redirigir HTTP a HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

### PASO 5: Reiniciar Apache

```bash
# En XAMPP Control Panel
# Stop Apache → Start Apache

# O desde línea de comandos
# En Windows
net stop Apache2.4
net start Apache2.4

# En Mac/Linux
sudo /Applications/XAMPP/xamppfiles/bin/apachectl restart
```

### PASO 6: Probar HTTPS

```bash
# Accede a
https://localhost/backend/frontend/

# Aceptar certificado auto-firmado (navegador mostrará advertencia)
```

---

## 🛡️ Headers de Seguridad (Ya Implementados)

El archivo `core/SecurityHeaders.php` configura automáticamente:

### 1. HSTS (HTTP Strict Transport Security)
```php
Strict-Transport-Security: max-age=31536000; includeSubDomains
```
Obliga HTTPS por 1 año.

### 2. CORS (Cross-Origin Resource Sharing)
```php
Access-Control-Allow-Origin: [orígenes permitidos]
Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type, Authorization
```

### 3. Content Security Policy (CSP)
```php
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'
```

### 4. X-Frame-Options
```php
X-Frame-Options: DENY
```
Previene el clickjacking.

### 5. X-Content-Type-Options
```php
X-Content-Type-Options: nosniff
```
Previene MIME type sniffing.

### 6. X-XSS-Protection
```php
X-XSS-Protection: 1; mode=block
```
Protección contra XSS.

---

## 🔑 Variables de Entorno Sensibles

El archivo `.env` contiene:
- Credenciales de BD
- Claves API
- Configuración HTTPS

**NUNCA commits el .env a git:**

```bash
# En .gitignore
.env
.env.local
.env.*.local
```

---

## 🚨 Prevención de Ataques

### SQL Injection
✅ **Ya implementado con Prepared Statements**

```php
$stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
```

### XSS (Cross-Site Scripting)
✅ **Ya implementado con sanitización**

```php
$datos = htmlspecialchars($entrada, ENT_QUOTES, 'UTF-8');
```

### CSRF (Cross-Site Request Forgery)
✅ **Disponible en SecurityHeaders.php**

```php
SecurityHeaders::generateCSRFToken();
SecurityHeaders::validateCSRFToken($token);
```

### Brute Force
⏳ **Próxima implementación recomendada**

```php
// Limitar intentos de login
// Bloquear IP después de N intentos
// Usar rate limiting
```

---

## 📊 Monitoreo de Seguridad

### Logs de Auditoría

Se guardan en `logs_auditoria`:

```sql
SELECT * FROM logs_auditoria 
WHERE accion = 'CREAR' 
ORDER BY creado_en DESC
LIMIT 100;
```

### Errores

Se guardan en `logs/errors.log`:

```bash
tail -f /path/to/backend/logs/errors.log
```

### Configuración de Logging

En `helpers/funciones.php`:

```php
registrarError('Mensaje de error', ['contexto' => 'info']);
```

---

## 🔐 Hasheo de Contraseñas (Cuando se implemente)

Usa bcrypt:

```php
// Crear hash
$hash = password_hash($contraseña, PASSWORD_BCRYPT);

// Verificar
if (password_verify($contraseña, $hash)) {
    // Contraseña correcta
}
```

---

## 📱 Seguridad en Producción

### Checklist Pre-Producción

- [ ] Cambiar contraseñas de BD
- [ ] Usar certificado SSL válido
- [ ] Configurar APP_ENV=production
- [ ] Desactivar APP_DEBUG
- [ ] Implementar rate limiting
- [ ] Configurar WAF (Web Application Firewall)
- [ ] Backups automáticos
- [ ] Monitoreo 24/7
- [ ] Actualizar todas las dependencias

### Ejemplo .env Producción

```env
DB_HOST=servidor-bd.ejemplo.com
DB_NAME=pasarela_eventos
DB_USER=usuario_seguro
DB_PASSWORD=contraseña_fuerte_32_caracteres
API_ENV=production
APP_DEBUG=false
USE_HTTPS=true
API_SECRET_KEY=TuClaveSegura32CaracteresMinimo!
ALLOWED_ORIGINS=https://ejemplo.com,https://www.ejemplo.com
```

---

## 🧪 Testing de Seguridad

### Con cURL

```bash
# Probar HTTPS
curl -I https://localhost/backend/api/catalogos.php

# Probar headers de seguridad
curl -I https://localhost/backend/api/catalogos.php | grep -i "security\|strict\|frame"

# Probar CORS
curl -H "Origin: http://localhost:3000" \
     -I https://localhost/backend/api/catalogos.php
```

### Online

- **SSL Labs**: https://www.ssllabs.com/
- **Security Headers**: https://securityheaders.com/
- **OWASP ZAP**: Herramienta de scanning de seguridad

---

## 📚 Recursos

- **OWASP Top 10**: https://owasp.org/Top10/
- **PHP Security**: https://www.php.net/manual/security.php
- **Let's Encrypt**: https://letsencrypt.org/ (certificados gratis)
- **Documentación SSL**: https://httpd.apache.org/docs/current/ssl/

---

## ❓ FAQ

### P: ¿Cómo cambio el certificado SSL?
R: Reemplaza los archivos `server.crt` y `server.key` y reinicia Apache.

### P: ¿Puedo usar HTTP en desarrollo?
R: Sí, pero cambia `USE_HTTPS=false` en `.env`.

### P: ¿Cómo obtengo un certificado real?
R: Usa Let's Encrypt (gratuito) o compra en una CA commercial.

### P: ¿Qué debo hacer con los logs?
R: Monitorear regularmente, especialmente acciones de auditoría y errores.

---

## 📞 Soporte

Para dudas sobre seguridad, consulta la documentación OWASP o el equipo de desarrollo.
