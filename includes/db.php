<?php
/**
 * Conexión a SQL Server mediante PDO (sqlsrv driver)
 * Ajusta los parámetros según tu entorno.
 */

define('DB_SERVER',   'ss-db02\SQLEXP2K22');       // nombre o IP del servidor SQL Server
define('DB_NAME',     'fsf2026');   // nombre de la base de datos
define('DB_USER',     'sa');
define('DB_PASSWORD', 'fosaffi23');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'sqlsrv:Server=' . DB_SERVER . ';Database=' . DB_NAME . ';TrustServerCertificate=1';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::SQLSRV_ATTR_ENCODING    => PDO::SQLSRV_ENCODING_UTF8,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
