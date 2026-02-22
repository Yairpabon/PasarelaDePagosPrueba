// ============================================================================
// CONFIGURACIÓN
// ============================================================================
const API_BASE_URL = 'http://localhost/backend/api';
const app = {
    catalogs: {},
    inscripcionActual: null,
    precioActual: 0
};

// ============================================================================
// INICIALIZACIÓN
// ============================================================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Aplicación iniciada');
    cargarCatalogos();
    configurarEventos();
});

// ============================================================================
// CONFIGURAR EVENTOS
// ============================================================================
function configurarEventos() {
    // Formulario de Consulta
    const formConsulta = document.getElementById('form-consulta');
    if (formConsulta) {
        formConsulta.addEventListener('submit', function(e) {
            e.preventDefault();
            consultarInscripcion();
        });
    }

    // Formulario de Inscripción
    const formInscripcion = document.getElementById('form-inscripcion');
    if (formInscripcion) {
        formInscripcion.addEventListener('submit', function(e) {
            e.preventDefault();
            crearInscripcion();
        });
    }

    // Calcular edad cuando cambia la fecha
    const fechaInput = document.getElementById('fecha_nacimiento');
    if (fechaInput) {
        fechaInput.addEventListener('change', function() {
            calcularEdad();
        });
    }
}

// ============================================================================
// CARGAR CATÁLOGOS
// ============================================================================
async function cargarCatalogos() {
    try {
        console.log('📡 Cargando catálogos...');
        const response = await fetch(`${API_BASE_URL}/catalogos.php`);
        
        if (!response.ok) {
            throw new Error('Error al cargar catálogos: ' + response.status);
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'Error desconocido al cargar catálogos');
        }

        app.catalogs = data.data;
        console.log('✅ Catálogos cargados:', app.catalogs);

        // Llenar selects
        llenarSelects();

    } catch (error) {
        console.error('❌ Error cargando catálogos:', error);
        mostrarError('error-consulta', 'No se pudieron cargar los catálogos. Recarga la página.');
    }
}

// ============================================================================
// LLENAR SELECTS CON CATÁLOGOS
// ============================================================================
function llenarSelects() {
    // Tipos de documento en inscripción
    const tipoDocSelect = document.getElementById('tipo_documento_id');
    if (tipoDocSelect && app.catalogs.tipos_documento) {
        app.catalogs.tipos_documento.forEach(td => {
            const option = document.createElement('option');
            option.value = td.id;
            option.textContent = td.nombre;
            tipoDocSelect.appendChild(option);
        });
    }

    // EPS
    const epsSelect = document.getElementById('eps_id');
    if (epsSelect && app.catalogs.eps) {
        app.catalogs.eps.forEach(eps => {
            const option = document.createElement('option');
            option.value = eps.id;
            option.textContent = eps.nombre;
            epsSelect.appendChild(option);
        });
    }

    // Grupos Sanguíneos
    const grupoSelect = document.getElementById('grupo_sanguineo_id');
    if (grupoSelect && app.catalogs.grupos_sanguineos) {
        app.catalogs.grupos_sanguineos.forEach(grupo => {
            const option = document.createElement('option');
            option.value = grupo.id;
            option.textContent = grupo.tipo;
            grupoSelect.appendChild(option);
        });
    }

    // Tallas
    const tallaSelect = document.getElementById('talla_camisa_id');
    if (tallaSelect && app.catalogs.tallas) {
        app.catalogs.tallas.forEach(talla => {
            const option = document.createElement('option');
            option.value = talla.id;
            option.textContent = talla.talla;
            tallaSelect.appendChild(option);
        });
    }

    // Modalidades
    const modalidadSelect = document.getElementById('modalidad_id');
    if (modalidadSelect && app.catalogs.modalidades) {
        app.catalogs.modalidades.forEach(mod => {
            const option = document.createElement('option');
            option.value = mod.id;
            option.textContent = mod.nombre + ' - ' + formatearPrecio(mod.precio);
            option.dataset.precio = mod.precio;
            modalidadSelect.appendChild(option);
        });
    }
}

// ============================================================================
// CONSULTAR INSCRIPCIÓN
// ============================================================================
async function consultarInscripcion() {
    const tipoDoc = document.getElementById('tipo_doc_consulta').value;
    const documento = document.getElementById('doc_consulta').value;

    if (!tipoDoc || !documento) {
        mostrarError('error-consulta', 'Por favor completa todos los campos');
        return;
    }

    try {
        console.log('🔍 Consultando inscripción...');
        const url = `${API_BASE_URL}/consultar.php?tipo_doc=${tipoDoc}&documento=${documento}`;
        const response = await fetch(url);
        const data = await response.json();

        console.log('Respuesta de consulta:', data);

        // Limpiar mensaje de error
        document.getElementById('error-consulta').style.display = 'none';

        if (data.success && data.data && data.data.encontrado) {
            // Mostrar resultado encontrado
            mostrarResultadoConsulta(data.data);
        } else {
            // No encontrado - mostrar opción de inscribirse
            document.getElementById('resultado-consulta').style.display = 'none';
            document.getElementById('link-inscribirse').style.display = 'block';
        }

    } catch (error) {
        console.error('❌ Error en consulta:', error);
        mostrarError('error-consulta', 'Error al consultar. Intenta de nuevo.');
    }
}

// ============================================================================
// MOSTRAR RESULTADO DE CONSULTA
// ============================================================================
function mostrarResultadoConsulta(inscripcion) {
    const resultado = document.getElementById('resultado-consulta');
    
    const html = `<div class="card card-info mt-4">
        <div class="card-header">
            <h3>✅ Inscripción Encontrada</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="label">Nombres:</span>
                    <span class="value">${inscripcion.nombres || 'N/A'}</span>
                </div>
                <div class="info-item">
                    <span class="label">Apellidos:</span>
                    <span class="value">${inscripcion.apellidos || 'N/A'}</span>
                </div>
                <div class="info-item">
                    <span class="label">Documento:</span>
                    <span class="value">${inscripcion.documento}</span>
                </div>
                <div class="info-item">
                    <span class="label">Código:</span>
                    <span class="value codigo">${inscripcion.codigo_inscripcion}</span>
                </div>
                <div class="info-item">
                    <span class="label">Estado:</span>
                    <span class="badge badge-${inscripcion.estado === 'activa' ? 'success' : 'warning'}">${inscripcion.estado}</span>
                </div>
                <div class="info-item">
                    <span class="label">Modalidad:</span>
                    <span class="value">${inscripcion.modalidad || 'N/A'}</span>
                </div>
            </div>
        </div>
    </div>`;
    
    resultado.innerHTML = html;
    resultado.style.display = 'block';
    document.getElementById('link-inscribirse').style.display = 'none';
}

// ============================================================================
// CREAR INSCRIPCIÓN
// ============================================================================
async function crearInscripcion() {
    // Limpiar errores previos
    limpiarErrores();

    // Validar campos requeridos
    if (!validarFormulario()) {
        return;
    }

    // Preparar datos
    const datos = {
        nombres: document.getElementById('nombres').value,
        apellidos: document.getElementById('apellidos').value,
        documento: document.getElementById('documento').value,
        tipo_documento_id: parseInt(document.getElementById('tipo_documento_id').value),
        genero: document.getElementById('genero').value,
        fecha_nacimiento: document.getElementById('fecha_nacimiento').value,
        correo: document.getElementById('correo').value,
        telefono: document.getElementById('telefono').value,
        ciudad: document.getElementById('ciudad').value,
        modalidad_id: parseInt(document.getElementById('modalidad_id').value),
        talla_camisa_id: parseInt(document.getElementById('talla_camisa_id').value) || null,
        eps_id: parseInt(document.getElementById('eps_id').value),
        grupo_sanguineo_id: parseInt(document.getElementById('grupo_sanguineo_id').value),
        telefono_emergencia: document.getElementById('telefono_emergencia').value,
        alergias: document.getElementById('alergias').value || '',
        acepta_terminos: document.getElementById('acepta_terminos').checked,
        acepta_privacidad: document.getElementById('acepta_privacidad').checked
    };

    console.log('📤 Enviando inscripción:', datos);

    try {
        const response = await fetch(`${API_BASE_URL}/inscribirse.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datos)
        });

        const data = await response.json();
        console.log('Respuesta del servidor:', data);

        if (data.success) {
            // Guardar datos para confirmación
            app.inscripcionActual = data.data;
            mostrarConfirmacion(data.data);
        } else {
            // Mostrar errores del servidor
            if (data.errors && typeof data.errors === 'object') {
                Object.keys(data.errors).forEach(campo => {
                    mostrarErrorCampo(campo, data.errors[campo][0]);
                });
            } else {
                mostrarError('error-inscripcion', data.message || 'Error al procesar inscripción');
            }
        }

    } catch (error) {
        console.error('❌ Error enviando inscripción:', error);
        mostrarError('error-inscripcion', 'Error de conexión. Por favor intenta de nuevo.');
    }
}

// ============================================================================
// VALIDAR FORMULARIO
// ============================================================================
function validarFormulario() {
    let valido = true;

    // Campos requeridos
    const campos = [
        { id: 'nombres', mensaje: 'Campo requerido' },
        { id: 'apellidos', mensaje: 'Campo requerido' },
        { id: 'documento', mensaje: 'Campo requerido' },
        { id: 'tipo_documento_id', mensaje: 'Selecciona un tipo' },
        { id: 'genero', mensaje: 'Selecciona un género' },
        { id: 'fecha_nacimiento', mensaje: 'Selecciona una fecha' },
        { id: 'correo', mensaje: 'Campo requerido' },
        { id: 'telefono', mensaje: 'Campo requerido' },
        { id: 'modalidad_id', mensaje: 'Selecciona una modalidad' },
        { id: 'eps_id', mensaje: 'Selecciona una EPS' },
        { id: 'grupo_sanguineo_id', mensaje: 'Selecciona grupo sanguíneo' },
        { id: 'telefono_emergencia', mensaje: 'Campo requerido' }
    ];

    campos.forEach(campo => {
        const input = document.getElementById(campo.id);
        if (!input || !input.value) {
            const errId = `err-${campo.id.replace(/_/g, '-')}`;
            const errElement = document.getElementById(errId);
            if (errElement) {
                errElement.textContent = campo.mensaje;
                errElement.style.display = 'block';
            }
            valido = false;
        }
    });

    // Validar checkboxes
    if (!document.getElementById('acepta_terminos').checked) {
        document.getElementById('err-terminos').textContent = 'Debes aceptar los términos';
        document.getElementById('err-terminos').style.display = 'block';
        valido = false;
    }

    if (!document.getElementById('acepta_privacidad').checked) {
        document.getElementById('err-privacidad').textContent = 'Debes aceptar la privacidad';
        document.getElementById('err-privacidad').style.display = 'block';
        valido = false;
    }

    // Validar email
    const correo = document.getElementById('correo').value;
    if (correo && !validarEmail(correo)) {
        mostrarErrorCampo('correo', 'Email inválido');
        valido = false;
    }

    return valido;
}

// ============================================================================
// VALIDAR EMAIL
// ============================================================================
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// ============================================================================
// MOSTRAR ERROR DE CAMPO
// ============================================================================
function mostrarErrorCampo(campo, mensaje) {
    let id = `err-${campo.replace(/_/g, '-')}`;
    const elemento = document.getElementById(id);
    if (elemento) {
        elemento.textContent = mensaje;
        elemento.style.display = 'block';
    }
}

// ============================================================================
// LIMPIAR ERRORES
// ============================================================================
function limpiarErrores() {
    const errores = document.querySelectorAll('.text-error');
    errores.forEach(err => {
        err.style.display = 'none';
        err.textContent = '';
    });
}

// ============================================================================
// MOSTRAR ERROR GENERAL
// ============================================================================
function mostrarError(elementId, mensaje) {
    const elemento = document.getElementById(elementId);
    const textoElement = document.getElementById(elementId + '-text');
    
    if (elemento && textoElement) {
        textoElement.textContent = mensaje;
        elemento.style.display = 'block';
        // Scroll al error
        elemento.scrollIntoView({ behavior: 'smooth' });
    }
}

// ============================================================================
// CERRAR ERROR
// ============================================================================
function cerrarError(elementId) {
    const elemento = document.getElementById(elementId);
    if (elemento) {
        elemento.style.display = 'none';
    }
}

// ============================================================================
// ACTUALIZAR PRECIO
// ============================================================================
function actualizarPrecio() {
    const modalidadSelect = document.getElementById('modalidad_id');
    const option = modalidadSelect.options[modalidadSelect.selectedIndex];
    
    if (option && option.dataset.precio) {
        app.precioActual = parseFloat(option.dataset.precio);
        const resumen = document.getElementById('resumen-pago');
        if (resumen) {
            resumen.style.display = 'block';
            document.getElementById('precio-modal').textContent = formatearPrecio(app.precioActual);
        }
    }
}

// ============================================================================
// CALCULAR EDAD
// ============================================================================
function calcularEdad() {
    const fecha = document.getElementById('fecha_nacimiento').value;
    if (!fecha) return;

    const nacimiento = new Date(fecha);
    const hoy = new Date();
    let edad = hoy.getFullYear() - nacimiento.getFullYear();
    const mes = hoy.getMonth() - nacimiento.getMonth();

    if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
        edad--;
    }

    document.getElementById('edad').value = edad + ' años';
}

// ============================================================================
// FORMATEAR PRECIO
// ============================================================================
function formatearPrecio(precio) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0
    }).format(precio);
}

// ============================================================================
// MOSTRAR CONFIRMACIÓN
// ============================================================================
function mostrarConfirmacion(datos) {
    document.getElementById('screen-consulta').style.display = 'none';
    document.getElementById('screen-inscripcion').style.display = 'none';
    document.getElementById('screen-confirmacion').style.display = 'block';

    document.getElementById('conf-codigo').textContent = datos.codigo_inscripcion;
    document.getElementById('conf-monto').textContent = formatearPrecio(datos.monto);
    document.getElementById('conf-referencia').textContent = datos.referencia_pago;

    // Scroll al inicio
    window.scrollTo(0, 0);
}

// ============================================================================
// NAVEGACIÓN ENTRE PANTALLAS
// ============================================================================
function irAConsulta() {
    document.getElementById('screen-consulta').style.display = 'block';
    document.getElementById('screen-inscripcion').style.display = 'none';
    document.getElementById('screen-confirmacion').style.display = 'none';
    limpiarErrores();
    window.scrollTo(0, 0);
}

function irAInscripcion() {
    document.getElementById('screen-consulta').style.display = 'none';
    document.getElementById('screen-inscripcion').style.display = 'block';
    document.getElementById('screen-confirmacion').style.display = 'none';
    limpiarErrores();
    window.scrollTo(0, 0);
}

function nuevaInscripcion() {
    // Limpiar formulario
    document.getElementById('form-inscripcion').reset();
    document.getElementById('form-consulta').reset();
    limpiarErrores();
    irAConsulta();
}

// ============================================================================
// UTILIDADES
// ============================================================================
console.log('✅ Scripts cargados correctamente - Sistema listo para usar');
