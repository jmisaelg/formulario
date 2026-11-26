<?php
/**
 * listado.php — Requiere login admin.
 * Theme: SB Admin + Simple DataTables 7.1.2
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db2.php';
require_once __DIR__ . '/includes/helpers.php';

/* ── Etiquetas ── */
$estadoFamiliarLabel = [
    1 => 'Soltero/a',
    2 => 'Acompañado/a',
    3 => 'Casado/a',
    4 => 'Divorciado/a',
];
$estadoFamiliarColor = [
    1 => 'secondary',
    2 => 'info',
    3 => 'success',
    4 => 'warning',
];
$empleadoLabel = [0 => 'No', 1 => 'Sí'];
$fuenteLabel   = [1 => 'Pensión', 2 => 'Remesas', 3 => 'Otros'];

/* ── Consulta ── */
try {
    $pdo  = getDBAdmin();
    $stmt = $pdo->query("
        SELECT
            f.id, f.dui, f.nombre, f.apellido, f.celular, f.correo,
            f.estado_familiar, f.empleado, f.salario,
            f.fecha_ingreso, f.sol_numero_sig,
            m1.NomDistrito AS municipio_residencia
        FROM formulario f
        LEFT JOIN gral_vi_municipios_MH m1
               ON m1.gral_codigo_municipio = f.coddistrito COLLATE DATABASE_DEFAULT
        ORDER BY f.fecha_ingreso DESC
    ");
    $registros = $stmt->fetchAll();
} catch (PDOException $e) {
    $registros = [];
    $dbError   = $e->getMessage();
}

/* ── Layout ── */
$pageTitle  = 'Listado de Registros';
$pageActive = 'listado';

ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new simpleDatatables.DataTable('#tablaRegistros', {
        searchable: true,
        sortable:   true,
        perPage:    20,
        perPageSelect: [10, 20, 50, 100],
        labels: {
            placeholder: 'Buscar en todos los campos...',
            perPage:     '{select} registros por página',
            noRows:      'No se encontraron registros',
            info:        'Mostrando {start} a {end} de {rows} registros',
        },
    });
});
</script>
<?php
$extraJs = ob_get_clean();
require_once __DIR__ . '/includes/layout_header.php';
?>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Listado de Registros</li>
</ol>

<?php if (!empty($dbError)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <?= htmlspecialchars($dbError) ?>
</div>
<?php endif; ?>

<?php if (isset($_GET['expired'])): ?>
<div class="alert alert-warning">
    <i class="fas fa-clock me-2"></i>Su sesión expiró. Por favor ingrese nuevamente.
</div>
<?php endif; ?>

<!-- Tarjetas resumen -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Total registros</div>
                    <div class="fs-3 fw-bold"><?= count($registros) ?></div>
                </div>
                <i class="fas fa-users fa-2x text-white-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="listado.php">Actualizar</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Empleados formales</div>
                    <div class="fs-3 fw-bold">
                        <?= count(array_filter($registros, fn($r) => $r['empleado'] == 1)) ?>
                    </div>
                </div>
                <i class="fas fa-briefcase fa-2x text-white-50"></i>
            </div>
            <div class="card-footer"><span class="small text-white">Sección laboral</span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Casados/Acompañados</div>
                    <div class="fs-3 fw-bold">
                        <?= count(array_filter($registros, fn($r) => in_array($r['estado_familiar'], [2,3]))) ?>
                    </div>
                </div>
                <i class="fas fa-heart fa-2x text-white-50"></i>
            </div>
            <div class="card-footer"><span class="small text-white">Estado familiar</span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Hoy</div>
                    <div class="fs-3 fw-bold">
                        <?= count(array_filter($registros, fn($r) =>
                            date('Y-m-d', strtotime($r['fecha_ingreso'])) === date('Y-m-d')
                        )) ?>
                    </div>
                </div>
                <i class="fas fa-calendar-day fa-2x text-white-50"></i>
            </div>
            <div class="card-footer"><span class="small text-white">Registros de hoy</span></div>
        </div>
    </div>
</div>

<!-- Tabla -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div><i class="fas fa-table me-1"></i> Registros del Formulario</div>
        <a href="formulario001.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Nuevo Registro
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaRegistros"
                   class="table table-striped table-hover table-bordered align-middle small">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>N° Solicitud</th>
                        <th>DUI</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Celular</th>
                        <th>Est. Familiar</th>
                        <th>Empleado</th>
                        <th>Salario</th>
                        <th>Municipio</th>
                        <th>Fecha Ingreso</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($registros as $r):
                    $ef  = (int)($r['estado_familiar'] ?? 0);
                    $emp = (int)($r['empleado'] ?? -1);
                ?>
                <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td>
                        <?php if ($r['sol_numero_sig']): ?>
                            <span class="badge bg-info text-dark">
                                <?= htmlspecialchars($r['sol_numero_sig']) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td><code><?= htmlspecialchars($r['dui'] ?? '—') ?></code></td>
                    <td><?= htmlspecialchars($r['nombre']   ?? '—') ?></td>
                    <td><?= htmlspecialchars($r['apellido'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($r['celular']  ?? '—') ?></td>
                    <td>
                        <span class="badge bg-<?= $estadoFamiliarColor[$ef] ?? 'secondary' ?>">
                            <?= $estadoFamiliarLabel[$ef] ?? '—' ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-<?= $emp === 1 ? 'primary' : 'secondary' ?>">
                            <?= $empleadoLabel[$emp] ?? '—' ?>
                        </span>
                    </td>
                    <td>
                        <?= $r['salario'] !== null
                            ? '$ ' . number_format((float)$r['salario'], 2)
                            : '<span class="text-muted">—</span>' ?>
                    </td>
                    <td><?= htmlspecialchars($r['municipio_residencia'] ?? '—') ?></td>
                    <td><?= $r['fecha_ingreso'] ? date('d/m/Y H:i', strtotime($r['fecha_ingreso'])) : '—' ?></td>
                    <td class="text-center" style="white-space:nowrap;">
                        <a href="detalle.php?id=<?= (int)$r['id'] ?>"
                           class="btn btn-sm btn-outline-primary" title="Ver / Editar">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
