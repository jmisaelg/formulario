<?php
/**
 * ajax/eliminar.php
 * Elimina un registro de [dbo].[formulario].
 * Requiere sesión admin activa.
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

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

try {
    $pdo  = getDBAdmin();
    $stmt = $pdo->prepare("DELETE FROM [dbo].[formulario] WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['ok' => false, 'mensaje' => 'Registro no encontrado.']);
    } else {
        echo json_encode(['ok' => true, 'mensaje' => 'Registro eliminado correctamente.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Error al eliminar: ' . $e->getMessage()]);
}
