<?php
/**
 * ajax/departamentos.php
 * Devuelve JSON con lista de departamentos desde gral_vi_municipios_MH.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo  = getDB();
    // Trae departamentos únicos ordenados
    $stmt = $pdo->query(
        "SELECT DISTINCT CodDepto, gral_nombre_departamento
         FROM gral_vi_municipios_MH
         where coddepto is not null and coddepto <>'00'
         ORDER BY gral_nombre_departamento"
    );
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
