<?php
/**
 * ajax/municipios.php
 * Recibe: coddpto (string)
 * Devuelve JSON con lista de municipios del departamento.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$codDepto = clean($_GET['coddpto'] ?? '', 10);

if (!$codDepto) {
    echo json_encode([]);
    exit;
}

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "SELECT gral_codigo_municipio, NomDistrito
         FROM gral_vi_municipios_MH
         WHERE CodDepto = :coddpto
         ORDER BY NomDistrito"
    );
    $stmt->execute([':coddpto' => $codDepto]);
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
