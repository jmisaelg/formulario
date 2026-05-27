<?php
/**
 * ajax/profesiones.php
 * Devuelve JSON con profesiones/ocupaciones desde gral_profesiones_oficios.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo  = getDB();
    $stmt = $pdo->query(
        "SELECT gral_codigo_profesion, gral_descripcion_profesion
         FROM gral_profesiones_oficios
         ORDER BY gral_descripcion_profesion"
    );
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
