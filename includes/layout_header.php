<?php

/**
 * includes/layout_header.php
 * Encabezado HTML reutilizable con el theme SB Admin (Bootstrap 5).
 * Uso: require_once __DIR__ . '/includes/layout_header.php';
 * Variables esperadas antes del include:
 *   $pageTitle  (string) — título de la página
 *   $pageActive (string) — clave del menú activo: 'listado' | 'formulario'
 */
$pageTitle  = $pageTitle  ?? 'Admin';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | FSF 2026</title>

    <!-- SB Admin CSS (Bootstrap 5 + tema) -->
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/css/styles.css" rel="stylesheet">
    <!-- Simple DataTables CSS -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

    <!-- ── Top Navbar ── -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="listado.php">
            <i class="fa-solid fa-database me-2"></i>FSF 2026
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="d-none d-md-inline-block ms-auto me-0 me-md-3 my-2 my-md-0"></div>
    </nav>

    <div id="layoutSidenav">

        <!-- ── Sidebar ── -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Módulos</div>

                        <a class="nav-link <?= $pageActive === 'listado'    ? 'active' : '' ?>" href="listado.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            Listado de Registros
                        </a>

                        <a class="nav-link <?= $pageActive === 'formulario' ? 'active' : '' ?>" href="index.php">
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

        <!-- ── Contenido principal ── -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4"><?= htmlspecialchars($pageTitle) ?></h1>