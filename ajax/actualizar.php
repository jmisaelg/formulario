<?php
/**
 * ajax/actualizar.php
 * Actualiza un registro de [dbo].[formulario].
 * Requiere sesión admin activa.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

$id = isset($_POST['id']) && ctype_digit($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) {
    echo json_encode(['ok' => false, 'mensaje' => 'ID inválido.']);
    exit;
}

/* ── Recoger y sanitizar ── */
$dui             = clean($_POST['dui']              ?? '', 10);
$fecha_venc      = cleanDate($_POST['fecha_vencimiento'] ?? '');
$nombre          = clean($_POST['nombre']           ?? '', 50);
$apellido        = clean($_POST['apellido']         ?? '', 50);
$direccion       = clean($_POST['direccion']        ?? '', 250);
$coddistrito     = clean($_POST['coddistrito']      ?? '', 6) ?: null;
$celular         = clean($_POST['celular']          ?? '', 12);
$correo          = clean($_POST['correo']           ?? '', 50);
$estado_familiar = cleanTinyint($_POST['estado_familiar'] ?? '');
$conyugue        = clean($_POST['conyugue']         ?? '', 100);
$telconyugue     = clean($_POST['telconyugue']      ?? '', 12);
$ocupacion       = clean($_POST['ocupacion']        ?? '', 10);
$sol_numero_sig  = clean($_POST['sol_numero_sig']   ?? '', 25);

$empleado        = cleanTinyint($_POST['empleado']  ?? '');
$centro_trabajo  = clean($_POST['centro_trabajo']   ?? '', 200);
$cargo           = clean($_POST['cargo']            ?? '', 60);
$dirtrabajo      = clean($_POST['dirtrabajo']       ?? '', 250);
$coddistrito2    = clean($_POST['coddistrito2']     ?? '', 6) ?: null;
$tel_trabajo     = clean($_POST['tel_trabajo']      ?? '', 12);
$salario         = cleanMoney($_POST['salario']     ?? '');
$act_economica   = clean($_POST['act_economica']    ?? '', 10);

$otro_ingreso    = cleanTinyint($_POST['otro_ingreso']   ?? '');
$valor_ingreso   = cleanMoney($_POST['valor_ingreso']    ?? '');
$fuente          = clean($_POST['fuente']                ?? '', 50);

$ref_familiar    = clean($_POST['ref_familiar']     ?? '', 100);
$tel_reffamiliar = clean($_POST['tel_reffamiliar']  ?? '', 12);
$ref_personal    = clean($_POST['ref_personal']     ?? '', 100);
$tel_refpersonal = clean($_POST['tel_refpersonal']  ?? '', 12);

$cargo_publico   = cleanTinyint($_POST['cargo_publico']         ?? '');
$nom_cargo       = clean($_POST['nom_cargo']                    ?? '', 100);
$periodo         = clean($_POST['periodo']                      ?? '', 50);
$familiar_cargo  = cleanTinyint($_POST['familar_en_cargopublico'] ?? '');
$nom_cargo2      = clean($_POST['nom_cargo2']                   ?? '', 100);
$periodo2        = clean($_POST['periodo2']                     ?? '', 50);

/* ── Validaciones básicas ── */
$errores = [];
if (!$dui)                             $errores[] = 'El DUI es obligatorio.';
elseif (!validarDUI($dui))             $errores[] = 'Formato de DUI inválido.';
if (!$nombre)                          $errores[] = 'El nombre es obligatorio.';
if (!$apellido)                        $errores[] = 'El apellido es obligatorio.';
if (!$celular)                         $errores[] = 'El celular es obligatorio.';
if ($correo && !validarCorreo($correo)) $errores[] = 'Correo inválido.';

if ($errores) {
    echo json_encode(['ok' => false, 'mensaje' => implode(' ', $errores)]);
    exit;
}

/* ── UPDATE ── */
$sql = "UPDATE [dbo].[formulario] SET
    dui              = :dui,
    fecha_vencimiento= :fecha_vencimiento,
    nombre           = :nombre,
    apellido         = :apellido,
    dirreccion       = :direccion,
    coddistrito      = :coddistrito,
    celular          = :celular,
    correo           = :correo,
    estado_familiar  = :estado_familiar,
    conyugue         = :conyugue,
    telconyugue      = :telconyugue,
    ocupacion        = :ocupacion,
    sol_numero_sig   = :sol_numero_sig,
    empleado         = :empleado,
    centro_trabajo   = :centro_trabajo,
    cargo            = :cargo,
    dirtrabajo       = :dirtrabajo,
    coddistrito2     = :coddistrito2,
    tel_trabajo      = :tel_trabajo,
    salario          = :salario,
    act_economica    = :act_economica,
    otro_ingreso     = :otro_ingreso,
    valor_ingreso    = :valor_ingreso,
    fuente           = :fuente,
    ref_familiar     = :ref_familiar,
    tel_reffamiliar  = :tel_reffamiliar,
    ref_personal     = :ref_personal,
    tel_refpersonal  = :tel_refpersonal,
    cargo_publico    = :cargo_publico,
    nom_cargo        = :nom_cargo,
    periodo          = :periodo,
    familar_en_cargopublico = :familiar_cargo,
    nom_cargo2       = :nom_cargo2,
    periodo2         = :periodo2
WHERE id = :id";

try {
    $pdo  = getDBAdmin();
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':dui'             => $dui,
        ':fecha_vencimiento'=> $fecha_venc,
        ':nombre'          => $nombre,
        ':apellido'        => $apellido,
        ':direccion'       => $direccion,
        ':coddistrito'     => $coddistrito,
        ':celular'         => $celular,
        ':correo'          => $correo,
        ':estado_familiar' => $estado_familiar,
        ':conyugue'        => $conyugue,
        ':telconyugue'     => $telconyugue,
        ':ocupacion'       => $ocupacion,
        ':sol_numero_sig'  => $sol_numero_sig,
        ':empleado'        => $empleado,
        ':centro_trabajo'  => $centro_trabajo,
        ':cargo'           => $cargo,
        ':dirtrabajo'      => $dirtrabajo,
        ':coddistrito2'    => $coddistrito2,
        ':tel_trabajo'     => $tel_trabajo,
        ':salario'         => $salario,
        ':act_economica'   => $act_economica,
        ':otro_ingreso'    => $otro_ingreso,
        ':valor_ingreso'   => $valor_ingreso,
        ':fuente'          => $fuente,
        ':ref_familiar'    => $ref_familiar,
        ':tel_reffamiliar' => $tel_reffamiliar,
        ':ref_personal'    => $ref_personal,
        ':tel_refpersonal' => $tel_refpersonal,
        ':cargo_publico'   => $cargo_publico,
        ':nom_cargo'       => $nom_cargo,
        ':periodo'         => $periodo,
        ':familiar_cargo'  => $familiar_cargo,
        ':nom_cargo2'      => $nom_cargo2,
        ':periodo2'        => $periodo2,
        ':id'              => $id,
    ]);
    echo json_encode(['ok' => true, 'mensaje' => 'Registro actualizado correctamente.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Error al actualizar: ' . $e->getMessage()]);
}
