<?php
/**
 * detalle.php
 * Vista, edición y eliminación de un registro.
 * Requiere login admin.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db2.php';
require_once __DIR__ . '/includes/helpers.php';

$id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: listado.php'); exit; }

/* ── Catálogos para selects ── */
$estadoFamiliarOpts = [
    1 => 'Soltero/a',
    2 => 'Acompañado/a',
    3 => 'Casado/a',
    4 => 'Divorciado/a',
];
$fuenteOpts = [1 => 'Pensión', 2 => 'Remesas', 3 => 'Otros'];

/* ── Consulta del registro ── */
$r = null; $dbError = null;
try {
    $pdo  = getDBAdmin();
    $stmt = $pdo->prepare("
        SELECT f.*,
            m1.NomDistrito              AS municipio_residencia,
            d1.gral_nombre_departamento AS depto_residencia,
            d1.CodDepto                 AS cod_depto_residencia,
            m2.NomDistrito              AS municipio_trabajo,
            d2.gral_nombre_departamento AS depto_trabajo,
            d2.CodDepto                 AS cod_depto_trabajo,
            p.gral_descripcion_profesion AS desc_ocupacion,
            a.gral_descripcion_actividad AS desc_act_economica
        FROM formulario f
        LEFT JOIN gral_vi_municipios_MH m1
               ON m1.gral_codigo_municipio = f.coddistrito  COLLATE DATABASE_DEFAULT
        LEFT JOIN gral_vi_municipios_MH m2
               ON m2.gral_codigo_municipio = f.coddistrito2 COLLATE DATABASE_DEFAULT
        LEFT JOIN (SELECT DISTINCT CodDepto, gral_nombre_departamento
                   FROM gral_vi_municipios_MH) d1
               ON d1.CodDepto = m1.CodDepto COLLATE DATABASE_DEFAULT
        LEFT JOIN (SELECT DISTINCT CodDepto, gral_nombre_departamento
                   FROM gral_vi_municipios_MH) d2
               ON d2.CodDepto = m2.CodDepto COLLATE DATABASE_DEFAULT
        LEFT JOIN gral_profesiones_oficios    p
               ON p.gral_codigo_profesion  = f.ocupacion     COLLATE DATABASE_DEFAULT
        LEFT JOIN gral_actividades_economicas a
               ON a.gral_codigo_actividad  = f.act_economica COLLATE DATABASE_DEFAULT
        WHERE f.id = :id
    ");
    $stmt->execute([':id' => $id]);
    $r = $stmt->fetch();
} catch (PDOException $e) {
    $dbError = $e->getMessage();
}

if ($dbError === null && !$r) { header('Location: listado.php'); exit; }

/* ── Helpers de presentación ── */
function v(?string $v, string $fb = '—'): string {
    $v = trim((string)$v);
    return $v !== '' ? htmlspecialchars($v) : "<span class=\"text-muted\">{$fb}</span>";
}
function money(?string $v): string {
    if ($v === null || trim($v) === '') return '<span class="text-muted">—</span>';
    return '$ ' . number_format((float)$v, 2);
}
function yesno(?int $v): string {
    if ($v === null) return '<span class="text-muted">—</span>';
    return $v ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>';
}
function fdate(?string $v): string {
    if (!$v) return '<span class="text-muted">—</span>';
    return date('d/m/Y', strtotime($v));
}
// Genera un input de edición
function inp(string $name, ?string $val, string $type = 'text', int $max = 100, string $extra = ''): string {
    $v = htmlspecialchars($val ?? '');
    return "<input type=\"{$type}\" class=\"form-control form-control-sm edit-field\" 
            name=\"{$name}\" value=\"{$v}\" maxlength=\"{$max}\" {$extra}>";
}
// Genera un select de edición
function sel(string $name, array $opts, ?string $current, bool $nullable = true): string {
    $html = "<select class=\"form-select form-select-sm edit-field\" name=\"{$name}\">";
    if ($nullable) $html .= '<option value="">— Sin especificar —</option>';
    foreach ($opts as $k => $label) {
        $sel  = ((string)$current === (string)$k) ? 'selected' : '';
        $html .= "<option value=\"{$k}\" {$sel}>" . htmlspecialchars($label) . "</option>";
    }
    $html .= '</select>';
    return $html;
}

$ef  = $r ? (int)($r['estado_familiar'] ?? 0) : 0;
$emp = $r ? (int)($r['empleado'] ?? -1) : -1;

// Imagen DUI
$duiBase   = 'uploads/dui/' . sanitizeFileName(str_replace('-', '_', $r['dui'] ?? 'sin_dui'));
$imgFrente = $duiBase . '_frente.jpg';
$imgFrente2= $duiBase . '_frente.png';
$imgReverso= $duiBase . '_reverso.jpg';
$imgReverso2=$duiBase . '_reverso.png';
function imgPath(string $a, string $b): ?string {
    if (file_exists($a)) return $a;
    if (file_exists($b)) return $b;
    return null;
}
$pathFrente  = imgPath($imgFrente,  $imgFrente2);
$pathReverso = imgPath($imgReverso, $imgReverso2);

$pageTitle  = 'Registro #' . $id;
$pageActive = 'listado';

ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ══════════════════════════════════════════
   DETALLE — edición inline y eliminación
══════════════════════════════════════════ */
const RECORD_ID = <?= $id ?>;

/* ── Modo edición ── */
async function activarEdicion() {
    document.querySelectorAll('.view-field').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.edit-field').forEach(el => el.style.display = '');
    document.getElementById('seccion-edit-cascadas').style.display = '';
    document.getElementById('btn-editar').style.display    = 'none';
    document.getElementById('btn-cancelar').style.display  = '';
    document.getElementById('btn-guardar').style.display   = '';
    document.getElementById('btn-eliminar').style.display  = 'none';
    // Mostrar/ocultar cónyuge y cargo según valores actuales
    toggleConyugeEdit(document.querySelector('[name="estado_familiar"]')?.value);
    toggleEmpleadoEdit(document.querySelector('[name="empleado"]')?.value);
    toggleOtroIngresoEdit(document.querySelector('[name="otro_ingreso"]')?.value);
    toggleCargoPubEdit(document.querySelector('[name="cargo_publico"]')?.value);
    toggleFamiliarCargoEdit(document.querySelector('[name="familar_en_cargopublico"]')?.value);
    // Cargar catálogos ahora que los selects son visibles
    await Promise.all([
        cargarDepartamentosEdit(),
        cargarProfesionesEdit(),
        cargarActividadesEdit(),
    ]);
}

/* ── Caché de catálogos ── */
let _deptosCache = null, _profCache = null, _actCache = null;

async function cargarDepartamentosEdit() {
    if (!_deptosCache) {
        const res = await fetch('ajax/departamentos.php');
        _deptosCache = await res.json();
    }
    ['edit-depto-res', 'edit-depto-trab'].forEach(id => {
        const sel = document.getElementById(id);
        if (!sel) return;
        while (sel.options.length > 1) sel.remove(1);
        _deptosCache.forEach(row => {
            const opt = document.createElement('option');
            opt.value       = row.CodDepto;
            opt.textContent = row.gral_nombre_departamento;
            sel.appendChild(opt);
        });
    });
}

async function cargarProfesionesEdit() {
    const sel = document.getElementById('sel-ocupacion');
    if (!sel) return;
    if (!_profCache) {
        const res = await fetch('ajax/profesiones.php');
        _profCache = await res.json();
    }
    const currentVal = sel.value;
    sel.innerHTML = '<option value="">-- Seleccione --</option>';
    _profCache.forEach(row => {
        const opt = document.createElement('option');
        opt.value       = row.gral_codigo_profesion;
        opt.textContent = row.gral_descripcion_profesion;
        if (row.gral_codigo_profesion === currentVal) opt.selected = true;
        sel.appendChild(opt);
    });
}

async function cargarActividadesEdit() {
    const sel = document.getElementById('sel-act-economica');
    if (!sel) return;
    if (!_actCache) {
        const res = await fetch('ajax/actividades.php');
        _actCache = await res.json();
    }
    const currentVal = sel.value;
    sel.innerHTML = '<option value="">-- Seleccione --</option>';
    _actCache.forEach(row => {
        const opt = document.createElement('option');
        opt.value       = row.gral_codigo_actividad;
        opt.textContent = row.gral_descripcion_actividad;
        if (row.gral_codigo_actividad === currentVal) opt.selected = true;
        sel.appendChild(opt);
    });
}

function cancelarEdicion() {
    document.querySelectorAll('.view-field').forEach(el => el.style.display = '');
    document.querySelectorAll('.edit-field').forEach(el => el.style.display = 'none');
    document.getElementById('seccion-edit-cascadas').style.display = 'none';
    document.getElementById('btn-editar').style.display    = '';
    document.getElementById('btn-cancelar').style.display  = 'none';
    document.getElementById('btn-guardar').style.display   = 'none';
    document.getElementById('btn-eliminar').style.display  = '';
}

/* ── Guardar cambios ── */
async function guardarCambios() {
    const form = document.getElementById('form-edicion');
    const fd   = new FormData(form);
    fd.append('id', RECORD_ID);

    const btn = document.getElementById('btn-guardar');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Guardando...';

    try {
        const res  = await fetch('ajax/actualizar.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.ok) {
            mostrarAlerta('success', data.mensaje);
            setTimeout(() => location.reload(), 1200);
        } else {
            mostrarAlerta('danger', data.mensaje);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i>Guardar Cambios';
        }
    } catch (e) {
        mostrarAlerta('danger', 'Error de conexión: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-1"></i>Guardar Cambios';
    }
}

/* ── Eliminar registro ── */
async function confirmarEliminar() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalEliminar'))
               || new bootstrap.Modal(document.getElementById('modalEliminar'));
    modal.hide();

    try {
        const fd = new FormData();
        fd.append('id', RECORD_ID);
        const res  = await fetch('ajax/eliminar.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.ok) {
            mostrarAlerta('success', data.mensaje + ' Redirigiendo...');
            setTimeout(() => window.location.href = 'listado.php', 1500);
        } else {
            mostrarAlerta('danger', data.mensaje);
        }
    } catch (e) {
        mostrarAlerta('danger', 'Error: ' + e.message);
    }
}

/* ── Toggles condicionales en modo edición ── */
function toggleConyugeEdit(val) {
    const s = document.getElementById('edit-sec-conyuge');
    if (s) s.style.display = (val == 2 || val == 3) ? '' : 'none';
}
function toggleEmpleadoEdit(val) {
    const si = document.getElementById('edit-sec-emp-si');
    const no = document.getElementById('edit-sec-emp-no');
    if (si) si.style.display = (val == 1) ? '' : 'none';
    if (no) no.style.display = (val == 0) ? '' : 'none';
}
function toggleOtroIngresoEdit(val) {
    const s = document.getElementById('edit-sec-otro-ingreso');
    if (s) s.style.display = (val == 1) ? '' : 'none';
}
function toggleCargoPubEdit(val) {
    const s = document.getElementById('edit-sec-cargo-pub');
    if (s) s.style.display = (val == 1) ? '' : 'none';
}
function toggleFamiliarCargoEdit(val) {
    const s = document.getElementById('edit-sec-familiar-cargo');
    if (s) s.style.display = (val == 1) ? '' : 'none';
}

/* ── Cascadas en edición ── */
async function cargarMunicipiosEdit(coddpto, selectId) {
    const sel = document.getElementById(selectId);
    if (!sel || !coddpto) return;
    sel.innerHTML = '<option value="">Cargando...</option>';
    const res  = await fetch(`ajax/municipios.php?coddpto=${encodeURIComponent(coddpto)}`);
    const data = await res.json();
    sel.innerHTML = '<option value="">-- Municipio --</option>';
    data.forEach(row => {
        const opt = document.createElement('option');
        opt.value = row.codigo ?? row.gral_codigo_municipio;
        opt.textContent = row.nombre ?? row.NomDistrito;
        sel.appendChild(opt);
    });
}

function mostrarAlerta(tipo, msg) {
    const div = document.getElementById('alerta-detalle');
    div.className = `alert alert-${tipo} mt-2`;
    div.innerHTML = msg;
    div.style.display = '';
    if (tipo === 'success') setTimeout(() => div.style.display = 'none', 3000);
}

document.addEventListener('DOMContentLoaded', () => {
    // Ocultar edit-fields al inicio
    document.querySelectorAll('.edit-field').forEach(el => el.style.display = 'none');
    document.getElementById('seccion-edit-cascadas').style.display = 'none';

    // Listeners de toggles
    document.querySelector('[name="estado_familiar"]')
        ?.addEventListener('change', e => toggleConyugeEdit(e.target.value));
    document.querySelector('[name="empleado"]')
        ?.addEventListener('change', e => toggleEmpleadoEdit(e.target.value));
    document.querySelector('[name="otro_ingreso"]')
        ?.addEventListener('change', e => toggleOtroIngresoEdit(e.target.value));
    document.querySelector('[name="cargo_publico"]')
        ?.addEventListener('change', e => toggleCargoPubEdit(e.target.value));
    document.querySelector('[name="familar_en_cargopublico"]')
        ?.addEventListener('change', e => toggleFamiliarCargoEdit(e.target.value));

    // Cascada municipios en edición
    document.getElementById('edit-depto-res')
        ?.addEventListener('change', function() {
            cargarMunicipiosEdit(this.value, 'edit-mun-res');
        });
    document.getElementById('edit-depto-trab')
        ?.addEventListener('change', function() {
            cargarMunicipiosEdit(this.value, 'edit-mun-trab');
        });

    // Botones
    document.getElementById('btn-editar')  ?.addEventListener('click', activarEdicion);
    document.getElementById('btn-cancelar')?.addEventListener('click', cancelarEdicion);
    document.getElementById('btn-guardar') ?.addEventListener('click', guardarCambios);
    document.getElementById('btn-confirmar-eliminar')
        ?.addEventListener('click', confirmarEliminar);
});
</script>
<?php
$extraJs = ob_get_clean();
require_once __DIR__ . '/includes/layout_header.php';
?>

<?php if ($dbError): ?>
<div class="alert alert-danger mt-3">
    <h5><i class="fas fa-exclamation-triangle me-2"></i>Error de base de datos</h5>
    <code><?= htmlspecialchars($dbError) ?></code><hr>
    <a href="listado.php" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>
<?php endif; ?>

<?php if ($r): ?>

<!-- Breadcrumb -->
<ol class="breadcrumb mb-3">
    <li class="breadcrumb-item"><a href="listado.php">Listado</a></li>
    <li class="breadcrumb-item active">Registro #<?= $id ?></li>
</ol>

<!-- Alerta de resultado -->
<div id="alerta-detalle" class="alert" style="display:none;"></div>

<!-- Barra de botones -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="listado.php" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
    <?php if (!empty($r['sol_numero_sig'])): ?>
    <span class="btn btn-info btn-sm text-dark disabled">
        <i class="fas fa-hashtag me-1"></i><?= htmlspecialchars($r['sol_numero_sig']) ?>
    </span>
    <?php endif; ?>
    <span class="ms-auto text-muted small align-self-center">
        Registrado: <?= date('d/m/Y H:i', strtotime($r['fecha_ingreso'] ?? 'now')) ?>
    </span>
    <button id="btn-editar"   class="btn btn-warning btn-sm">
        <i class="fas fa-pen me-1"></i>Editar
    </button>
    <button id="btn-cancelar" class="btn btn-secondary btn-sm" style="display:none;">
        <i class="fas fa-times me-1"></i>Cancelar
    </button>
    <button id="btn-guardar"  class="btn btn-success btn-sm" style="display:none;">
        <i class="fas fa-save me-1"></i>Guardar Cambios
    </button>
    <button id="btn-eliminar" class="btn btn-danger btn-sm"
            data-bs-toggle="modal" data-bs-target="#modalEliminar">
        <i class="fas fa-trash me-1"></i>Eliminar
    </button>
</div>

<!-- FORM INVISIBLE que envuelve todo para capturar los edit-fields -->
<form id="form-edicion">

<?php
/* ═══════════════════════════════════════════
   Helper para renderizar una fila de datos
   con su versión de lectura y edición inline.
═══════════════════════════════════════════ */
function fila(string $label, string $viewHtml, string $editHtml): void {
    echo "<div class='mb-2'>
            <p class='text-muted small mb-1'>{$label}</p>
            <div class='view-field'>{$viewHtml}</div>
            <div class='edit-field' style='display:none;'>{$editHtml}</div>
          </div>";
}
?>

<!-- ══════════════════════
     SECCIÓN 1: PERSONALES
══════════════════════ -->
<div class="card mb-3">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-user me-2"></i>Datos Personales
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <?php fila('DUI',
                    '<code>' . v($r['dui'] ?? null) . '</code>',
                    inp('dui', $r['dui'] ?? null, 'text', 10, 'pattern="\d{8}-\d"')
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Vencimiento DUI',
                    fdate($r['fecha_vencimiento'] ?? null),
                    inp('fecha_vencimiento', $r['fecha_vencimiento'] ?? null ? date('d/m/Y', strtotime($r['fecha_vencimiento'])) : '', 'text', 10, 'placeholder="DD/MM/YYYY"')
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Nombre',
                    v($r['nombre'] ?? null),
                    inp('nombre', $r['nombre'] ?? null, 'text', 50)
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Apellido',
                    v($r['apellido'] ?? null),
                    inp('apellido', $r['apellido'] ?? null, 'text', 50)
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('N° Solicitud / Crédito',
                    v($r['sol_numero_sig'] ?? null),
                    inp('sol_numero_sig', $r['sol_numero_sig'] ?? null, 'text', 25)
                ); ?>
            </div>
            <div class="col-md-6">
                <?php fila('Dirección de Residencia',
                    v($r['direccion'] ?? null),
                    "<textarea class='form-control form-control-sm edit-field' name='direccion' maxlength='250' rows='2'>" . htmlspecialchars($r['direccion'] ?? '') . "</textarea>"
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Departamento',  v($r['depto_residencia'] ?? null),  ''); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Municipio',     v($r['municipio_residencia'] ?? null), ''); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Celular',
                    v($r['celular'] ?? null),
                    inp('celular', $r['celular'] ?? null, 'tel', 12)
                ); ?>
            </div>
            <div class="col-md-4">
                <?php fila('Correo',
                    $r['correo'] ? '<a href="mailto:' . htmlspecialchars($r['correo']) . '">' . htmlspecialchars($r['correo']) . '</a>' : '<span class="text-muted">—</span>',
                    inp('correo', $r['correo'] ?? null, 'email', 50)
                ); ?>
            </div>
            <div class="col-md-2">
                <?php
                $efLabel = $estadoFamiliarOpts[$ef] ?? '—';
                fila('Estado Familiar',
                    "<span class='badge bg-primary'>{$efLabel}</span>",
                    sel('estado_familiar', $estadoFamiliarOpts, $r['estado_familiar'] ?? null)
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Ocupación',
                    v($r['desc_ocupacion'] ?? $r['ocupacion']),
                    "<select class='form-select form-select-sm edit-field' id='sel-ocupacion' name='ocupacion'>
                        <option value='" . htmlspecialchars($r['ocupacion'] ?? '') . "'>" . htmlspecialchars($r['desc_ocupacion'] ?? $r['ocupacion'] ?? '—') . "</option>
                     </select>"
                ); ?>
            </div>
        </div>

        <!-- Cónyuge (condicional) -->
        <div id="edit-sec-conyuge" style="display:<?= in_array($ef ?? 0, [2,3]) ? '' : 'none' ?>;">
            <hr>
            <p class="text-muted small mb-2"><i class="fas fa-heart me-1 text-danger"></i>Cónyuge / Compañero/a de vida</p>
            <div class="row g-3">
                <div class="col-md-5">
                    <?php fila('Nombre',
                        v($r['conyugue'] ?? null),
                        inp('conyugue', $r['conyugue'] ?? null, 'text', 100)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Teléfono',
                        v($r['telconyugue'] ?? null),
                        inp('telconyugue', $r['telconyugue'] ?? null, 'tel', 12)
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════
     SECCIÓN 2: LABORAL
══════════════════════ -->
<div class="card mb-3">
    <div class="card-header bg-success text-white">
        <i class="fas fa-briefcase me-2"></i>Situación Laboral y Económica
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-2">
                <?php fila('¿Empleado formal?',
                    yesno(isset($r['empleado']) ? (int)$r['empleado'] : null),
                    sel('empleado', [1 => 'Sí', 0 => 'No'], $r['empleado'] ?? null)
                ); ?>
            </div>
        </div>

        <!-- Empleado SI -->
        <div id="edit-sec-emp-si" style="display:<?= $emp === 1 ? '' : 'none' ?>;">
            <div class="row g-3 mt-1">
                <div class="col-md-5">
                    <?php fila('Centro de Trabajo',
                        v($r['centro_trabajo'] ?? null),
                        inp('centro_trabajo', $r['centro_trabajo'] ?? null, 'text', 200)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Cargo',
                        v($r['cargo'] ?? null),
                        inp('cargo', $r['cargo'] ?? null, 'text', 60)
                    ); ?>
                </div>
                <div class="col-md-4">
                    <?php fila('Teléfono Trabajo',
                        v($r['tel_trabajo'] ?? null),
                        inp('tel_trabajo', $r['tel_trabajo'] ?? null, 'tel', 12)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Salario Mensual',
                        money($r['salario'] ?? null),
                        inp('salario', $r['salario'] ?? null, 'number', 20, 'min="0" step="0.01"')
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Actividad Económica',
                        v($r['desc_act_economica'] ?? $r['act_economica']),
                        "<select class='form-select form-select-sm edit-field' id='sel-act-economica' name='act_economica'>
                            <option value='" . htmlspecialchars($r['act_economica'] ?? '') . "'>" . htmlspecialchars($r['desc_act_economica'] ?? $r['act_economica'] ?? '—') . "</option>
                         </select>"
                    ); ?>
                </div>
                <div class="col-md-6">
                    <?php fila('Dirección Trabajo',
                        v($r['dirtrabajo'] ?? null),
                        "<textarea class='form-control form-control-sm edit-field' name='dirtrabajo' maxlength='250' rows='2'>" . htmlspecialchars($r['dirtrabajo'] ?? '') . "</textarea>"
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Municipio Trabajo', v($r['municipio_trabajo'] ?? null), ''); ?>
                </div>
            </div>
        </div>

        <!-- Empleado NO (negocio/independiente) -->
        <div id="edit-sec-emp-no" style="display:<?= $emp === 0 ? '' : 'none' ?>;">
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <?php fila('Profesión / Ocupación / Negocio',
                        v($r['centro_trabajo'] ?? null),
                        inp('centro_trabajo', $r['centro_trabajo'] ?? null, 'text', 200)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Ingreso Mensual',
                        money($r['salario'] ?? null),
                        inp('salario', $r['salario'] ?? null, 'number', 20, 'min="0" step="0.01"')
                    ); ?>
                </div>
                <div class="col-md-6">
                    <?php fila('Dirección Actividad',
                        v($r['dirtrabajo'] ?? null),
                        "<textarea class='form-control form-control-sm edit-field' name='dirtrabajo' maxlength='250' rows='2'>" . htmlspecialchars($r['dirtrabajo'] ?? '') . "</textarea>"
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Municipio', v($r['municipio_trabajo'] ?? null), ''); ?>
                </div>
            </div>
        </div>

        <!-- Otros ingresos -->
        <hr>
        <div class="row g-3">
            <div class="col-md-2">
                <?php fila('¿Otros ingresos?',
                    yesno(isset($r['otro_ingreso']) ? (int)$r['otro_ingreso'] : null),
                    sel('otro_ingreso', [1 => 'Sí', 0 => 'No'], $r['otro_ingreso'] ?? null)
                ); ?>
            </div>
        </div>
        <div id="edit-sec-otro-ingreso" style="display:<?= !empty($r['otro_ingreso']) ? '' : 'none' ?>;">
            <div class="row g-3 mt-1">
                <div class="col-md-3">
                    <?php fila('Valor Ingreso Adicional',
                        money($r['valor_ingreso'] ?? null),
                        inp('valor_ingreso', $r['valor_ingreso'] ?? null, 'number', 20, 'min="0" step="0.01"')
                    ); ?>
                </div>
                <div class="col-md-4">
                    <?php
                    $fuenteActual = $fuenteOpts[$r['fuente'] ?? ''] ?? $r['fuente'] ?? '—';
                    fila('Fuente del Ingreso',
                        v($fuenteActual),
                        sel('fuente', $fuenteOpts, $r['fuente'] ?? null)
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════
     SECCIÓN 3: REFERENCIAS
══════════════════════ -->
<div class="card mb-3">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-address-book me-2"></i>Referencias
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-5">
                <?php fila('Referencia Familiar',
                    v($r['ref_familiar'] ?? null),
                    inp('ref_familiar', $r['ref_familiar'] ?? null, 'text', 100)
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Teléfono Ref. Familiar',
                    v($r['tel_reffamiliar'] ?? null),
                    inp('tel_reffamiliar', $r['tel_reffamiliar'] ?? null, 'tel', 12)
                ); ?>
            </div>
            <div class="col-md-1"></div>
            <div class="col-md-5">
                <?php fila('Referencia Personal',
                    v($r['ref_personal'] ?? null),
                    inp('ref_personal', $r['ref_personal'] ?? null, 'text', 100)
                ); ?>
            </div>
            <div class="col-md-3">
                <?php fila('Teléfono Ref. Personal',
                    v($r['tel_refpersonal'] ?? null),
                    inp('tel_refpersonal', $r['tel_refpersonal'] ?? null, 'tel', 12)
                ); ?>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════
     SECCIÓN 4: CARGOS
══════════════════════ -->
<div class="card mb-3">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-landmark me-2"></i>Vinculación con Cargos Públicos
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-2">
                <?php fila('¿Cargo público?',
                    yesno(isset($r['cargo_publico']) ? (int)$r['cargo_publico'] : null),
                    sel('cargo_publico', [1 => 'Sí', 0 => 'No'], $r['cargo_publico'] ?? null)
                ); ?>
            </div>
        </div>
        <div id="edit-sec-cargo-pub" style="display:<?= !empty($r['cargo_publico']) ? '' : 'none' ?>;">
            <div class="row g-3 mt-1">
                <div class="col-md-5">
                    <?php fila('Nombre del Cargo',
                        v($r['nom_cargo'] ?? null),
                        inp('nom_cargo', $r['nom_cargo'] ?? null, 'text', 100)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Período',
                        v($r['periodo'] ?? null),
                        inp('periodo', $r['periodo'] ?? null, 'text', 50)
                    ); ?>
                </div>
            </div>
        </div>
        <hr>
        <div class="row g-3">
            <div class="col-md-2">
                <?php fila('¿Familiar en cargo?',
                    yesno(isset($r['familar_en_cargopublico']) ? (int)$r['familar_en_cargopublico'] : null),
                    sel('familar_en_cargopublico', [1 => 'Sí', 0 => 'No'], $r['familar_en_cargopublico'] ?? null)
                ); ?>
            </div>
        </div>
        <div id="edit-sec-familiar-cargo" style="display:<?= !empty($r['familar_en_cargopublico']) ? '' : 'none' ?>;">
            <div class="row g-3 mt-1">
                <div class="col-md-5">
                    <?php fila('Cargo del Familiar',
                        v($r['nom_cargo2'] ?? null),
                        inp('nom_cargo2', $r['nom_cargo2'] ?? null, 'text', 100)
                    ); ?>
                </div>
                <div class="col-md-3">
                    <?php fila('Período',
                        v($r['periodo2'] ?? null),
                        inp('periodo2', $r['periodo2'] ?? null, 'text', 50)
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════
     SECCIÓN 5: IMÁGENES DUI
══════════════════════ -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <i class="fas fa-id-card me-2"></i>Imágenes del DUI
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6 text-center">
                <p class="text-muted small mb-2">Frente</p>
                <?php if ($pathFrente): ?>
                    <a href="<?= htmlspecialchars($pathFrente) ?>" target="_blank">
                        <img src="<?= htmlspecialchars($pathFrente) ?>"
                             class="img-fluid rounded border" style="max-height:220px;"
                             alt="Frente DUI">
                    </a>
                <?php else: ?>
                    <div class="text-muted border rounded p-4">
                        <i class="fas fa-image fa-2x mb-2"></i><br>Sin imagen
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-center">
                <p class="text-muted small mb-2">Reverso</p>
                <?php if ($pathReverso): ?>
                    <a href="<?= htmlspecialchars($pathReverso) ?>" target="_blank">
                        <img src="<?= htmlspecialchars($pathReverso) ?>"
                             class="img-fluid rounded border" style="max-height:220px;"
                             alt="Reverso DUI">
                    </a>
                <?php else: ?>
                    <div class="text-muted border rounded p-4">
                        <i class="fas fa-image fa-2x mb-2"></i><br>Sin imagen
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Sección de cascadas de edición (oculta hasta activar edición) -->
<div id="seccion-edit-cascadas" class="card mb-3" style="display:none;">
    <div class="card-header bg-secondary text-white">
        <i class="fas fa-map-marker-alt me-2"></i>Cambiar Municipio (edición)
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small">Departamento Residencia</label>
                <select id="edit-depto-res" class="form-select form-select-sm edit-field">
                    <option value="">-- Seleccione --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Municipio Residencia</label>
                <select id="edit-mun-res" name="coddistrito" class="form-select form-select-sm edit-field">
                    <option value="<?= htmlspecialchars($r['coddistrito'] ?? '') ?>">
                        <?= v($r['municipio_residencia'] ?? null) ?>
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Departamento Trabajo</label>
                <select id="edit-depto-trab" class="form-select form-select-sm edit-field">
                    <option value="">-- Seleccione --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Municipio Trabajo</label>
                <select id="edit-mun-trab" name="coddistrito2" class="form-select form-select-sm edit-field">
                    <option value="<?= htmlspecialchars($r['coddistrito2'] ?? '') ?>">
                        <?= v($r['municipio_trabajo'] ?? null) ?>
                    </option>
                </select>
            </div>
        </div>
        <p class="text-muted small mt-2 mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Seleccione departamento para cargar los municipios disponibles.
        </p>
    </div>
</div>

<!-- Departamentos se cargan en activarEdicion() -->

</form><!-- /form-edicion -->

<!-- Botones inferiores -->
<div class="d-flex gap-2 mb-5">
    <a href="listado.php" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver al Listado
    </a>
</div>

<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea eliminar el registro <strong>#<?= $id ?></strong>
                   de <strong><?= v($r['nombre'] ?? null) ?> <?= v($r['apellido'] ?? null) ?></strong>?</p>
                <p class="text-danger small mb-0">
                    <i class="fas fa-warning me-1"></i>Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="button" id="btn-confirmar-eliminar" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i>Sí, eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<?php endif; // if ($r) ?>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
