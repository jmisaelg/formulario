<?php
/**
 * detalle.php
 * Visualización completa de un registro del formulario.
 * Theme: SB Admin (Bootstrap 5)
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

/* ── Validar ID ── */
$id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: listado.php');
    exit;
}

/* ── Consulta del registro ── */
$r       = null;
$dbError = null;

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare("
        SELECT
            f.*,
            m1.NomDistrito  AS municipio_residencia,
            d1.gral_nombre_departamento AS depto_residencia,
            m2.NomDistrito  AS municipio_trabajo,
            d2.gral_nombre_departamento AS depto_trabajo,
            p.gral_descripcion_profesion AS desc_ocupacion,
            a.gral_descripcion_actividad AS desc_act_economica
        FROM [dbo].[formulario] f
        LEFT JOIN [dbo].[gral_vi_municipios_MH] m1
               ON m1.gral_codigo_municipio = f.coddistrito  COLLATE DATABASE_DEFAULT
        LEFT JOIN [dbo].[gral_vi_municipios_MH] m2
               ON m2.gral_codigo_municipio = f.coddistrito2 COLLATE DATABASE_DEFAULT
        LEFT JOIN (SELECT DISTINCT CodDepto, gral_nombre_departamento FROM [dbo].[gral_vi_municipios_MH]) d1
               ON d1.CodDepto = m1.CodDepto  COLLATE DATABASE_DEFAULT
        LEFT JOIN (SELECT DISTINCT CodDepto, gral_nombre_departamento FROM [dbo].[gral_vi_municipios_MH]) d2
               ON d2.CodDepto = m2.CodDepto  COLLATE DATABASE_DEFAULT
        LEFT JOIN [dbo].[gral_profesiones_oficios]   p ON p.gral_codigo_profesion  = f.ocupacion     COLLATE DATABASE_DEFAULT
        LEFT JOIN [dbo].[gral_actividades_economicas] a ON a.gral_codigo_actividad  = f.act_economica COLLATE DATABASE_DEFAULT
        WHERE f.id = :id
    ");
    $stmt->execute([':id' => $id]);
    $r = $stmt->fetch();
} catch (PDOException $e) {
    // Guardar el error pero NO redirigir — mostrarlo en pantalla
    $dbError = $e->getMessage();
}

// Solo redirigir si no hubo error de BD Y el registro no existe
if ($dbError === null && !$r) {
    header('Location: listado.php');
    exit;
}

/* ── Helpers de presentación ── */
function val(?string $v, string $fallback = '—'): string {
    $v = trim((string)$v);
    return $v !== '' ? htmlspecialchars($v) : "<span class=\"text-muted\">{$fallback}</span>";
}
function money(?string $v): string {
    if ($v === null || trim($v) === '') return '<span class="text-muted">—</span>';
    return '$ ' . number_format((float)$v, 2);
}
function yesno(?int $v): string {
    if ($v === null) return '<span class="text-muted">—</span>';
    return $v ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>';
}
function fecha(?string $v): string {
    if (!$v) return '<span class="text-muted">—</span>';
    return date('d/m/Y', strtotime($v));
}

$estadoFamiliarLabel = [1 => 'Soltero/a', 2 => 'Casado/a', 3 => 'Divorciado/a'];
$estadoFamiliarColor = [1 => 'secondary', 2 => 'success', 3 => 'warning'];
$ef  = $r ? (int)($r['estado_familiar'] ?? 0) : 0;
$emp = $r ? (int)($r['empleado'] ?? -1)       : -1;

$pageTitle  = 'Detalle del Registro #' . $id;
$pageActive = 'listado';

ob_start();
$extraJs = ob_get_clean();

require_once __DIR__ . '/includes/layout_header.php';
?>

<?php if ($dbError): ?>
<!-- ── Error de base de datos visible en pantalla ── -->
<div class="alert alert-danger mt-3">
    <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Error al consultar la base de datos</h5>
    <p class="mb-0"><code><?= htmlspecialchars($dbError) ?></code></p>
    <hr>
    <a href="listado.php" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-arrow-left me-1"></i> Volver al Listado
    </a>
</div>
<?php endif; ?>

<?php if (!$dbError && !$r): ?>
<div class="alert alert-warning mt-3">
    <i class="fas fa-search me-2"></i>No se encontró el registro con ID <strong><?= $id ?></strong>.
    <a href="listado.php" class="ms-3 btn btn-sm btn-outline-warning">Volver al Listado</a>
</div>
<?php endif; ?>

<?php if ($r): ?>

<!-- Breadcrumb -->
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="listado.php">Listado</a></li>
    <li class="breadcrumb-item active">Registro #<?= $id ?></li>
</ol>

<!-- Botones superiores -->
<div class="d-flex gap-2 mb-4">
    <a href="listado.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Volver al Listado
    </a>
    <?php if ($r['sol_numero_sig']): ?>
    <span class="btn btn-info text-dark disabled">
        <i class="fas fa-hashtag me-1"></i>
        Solicitud: <?= htmlspecialchars($r['sol_numero_sig']) ?>
    </span>
    <?php endif; ?>
    <span class="ms-auto text-muted small align-self-center">
        Registrado el <?= date('d/m/Y H:i', strtotime($r['fecha_ingreso'])) ?>
    </span>
</div>

<!-- ═══════════════════════════════════════════
     SECCIÓN 1: DATOS PERSONALES
═══════════════════════════════════════════ -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-user me-2"></i>Datos Personales
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-3">
                <p class="text-muted small mb-1">DUI</p>
                <p class="fw-semibold"><code><?= val($r['dui']) ?></code></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Vencimiento DUI</p>
                <p class="fw-semibold"><?= fecha($r['fecha_vencimiento']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Nombre</p>
                <p class="fw-semibold"><?= val($r['nombre']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Apellido</p>
                <p class="fw-semibold"><?= val($r['apellido']) ?></p>
            </div>

            <div class="col-md-6">
                <p class="text-muted small mb-1">Dirección de Residencia</p>
                <p class="fw-semibold"><?= val($r['direccion']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Municipio</p>
                <p class="fw-semibold"><?= val($r['municipio_residencia']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Departamento</p>
                <p class="fw-semibold"><?= val($r['depto_residencia']) ?></p>
            </div>

            <div class="col-md-3">
                <p class="text-muted small mb-1">Celular</p>
                <p class="fw-semibold"><?= val($r['celular']) ?></p>
            </div>
            <div class="col-md-4">
                <p class="text-muted small mb-1">Correo Electrónico</p>
                <p class="fw-semibold">
                    <?php if ($r['correo']): ?>
                        <a href="mailto:<?= htmlspecialchars($r['correo']) ?>">
                            <?= htmlspecialchars($r['correo']) ?>
                        </a>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-2">
                <p class="text-muted small mb-1">Estado Familiar</p>
                <p>
                    <span class="badge bg-<?= $estadoFamiliarColor[$ef] ?? 'secondary' ?>">
                        <?= $estadoFamiliarLabel[$ef] ?? '—' ?>
                    </span>
                </p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Ocupación</p>
                <p class="fw-semibold"><?= val($r['desc_ocupacion'] ?? $r['ocupacion']) ?></p>
            </div>

            <?php if ($ef === 2): ?>
            <div class="col-12">
                <hr class="my-1">
                <p class="text-muted small mb-2 mt-2"><i class="fas fa-heart me-1 text-danger"></i>Datos del Cónyuge</p>
            </div>
            <div class="col-md-5">
                <p class="text-muted small mb-1">Nombre del Cónyuge</p>
                <p class="fw-semibold"><?= val($r['conyugue']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Teléfono del Cónyuge</p>
                <p class="fw-semibold"><?= val($r['telconyugue']) ?></p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     SECCIÓN 2: SITUACIÓN LABORAL / ECONÓMICA
═══════════════════════════════════════════ -->
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <i class="fas fa-briefcase me-2"></i>Situación Laboral y Económica
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-2">
                <p class="text-muted small mb-1">Empleado Formal</p>
                <p><?= yesno($r['empleado']) ?></p>
            </div>
            <div class="col-md-4">
                <p class="text-muted small mb-1">
                    <?= $emp === 1 ? 'Centro de Trabajo / Empresa' : 'Nombre del Negocio' ?>
                </p>
                <p class="fw-semibold"><?= val($r['centro_trabajo']) ?></p>
            </div>
            <?php if ($emp === 1): ?>
            <div class="col-md-2">
                <p class="text-muted small mb-1">Cargo</p>
                <p class="fw-semibold"><?= val($r['cargo']) ?></p>
            </div>
            <?php endif; ?>
            <div class="col-md-4">
                <p class="text-muted small mb-1">Actividad Económica</p>
                <p class="fw-semibold"><?= val($r['desc_act_economica'] ?? $r['act_economica']) ?></p>
            </div>

            <div class="col-md-6">
                <p class="text-muted small mb-1">
                    <?= $emp === 1 ? 'Dirección del Trabajo' : 'Dirección del Negocio' ?>
                </p>
                <p class="fw-semibold"><?= val($r['dirtrabajo']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Municipio (trabajo)</p>
                <p class="fw-semibold"><?= val($r['municipio_trabajo']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Departamento (trabajo)</p>
                <p class="fw-semibold"><?= val($r['depto_trabajo']) ?></p>
            </div>

            <?php if ($emp === 1): ?>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Teléfono de Trabajo</p>
                <p class="fw-semibold"><?= val($r['tel_trabajo']) ?></p>
            </div>
            <?php endif; ?>
            <div class="col-md-3">
                <p class="text-muted small mb-1">
                    <?= $emp === 1 ? 'Salario Mensual' : 'Ingreso Promedio Mensual' ?>
                </p>
                <p class="fw-semibold"><?= money($r['salario']) ?></p>
            </div>

            <div class="col-md-2">
                <p class="text-muted small mb-1">Otros Ingresos</p>
                <p><?= yesno($r['otro_ingreso']) ?></p>
            </div>
            <?php if ($r['otro_ingreso']): ?>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Valor Ingreso Adicional</p>
                <p class="fw-semibold"><?= money($r['valor_ingreso']) ?></p>
            </div>
            <div class="col-md-4">
                <p class="text-muted small mb-1">Fuente del Ingreso</p>
                <p class="fw-semibold"><?= val($r['fuente']) ?></p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     SECCIÓN 3: REFERENCIAS
═══════════════════════════════════════════ -->
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-address-book me-2"></i>Referencias
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-5">
                <p class="text-muted small mb-1">Referencia Familiar</p>
                <p class="fw-semibold"><?= val($r['ref_familiar']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Teléfono Ref. Familiar</p>
                <p class="fw-semibold"><?= val($r['tel_reffamiliar']) ?></p>
            </div>

            <div class="col-md-1 d-none d-md-block"></div>

            <div class="col-md-5">
                <p class="text-muted small mb-1">Referencia Personal</p>
                <p class="fw-semibold"><?= val($r['ref_personal']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Teléfono Ref. Personal</p>
                <p class="fw-semibold"><?= val($r['tel_refpersonal']) ?></p>
            </div>

        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     SECCIÓN 4: CARGOS PÚBLICOS
═══════════════════════════════════════════ -->
<div class="card mb-4">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-landmark me-2"></i>Vinculación con Cargos Públicos
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-2">
                <p class="text-muted small mb-1">¿Cargo público?</p>
                <p><?= yesno($r['cargo_publico']) ?></p>
            </div>
            <?php if ($r['cargo_publico']): ?>
            <div class="col-md-5">
                <p class="text-muted small mb-1">Nombre del Cargo</p>
                <p class="fw-semibold"><?= val($r['nom_cargo']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Período</p>
                <p class="fw-semibold"><?= val($r['periodo']) ?></p>
            </div>
            <?php endif; ?>

            <div class="col-12"><hr class="my-1"></div>

            <div class="col-md-2">
                <p class="text-muted small mb-1">¿Familiar en cargo público?</p>
                <p><?= yesno($r['familar_en_cargopublico']) ?></p>
            </div>
            <?php if ($r['familar_en_cargopublico']): ?>
            <div class="col-md-5">
                <p class="text-muted small mb-1">Cargo del Familiar</p>
                <p class="fw-semibold"><?= val($r['nom_cargo2']) ?></p>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Período</p>
                <p class="fw-semibold"><?= val($r['periodo2']) ?></p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- Botón volver inferior -->
<div class="mb-5">
    <a href="listado.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Volver al Listado
    </a>
</div>

<?php endif; // if ($r) ?>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>