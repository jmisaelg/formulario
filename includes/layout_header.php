<?php
/**
 * includes/layout_header.php
 * Layout SB Admin con soporte de sesión y botón de logout.
 */
$pageTitle  = $pageTitle  ?? 'Admin';
$pageActive = $pageActive ?? '';
$adminUser  = $_SESSION['admin_user'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | FSF 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/css/styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="listado.php">
        <i class="fa-solid fa-database me-2"></i>FSF 2026
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Usuario y logout -->
    <div class="ms-auto me-3 d-flex align-items-center gap-3">
        <span class="text-white-50 small">
            <i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($adminUser) ?>
        </span>
        <a href="logout.php" class="btn btn-sm btn-outline-light" title="Cerrar sesión">
            <i class="fas fa-sign-out-alt me-1"></i>Salir
        </a>
    </div>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Módulos</div>
                    <a class="nav-link <?= $pageActive === 'listado'    ? 'active' : '' ?>" href="listado.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                        Listado de Registros
                    </a>
                    <a class="nav-link <?= $pageActive === 'formulario' ? 'active' : '' ?>" href="formulario001.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                        Nuevo Registro
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Sistema de Actualización de Datos</div>
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4"><?= htmlspecialchars($pageTitle) ?></h1>
