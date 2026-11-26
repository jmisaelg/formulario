<?php
/**
 * includes/auth.php
 * Incluir al inicio de cada página admin para exigir autenticación.
 * Redirige a login.php si la sesión no está activa.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tiempo máximo de inactividad: 2 horas
define('SESSION_TIMEOUT', 7200);

if (empty($_SESSION['admin_user'])) {
    header('Location: login.php');
    exit;
}

// Verificar expiración por inactividad
if (isset($_SESSION['admin_time']) && (time() - $_SESSION['admin_time']) > SESSION_TIMEOUT) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}

// Renovar timestamp de actividad
$_SESSION['admin_time'] = time();
