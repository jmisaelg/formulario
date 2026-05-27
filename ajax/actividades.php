<?php
/**
 * ajax/actividades.php
 * Devuelve JSON con actividades económicas desde gral_actividades_economicas.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo  = getDB();
    $stmt = $pdo->query(
        "SELECT gral_codigo_actividad, gral_descripcion_actividad
         FROM gral_actividades_economicas
         ORDER BY gral_descripcion_actividad"
    );
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
