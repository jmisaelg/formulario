<?php
/**
 * ajax/guardar.php
 * Recibe POST con todos los campos del formulario.
 * Valida, sanea e inserta en [dbo].[formulario].
 * Devuelve JSON: { ok: bool, mensaje: string, errores?: string[] }
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

/* ── DEBUG TEMPORAL ─────────────────────────────────────────────────────
   Descomenta las dos líneas siguientes para ver exactamente qué llega
   por POST. Coméntalas de nuevo en producción.
────────────────────────────────────────────────────────────────────── */
// header('Content-Type: application/json; charset=utf-8');
// die(json_encode(['_debug_post' => $_POST]));


/* ─────────────────────────────────────────
   1. RECOGER Y SANITIZAR CAMPOS
─────────────────────────────────────────── */
$dui              = clean($_POST['dui']              ?? '', 10);
$fecha_venc       = cleanDate($_POST['fecha_vencimiento'] ?? '');
$nombre           = clean($_POST['nombre']            ?? '', 50);
$apellido         = clean($_POST['apellido']          ?? '', 50);
$direccion        = clean($_POST['direccion']         ?? '', 250);
// gral_codigo_municipio es varchar(6) alfanumérico — NO castear a int
$coddistrito      = clean($_POST['coddistrito'] ?? '', 6) ?: null;
$celular          = clean($_POST['celular']           ?? '', 12);
$correo           = clean($_POST['correo']            ?? '', 50);
$sol_numero_sig   = clean($_POST['sol_numero_sig']    ?? '', 50);
$estado_familiar  = cleanTinyint($_POST['estado_familiar'] ?? '');
$conyugue         = clean($_POST['conyugue']          ?? '', 100);
$telconyugue      = clean($_POST['telconyugue']       ?? '', 12);
$ocupacion        = clean($_POST['ocupacion']         ?? '', 10);

$empleado         = cleanTinyint($_POST['empleado']   ?? '');
$centro_trabajo   = clean($_POST['centro_trabajo']    ?? ($_POST['nombre_negocio'] ?? ''), 200);
$cargo            = clean($_POST['cargo']             ?? '', 60);
$dirtrabajo       = clean($_POST['dirtrabajo']        ?? '', 250);
// gral_codigo_municipio es varchar(6) alfanumérico — NO castear a int
$coddistrito2     = clean($_POST['coddistrito2'] ?? '', 6) ?: null;
$tel_trabajo      = clean($_POST['tel_trabajo']       ?? '', 12);
$salario          = cleanMoney($_POST['salario']      ?? '');
$act_economica    = clean($_POST['act_economica']     ?? '', 10);
$otro_ingreso     = cleanTinyint($_POST['otro_ingreso'] ?? '');
$valor_ingreso    = cleanMoney($_POST['valor_ingreso'] ?? '');
$fuente           = clean($_POST['fuente']            ?? '', 50);

$ref_familiar     = clean($_POST['ref_familiar']      ?? '', 100);
$tel_reffamiliar  = clean($_POST['tel_reffamiliar']   ?? '', 12);
$ref_personal     = clean($_POST['ref_personal']      ?? '', 100);
$tel_refpersonal  = clean($_POST['tel_refpersonal']   ?? '', 12);
$cargo_publico    = cleanTinyint($_POST['cargo_publico']  ?? '');
$nom_cargo        = clean($_POST['nom_cargo']             ?? '', 100);
$periodo          = clean($_POST['periodo']               ?? '', 50);
$familiar_cargo   = cleanTinyint($_POST['familar_en_cargopublico'] ?? '');
$nom_cargo2       = clean($_POST['nom_cargo2']              ?? '', 100);
$periodo2         = clean($_POST['periodo2']                ?? '', 50);

$duiFrontal      = $_FILES['dui_frontal'] ?? null;
$duiReverso      = $_FILES['dui_reverso'] ?? null;

/* ─────────────────────────────────────────
   2. VALIDACIONES SERVIDOR
─────────────────────────────────────────── */
$errores = [];

if (!$dui)                       $errores[] = 'El DUI es obligatorio.';
elseif (!validarDUI($dui))       $errores[] = 'Formato de DUI inválido (########-#).';
if (!$nombre)                    $errores[] = 'El nombre es obligatorio.';
if (!$apellido)                  $errores[] = 'El apellido es obligatorio.';
if (!$direccion)                 $errores[] = 'La dirección es obligatoria.';
if (is_null($coddistrito))       $errores[] = 'Debe seleccionar un municipio de residencia.';
if (!$celular)                   $errores[] = 'El celular es obligatorio.';
elseif (!validarTelefono($celular)) $errores[] = 'Formato de celular inválido.';
if ($correo && !validarCorreo($correo)) $errores[] = 'Correo electrónico inválido.';
if ($estado_familiar === null)   $errores[] = 'El estado familiar es obligatorio.';
if ($estado_familiar == 2) {
    if (!$conyugue)              $errores[] = 'El nombre del cónyuge es obligatorio si es casado/a.';
}
if ($empleado === null)          $errores[] = 'Debe indicar si es empleado formal.';

if ($duiFrontal) {
    $error = null;
    if (!isValidImageUpload($duiFrontal, $error)) {
        $errores[] = 'Frente del DUI: ' . $error;
    }
}
if ($duiReverso) {
    $error = null;
    if (!isValidImageUpload($duiReverso, $error)) {
        $errores[] = 'Reverso del DUI: ' . $error;
    }
}

if ($errores) {
    echo json_encode(['ok' => false, 'mensaje' => 'Corrija los errores indicados.', 'errores' => $errores]);
    exit;
}

$duiFilenameBase = sanitizeFileName(str_replace('-', '_', $dui));
$uploadDir = __DIR__ . '/../uploads/dui';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$savedFiles = [];
if ($duiFrontal && $duiFrontal['error'] === UPLOAD_ERR_OK) {
    $ext = getImageExtension($duiFrontal);
    $dest = sprintf('%s/%s_frente.%s', $uploadDir, $duiFilenameBase, $ext);
    if (!move_uploaded_file($duiFrontal['tmp_name'], $dest)) {
        $errores[] = 'No se pudo guardar la imagen del frente del DUI.';
    } else {
        $savedFiles[] = $dest;
    }
}
if ($duiReverso && $duiReverso['error'] === UPLOAD_ERR_OK) {
    $ext = getImageExtension($duiReverso);
    $dest = sprintf('%s/%s_reverso.%s', $uploadDir, $duiFilenameBase, $ext);
    if (!move_uploaded_file($duiReverso['tmp_name'], $dest)) {
        $errores[] = 'No se pudo guardar la imagen del reverso del DUI.';
    } else {
        $savedFiles[] = $dest;
    }
}

if ($errores) {
    echo json_encode(['ok' => false, 'mensaje' => 'Corrija los errores indicados.', 'errores' => $errores]);
    exit;
}

/* ─────────────────────────────────────────
   3. INSERCIÓN EN BASE DE DATOS
─────────────────────────────────────────── */
$sql = "INSERT INTO [dbo].[formulario] (
    dui, fecha_vencimiento, nombre, apellido, direccion, coddistrito,
    celular, correo, estado_familiar, conyugue, telconyugue, ocupacion,
    empleado, centro_trabajo, cargo, dirtrabajo, coddistrito2, tel_trabajo,
    salario, act_economica, otro_ingreso, valor_ingreso, fuente, sol_numero_sig,
    ref_familiar, tel_reffamiliar, ref_personal, tel_refpersonal,
    cargo_publico, nom_cargo, periodo,
    familar_en_cargopublico, nom_cargo2, periodo2
) VALUES (
    :dui, :fecha_vencimiento, :nombre, :apellido, :direccion, :coddistrito,
    :celular, :correo, :estado_familiar, :conyugue, :telconyugue, :ocupacion,
    :empleado, :centro_trabajo, :cargo, :dirtrabajo, :coddistrito2, :tel_trabajo,
    :salario, :act_economica, :otro_ingreso, :valor_ingreso, :fuente, :sol_numero_sig,
    :ref_familiar, :tel_reffamiliar, :ref_personal, :tel_refpersonal,
    :cargo_publico, :nom_cargo, :periodo,
    :familar_en_cargopublico, :nom_cargo2, :periodo2
)";

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':dui'                   => $dui,
        ':fecha_vencimiento'     => $fecha_venc,
        ':nombre'                => $nombre,
        ':apellido'              => $apellido,
        ':direccion'             => $direccion,
        ':coddistrito'           => $coddistrito,
        ':celular'               => $celular,
        ':correo'                => $correo,
        ':estado_familiar'       => $estado_familiar,
        ':conyugue'              => $conyugue,
        ':telconyugue'           => $telconyugue,
        ':ocupacion'             => $ocupacion,
        ':empleado'              => $empleado,
        
        ':centro_trabajo'        => $centro_trabajo,
        ':cargo'                 => $cargo,
        ':dirtrabajo'            => $dirtrabajo,
        ':coddistrito2'          => $coddistrito2,
        ':tel_trabajo'           => $tel_trabajo,
        ':salario'               => $salario,
        ':act_economica'         => $act_economica,
        
        ':otro_ingreso'          => $otro_ingreso,
        ':valor_ingreso'         => $valor_ingreso,
        ':fuente'                => $fuente,
        ':sol_numero_sig'        => $sol_numero_sig,
        ':ref_familiar'          => $ref_familiar,
        ':tel_reffamiliar'       => $tel_reffamiliar,
        ':ref_personal'          => $ref_personal,
        ':tel_refpersonal'       => $tel_refpersonal,
        ':cargo_publico'         => $cargo_publico,
        ':nom_cargo'             => $nom_cargo,
        ':periodo'               => $periodo,
        ':familar_en_cargopublico' => $familiar_cargo,
        ':nom_cargo2'            => $nom_cargo2,
        ':periodo2'              => $periodo2,
    ]);

    $nuevoId = $pdo->lastInsertId();
    echo json_encode([
        'ok'      => true,
        'mensaje' => '¡Registro guardado exitosamente! ID: ' . $nuevoId,
        'id'      => $nuevoId,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Error al guardar: ' . $e->getMessage()]);
}