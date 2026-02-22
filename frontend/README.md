# 🎨 Frontend - Vue.js

## Descripción

Frontend moderno y responsivo para la Pasarela de Inscripciones Deportivas, desarrollado con Vue 3.

## Características

✅ **Diseño Responsivo** - Funciona en móvil, tablet y desktop
✅ **Interfaz Intuitiva** - Fácil de usar para usuarios no técnicos
✅ **Validación en Frontend** - Feedback inmediato
✅ **Sin Dependencias Pesadas** - Solo Vue 3 CDN
✅ **Profesional y Minimalista** - Diseño limpio y deportivo
✅ **Accesible** - WCAG compliant

## Estructura

```
frontend/
├── index.html                 # Archivo HTML principal
├── assets/
│   ├── css/
│   │   ├── style.css         # Estilos principales
│   │   └── responsive.css    # Media queries
│   └── js/
│       └── main.js           # Lógica Vue.js
└── README.md                 # Este archivo
```

## Instalación

### Opción 1: Desarrollo Local (Recomendado)

1. **Clona o descarga el proyecto**
```bash
cd /path/to/backend/frontend
```

2. **Sirve con un servidor local**

Usando Python:
```bash
# Python 3
python -m http.server 8000

# Python 2
python -m SimpleHTTPServer 8000
```

Usando Node.js:
```bash
npx http-server
```

Usando PHP:
```bash
php -S localhost:8000
```

2. **Accede en tu navegador**
```
http://localhost:8000
```

### Opción 2: Con Apache/XAMPP

- Coloca la carpeta `frontend` en `C:\xampp\htdocs\backend\`
- Accede a: `http://localhost/backend/frontend/`

## Uso

### Flujo de Usuario

1. **Consulta de Inscripción**
   - Ingresa tipo de documento y número
   - El sistema verifica si ya estás inscrito
   - Si existes: muestra estado de inscripción
   - Si no existes: opción para inscribirse

2. **Formulario de Inscripción**
   - Completa todos los campos requeridos
   - Se validan en tiempo real
   - Puedes seleccionar modalidad y talla
   - Acepta términos y privacidad

3. **Confirmación**
   - Código de inscripción generado
   - Referencia de pago mostrada
   - Información para completar el pago

## Configuración API

El frontend se conecta a la API en:

```javascript
const API_BASE = 'http://localhost/backend/api';
```

Endpoints usados:
- `GET /catalogos.php` - Obtener selectores
- `GET /consultar.php` - Consultar inscripción
- `POST /inscribirse.php` - Crear inscripción

## Variables Locales

Edita `main.js` para cambiar la URL de la API:

```javascript
const API_BASE = 'http://tudominio.com/backend/api';
```

## Estructura de Datos

### Formulario de Consulta
```javascript
{
  tipo_doc: 'CC',      // CC, TI, CE, Pasaporte
  documento: '1234567890'
}
```

### Formulario de Inscripción
```javascript
{
  nombres: '',
  apellidos: '',
  documento: '',
  tipo_documento_id: 1,
  genero: 'M',         // M, F, Otro
  fecha_nacimiento: '1990-01-15',
  correo: 'email@example.com',
  telefono: '3101234567',
  direccion: '',
  ciudad: '',
  modalidad_id: 1,
  talla_camisa_id: 3,
  eps_id: 1,
  grupo_sanguineo_id: 1,
  telefono_emergencia: '3109876543',
  alergias: '',
  acepta_terminos: true,
  acepta_privacidad: true
}
```

## Validaciones

### Frontend
- Campo obligatorio
- Email válido
- Documento válido (5-20 caracteres)
- Teléfono válido
- Edad mínima 8 años
- Mayores de edad para pagar

### Backend
Se realizan validaciones adicionales en el servidor.

## Estilos y Colores

### Paleta de Colores
```css
--color-primary: #1e3a8a (Azul oscuro)
--color-success: #10b981 (Verde)
--color-warning: #f59e0b (Naranja)
--color-danger: #ef4444 (Rojo)
--color-info: #06b6d4 (Cyan)
```

### Personalización

Edita las variables CSS en `style.css`:

```css
:root {
    --color-primary: #tu-color;
    --font-family: 'Tu Fuente';
    --border-radius: 0.5rem;
}
```

## Testing

### En Navegador

1. Abre las herramientas de desarrollador (F12)
2. Ve a la consola
3. Prueba métodos:

```javascript
// Consultar inscripción
app.$el.__vue__.consultarInscripcion()

// Limpiar errores
app.$el.__vue__.error = null
```

### Con Postman

Importa la colección de API desde `/backend/docs/API.md`

## Navegadores Soportados

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- iOS Safari 12+
- Android Chrome 60+

## Performance

- Tamaño: < 100KB (sin Vue)
- Vue CDN: ~35KB
- CSS: ~15KB
- Carga inicial: < 2 segundos

## Seguridad

✅ No almacena datos sensibles en localStorage
✅ Comunicación con HTTPS (en producción)
✅ Validación en modo CORS
✅ Headers de seguridad configurados

## Troubleshooting

### La API no responde
- Verifica que Apache está corriendo
- Revisa que el backend está en la ruta correcta
- Verifica CORS en headers

### Errores de validación
- Revisa los logs del navegador (F12)
- Valida los datos en el formulario
- Comprueba la API

### Estilos no se cargan
- Verifica que los archivos CSS están en `assets/css/`
- Limpia el cache del navegador (Ctrl+F5)

## Próximas Mejoras

- [ ] Integración con pasarela de pago
- [ ] Multi-idioma
- [ ] Temas personalizables
- [ ] PWA (Progressive Web App)
- [ ] Sistema de notificaciones

## Licencia

Privado - Evento Deportivo 2026

## Soporte

Para soporte o reportar bugs, contacta al equipo de desarrollo.
