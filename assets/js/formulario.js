/**
 * assets/js/formulario.js
 * Lógica del formulario: AJAX, cascadas, campos condicionales, validación y envío.
 */

/* ════════════════════════════════════
   UTILIDADES GENERALES
════════════════════════════════════ */
function mostrarToast(tipo, mensaje) {
    const icono = tipo === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    const html  = `
      <div class="toast-msg ${tipo}">
        <i class="fa-solid ${icono}"></i>
        <div class="toast-body">${mensaje}</div>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
      </div>`;
    const cont = document.getElementById('toast-container');
    cont.insertAdjacentHTML('beforeend', html);
    const ultimo = cont.lastElementChild;
    setTimeout(() => ultimo && ultimo.remove(), 6000);
}

function mostrarSpinner(show) {
    document.getElementById('spinner-overlay').classList.toggle('active', show);
}

function irATab(id) {
    const tab = document.querySelector(`[data-bs-target="${id}"]`);
    if (tab) bootstrap.Tab.getOrCreateInstance(tab).show();
}

/**
 * Valida que la fecha esté en formato DD/MM/YYYY
 * @param {string} fecha - Fecha a validar
 * @returns {boolean}
 */
function validarFormatoFecha(fecha) {
    if (!fecha) return true; // Campo opcional
    const regex = /^\d{2}\/\d{2}\/\d{4}$/;
    if (!regex.test(fecha)) return false;
    
    const [dia, mes, anio] = fecha.split('/').map(Number);
    
    // Validar rango de mes
    if (mes < 1 || mes > 12) return false;
    
    // Validar rango de día según el mes
    const diasPorMes = [31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    if (dia < 1 || dia > diasPorMes[mes - 1]) return false;
    
    // Validar año (entre 1900 y 2099)
    if (anio < 1900 || anio > 2099) return false;
    
    return true;
}

/* ════════════════════════════════════
   CARGA INICIAL: Departamentos,
   Profesiones, Actividades
════════════════════════════════════ */
async function cargarSelect(url, selectId, codKey, labelKey, placeholder = 'Seleccione...') {
    const sel = document.getElementById(selectId);
    if (!sel) return;
    sel.innerHTML = `<option value="">Cargando...</option>`;
    try {
        const res  = await fetch(url);
        const data = await res.json();
        if (data.error) throw new Error(data.error);
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        data.forEach(row => {
            const opt = document.createElement('option');
            opt.value       = row[codKey];
            opt.textContent = row[labelKey];
            sel.appendChild(opt);
        });
    } catch (e) {
        sel.innerHTML = `<option value="">Error al cargar</option>`;
        console.error(selectId, e);
    }
}

function cargarDepartamentos(selectId) {
    cargarSelect('ajax/departamentos.php', selectId, 'CodDepto', 'gral_nombre_departamento', '-- Departamento --');
}

async function cargarMunicipios(coddpto, selectMunicipioId) {
    const sel = document.getElementById(selectMunicipioId);
    if (!sel) return;
    if (!coddpto) { sel.innerHTML = '<option value="">-- Seleccione depto. primero --</option>'; return; }
    sel.innerHTML = '<option value="">Cargando municipios...</option>';
    try {
        const res  = await fetch(`ajax/municipios.php?coddpto=${encodeURIComponent(coddpto)}`);
        const data = await res.json();
        sel.innerHTML = '<option value="">-- Municipio --</option>';
        data.forEach(row => {
            const opt = document.createElement('option');
            // Usa el alias 'codigo' / 'nombre' definido en municipios.php
            opt.value       = row['codigo'] ?? row['gral_codigo_municipio'];
            opt.textContent = row['nombre'] ?? row['NomDistrito'];
            sel.appendChild(opt);
        });
    } catch (e) {
        sel.innerHTML = '<option value="">Error al cargar</option>';
    }
}

/* ════════════════════════════════════
   BÚSQUEDA DE DUI
════════════════════════════════════ */
async function buscarDUI() {
    const dui  = document.getElementById('dui').value.trim();
    const alrt = document.getElementById('dui-resultado');

    alrt.style.display = 'none';
    alrt.className     = 'alert';

    if (!dui) { mostrarToast('error', 'Ingrese el DUI antes de buscar.'); return; }

    const btn = document.getElementById('btn-buscar-dui');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>Buscando...';

    try {
        const fd = new FormData();
        fd.append('dui', dui);
        const res  = await fetch('ajax/buscar_dui.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.error) throw new Error(data.error);

        if (data.encontrado) {
            alrt.className   = 'alert alert-success alert-sm';
            alrt.innerHTML   = `<i class="fa-solid fa-circle-check me-1"></i><strong>Solicitud encontrada:</strong> ${data.sol_numero_sig}`;
            document.getElementById('sol_numero_sig').value = data.sol_numero_sig;
        } else {
            alrt.className   = 'alert alert-warning alert-sm';
            alrt.innerHTML   = `<i class="fa-solid fa-circle-info me-1"></i>${data.mensaje}`;
            document.getElementById('sol_numero_sig').value = '';
        }
        alrt.style.display = 'block';
    } catch (e) {
        mostrarToast('error', 'Error al consultar DUI: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-magnifying-glass me-1"></i>Buscar';
    }
}

/* ════════════════════════════════════
   CAMPOS CONDICIONALES
════════════════════════════════════ */
function toggleConyuge(val) {
    const sec = document.getElementById('seccion-conyuge');
    const req = sec.querySelectorAll('[data-req-casado]');
    const mostrar = [2, 3].includes(+val); // +val fuerza a número
    
    sec.style.display = mostrar ? '' : 'none';
    req.forEach(el => el.required = mostrar);
}

function toggleEmpleado(val) {
    const secSi = document.getElementById('seccion-empleado-si');
    const secNo = document.getElementById('seccion-empleado-no');
    const mostrarSi = (val === '1');
    const mostrarNo = (val === '0');

    secSi.style.display = mostrarSi ? '' : 'none';
    secNo.style.display = mostrarNo ? '' : 'none';

    if (mostrarNo) cargarDepartamentos('depto_negocio');

    // Restaurar/ajustar required y disabled según el estado original de cada campo
    [secSi, secNo].forEach(sec => {
        if (!sec) return;
        const visible = sec.style.display !== 'none';
        sec.querySelectorAll('input, select, textarea').forEach(el => {
            // conservar el valor original de "required" almacenado en data-orig-required
            const orig = el.dataset.origRequired === '1';
            el.required = visible ? orig : false;
            el.disabled = !visible;
            if (!visible) el.classList.remove('is-invalid');
        });
    });
}

function toggleOtroIngreso(val) {
    const sec = document.getElementById('seccion-otro-ingreso');
    const fuente = document.getElementById('fuente_ingreso');
    const mostrar = (val == 1);

    sec.style.display = mostrar ? '' : 'none';
    if (fuente) fuente.required = mostrar;

    sec.querySelectorAll('input, select, textarea').forEach(el => {
        el.disabled = !mostrar;
        if (!mostrar) el.classList.remove('is-invalid');
    });
}

function toggleCargoPub(val) {
    const sec = document.getElementById('seccion-cargo-pub');
    sec.style.display = (val == 1) ? '' : 'none';
}

function toggleFamiliarCargo(val) {
    const sec = document.getElementById('seccion-familiar-cargo');
    sec.style.display = (val == 1) ? '' : 'none';
}

/* ════════════════════════════════════
   VALIDACIÓN CLIENTE POR TAB
════════════════════════════════════ */
/* function validarTab(tabId) {
    const pane = document.querySelector(tabId);
    if (!pane) return true;
    let ok = true;
    pane.querySelectorAll('[required]:not([style*="display: none"]),[required]:not([hidden])').forEach(el => {
        // Saltar campos en contenedores ocultos
        if (el.closest('[style*="display: none"]')) return;
        if (!el.value.trim()) {
            el.classList.add('is-invalid');
            ok = false;
        } else {
            el.classList.remove('is-invalid');
        }
    });
    return ok;
} */

    function validarTab(tabId) {
    const pane = document.querySelector(tabId);
    if (!pane) return true;

    let ok = true;

    pane.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type === 'hidden' || el.disabled) return;
        if (el.closest('[style*="display: none"]')) return;

        const needsValidation = el.required || el.type === 'email' || el.pattern;
        if (!needsValidation) return;

        // Validación especial para fecha_vencimiento
        if (el.id === 'fecha_vencimiento') {
            if (el.value && !validarFormatoFecha(el.value)) {
                el.classList.add('is-invalid');
                ok = false;
                return;
            } else {
                el.classList.remove('is-invalid');
            }
        }

        if (!el.checkValidity()) {
            el.classList.add('is-invalid');
            ok = false;
        } else {
            el.classList.remove('is-invalid');
        }
    });

    return ok;
}


/* ════════════════════════════════════
   ENVÍO DEL FORMULARIO
════════════════════════════════════ */
async function enviarFormulario() {
    // Deshabilitar campos de la sección oculta para que FormData no los envíe
    const secSi = document.getElementById('seccion-empleado-si');
    const secNo = document.getElementById('seccion-empleado-no');
    if (secSi.style.display === 'none') {
        secSi.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
    }
    if (secNo.style.display === 'none') {
        secNo.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
    }

    // Validar los 3 tabs antes de enviar
    const tabs = ['#tab-personal', '#tab-laboral', '#tab-referencias'];
    let primerError = null;

    for (const tid of tabs) {
        if (!validarTab(tid)) {
            primerError = primerError || tid;
        }
    }

    if (primerError) {
        irATab(primerError);
        mostrarToast('error', 'Complete los campos obligatorios antes de guardar.');
        return;
    }

    mostrarSpinner(true);
    try {
        const fd  = new FormData(document.getElementById('formulario-principal'));
        // Asegurar que la fecha está presente exactamente como en el input
        const fv = document.getElementById('fecha_vencimiento')?.value.trim();
        if (fv !== undefined) fd.set('fecha_vencimiento', fv);
        const res = await fetch('ajax/guardar.php', { method: 'POST', body: fd });
        const data= await res.json();

        if (data.ok) {
            // Redirigir a página de agradecimiento pasando el nombre del solicitante
            const nombre = document.getElementById('nombre')?.value.trim() || '';
            window.location.href = 'gracias.php?nombre=' + encodeURIComponent(nombre);
        } else {
            let msg = data.mensaje || 'Error desconocido.';
            if (data.errores && data.errores.length) {
                msg += '<ul class="mb-0 mt-1">' + data.errores.map(e => `<li>${e}</li>`).join('') + '</ul>';
            }
            mostrarToast('error', msg);
        }
    } catch (e) {
        mostrarToast('error', 'Error de conexión: ' + e.message);
    } finally {
        // Re-habilitar todos los campos por si el usuario corrige y reenvía
        document.querySelectorAll('#seccion-empleado-si *, #seccion-empleado-no *')
            .forEach(el => el.disabled = false);
        mostrarSpinner(false);
    }
}

/* ════════════════════════════════════
   INICIALIZACIÓN
════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {

    /* ── Departamentos residencia y trabajo ── */
    cargarDepartamentos('depto_residencia');
    cargarDepartamentos('depto_trabajo');
    cargarDepartamentos('depto_negocio');

    // Guardar información original de "required" para campos condicionales
    document.querySelectorAll('#seccion-empleado-si input, #seccion-empleado-si select, #seccion-empleado-si textarea, #seccion-empleado-no input, #seccion-empleado-no select, #seccion-empleado-no textarea')
        .forEach(el => el.dataset.origRequired = el.required ? '1' : '0');

    /* ── Cascada municipios residencia ── */
    document.getElementById('depto_residencia').addEventListener('change', function () {
        cargarMunicipios(this.value, 'coddistrito');
    });

    /* ── Cascada municipios trabajo ── */
    document.getElementById('depto_trabajo').addEventListener('change', function () {
        cargarMunicipios(this.value, 'coddistrito2');
    });

    /* ── Cascada municipios negocio propio ── */
    document.getElementById('depto_negocio').addEventListener('change', function () {
        cargarMunicipios(this.value, 'coddistrito_neg');
    });

    /* ── Profesiones ── */
    cargarSelect('ajax/profesiones.php', 'ocupacion', 'gral_codigo_profesion', 'gral_descripcion_profesion', '-- Seleccione ocupación --');

    /* ── Actividades económicas ── */
    cargarSelect('ajax/actividades.php', 'act_economica', 'gral_codigo_actividad', 'gral_descripcion_actividad', '-- Seleccione actividad --');

    /* ── Botón buscar DUI ── */
    /*document.getElementById('btn-buscar-dui').addEventListener('click', buscarDUI);*/

    /* ── Buscar DUI al salir del campo ── */
    document.getElementById('dui').addEventListener('blur', () => {
        const dui = document.getElementById('dui').value.trim();
        if (dui) buscarDUI();
    });

    /* ── Estado familiar → cónyuge ── */
    document.getElementById('estado_familiar').addEventListener('change', function () {
        toggleConyuge(this.value);
    });

    /* ── Empleado → secciones ── */
    document.querySelectorAll('[name="empleado"]').forEach(el => {
        el.addEventListener('change', function () { toggleEmpleado(this.value); });
    });

    /* ── Otro ingreso ── */
    document.querySelectorAll('[name="otro_ingreso"]').forEach(el => {
        el.addEventListener('change', function () { toggleOtroIngreso(this.value); });
    });

    // Asegurar estado inicial de la sección de otros ingresos
    const otroIngresoSeleccionado = document.querySelector('[name="otro_ingreso"]:checked');
    if (otroIngresoSeleccionado) {
        toggleOtroIngreso(otroIngresoSeleccionado.value);
    }

    // Asegurar estado inicial de la sección empleado/no empleado
    const empleadoSeleccionado = document.querySelector('[name="empleado"]:checked');
    if (empleadoSeleccionado) {
        toggleEmpleado(empleadoSeleccionado.value);
    }

    /* ── Cargo público ── */
    document.querySelectorAll('[name="cargo_publico"]').forEach(el => {
        el.addEventListener('change', function () { toggleCargoPub(this.value); });
    });

    /* ── Familiar en cargo público ── */
    document.querySelectorAll('[name="familar_en_cargopublico"]').forEach(el => {
        el.addEventListener('change', function () { toggleFamiliarCargo(this.value); });
    });

    /* ── Botones navegación entre tabs ── */
    document.getElementById('btn-siguiente-1').addEventListener('click', () => {
        if (validarTab('#tab-personal')) irATab('#tab-laboral');
        else mostrarToast('error', 'Complete los datos personales requeridos.');
    });
    document.getElementById('btn-siguiente-2').addEventListener('click', () => {
        if (validarTab('#tab-laboral')) irATab('#tab-referencias');
        else mostrarToast('error', 'Complete la información laboral/económica requerida.');
    });
    document.getElementById('btn-anterior-2').addEventListener('click', () => irATab('#tab-personal'));
    document.getElementById('btn-anterior-3').addEventListener('click', () => irATab('#tab-laboral'));

    /* ── Botón enviar ── */
    document.getElementById('btn-enviar').addEventListener('click', enviarFormulario);

    /* ── Limpiar validación al escribir ── */
    document.querySelectorAll('.form-control, .form-select').forEach(el => {
        el.addEventListener('input', function () { this.classList.remove('is-invalid'); });
    });

    /* ── Validación en tiempo real para fecha_vencimiento ── */
    const inputFecha = document.getElementById('fecha_vencimiento');
    if (inputFecha) {
        if (window.flatpickr) {
            flatpickr(inputFecha, {
                dateFormat: 'd/m/Y',
                locale: 'es',
                allowInput: true,
                onChange: () => inputFecha.classList.remove('is-invalid'),
            });
        }
        inputFecha.addEventListener('blur', function () {
            if (this.value && !validarFormatoFecha(this.value)) {
                this.classList.add('is-invalid');
                mostrarToast('error', 'Formato de fecha inválido. Use DD/MM/YYYY');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }

    /* ── Highlight tab activo cuando cambia ── */
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', e => {
            document.querySelectorAll('.nav-link').forEach(t => t.classList.remove('active'));
            e.target.classList.add('active');
        });
    });
});
