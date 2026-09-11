<?php
/**
 * ajax/buscar_dui.php
 * Recibe: dui (string)
 * Devuelve JSON: { encontrado: bool, sol_numero_sig: string|null, mensaje: string }
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$dui = clean($_POST['dui'] ?? '', 10);

if (!$dui || !validarDUI($dui)) {
    echo json_encode(['encontrado' => false, 'sol_numero_sig' => null, 'mensaje' => 'DUI inválido.']);
    exit;
}

try {
    $pdo  = getDB();
    $sql  = "SELECT TOP 1 c.sol_numero_sig
             FROM crd_cartera c
             LEFT JOIN sol_expediente e
                    ON e.sol_anio_expediente = c.sol_anio_expediente
                   AND e.sol_num_expediente  = c.sol_num_expediente
             WHERE e.sol_numero_duip = :dui";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':dui' => str_replace('-', '',$dui)]);
    $row  = $stmt->fetch();

    if ($row) {
        echo json_encode([
            'encontrado'    => true,
            'sol_numero_sig' => $row['sol_numero_sig'],
            'mensaje'       => 'Solicitud encontrada: ' . $row['sol_numero_sig'],
        ]);
    } else {
        echo json_encode([
            'encontrado'    => false,
            'sol_numero_sig' => null,
            'mensaje'       => 'DUI sin solicitud previa registrada.',
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al consultar: ' . $e->getMessage()]);
}
