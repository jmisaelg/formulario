<?php
/**
 * includes/db.php
 * Dos modos de conexión:
 *   getDB()        → conexión fija para el formulario público
 *   getDBAdmin()   → conexión con credenciales de la sesión admin
 *   probarConexion()→ valida credenciales SQL Server sin guardar conexión
 */

define('DB_SERVER',   'ss-db02\SQLEXP2K22');
define('DB_NAME',     'fsf2026');
// Credenciales fijas solo para el formulario público (INSERT)
define('DB_USER',     'sa');
define('DB_PASSWORD', 'fosaffi23');

/* ── Conexión pública (formulario de captura) ── */
function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = _conectar(DB_USER, DB_PASSWORD);
    }
    return $pdo;
}

/* ── Conexión admin (usa credenciales de la sesión) ── */
function getDBAdmin(): PDO
{
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (empty($_SESSION['admin_user']) || empty($_SESSION['admin_pass'])) {
        http_response_code(403);
        die(json_encode(['error' => 'Sesión no autenticada.']));
    }

    static $pdoAdmin = null;
    if ($pdoAdmin === null) {
        $pdoAdmin = _conectar($_SESSION['admin_user'], $_SESSION['admin_pass']);
    }
    return $pdoAdmin;
}

/* ── Prueba de credenciales (para el login) ── */
function probarConexion(string $usuario, string $contrasena): bool|string
{
    try {
        _conectar($usuario, $contrasena);
        return true;
    } catch (PDOException $e) {
        return $e->getMessage();
    }
}

/* ── Función interna de conexión ── */
function _conectar(string $user, string $pass): PDO
{
    $dsn = 'sqlsrv:Server=' . DB_SERVER . ';Database=' . DB_NAME . ';TrustServerCertificate=1';
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::SQLSRV_ATTR_ENCODING    => PDO::SQLSRV_ENCODING_UTF8,
    ]);
}
