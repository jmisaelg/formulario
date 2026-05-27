<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por actualizar tus datos!</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/formulario.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .gracias-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(26,58,110,.13);
            padding: 3rem 3.5rem;
            text-align: center;
            max-width: 520px;
            width: 100%;
        }
        .icono-check {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #1a3a6e, #2457a7);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .icono-check i { font-size: 2.2rem; color: #f5c842; }
        h1 { font-family: 'Syne', sans-serif; font-size: 1.6rem; color: #1a3a6e; font-weight: 700; }
        .nombre { color: #e8a020; font-weight: 700; }
        p.subtexto { color: #6b7a99; font-size: .95rem; line-height: 1.6; margin-top: .8rem; }
        .btn-volver {
            margin-top: 2rem;
            background: #1a3a6e;
            color: #fff;
            border: none;
            padding: .7rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: .92rem;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            transition: background .2s;
        }
        .btn-volver:hover { background: #2457a7; color: #fff; }
    </style>
</head>
<body>
<?php
// Recibe el nombre desde la URL y lo sanea para mostrarlo de forma segura
$nombre = isset($_GET['nombre']) ? htmlspecialchars(trim($_GET['nombre']), ENT_QUOTES, 'UTF-8') : '';
$saludo = $nombre ? ", <span class='nombre'>{$nombre}</span>" : '';
?>
<div class="gracias-card">
    <div class="icono-check">
        <i class="fa-solid fa-circle-check"></i>
    </div>

    <h1>¡Gracias<?= $saludo ?>!</h1>

    <p class="subtexto">
        Tu información ha sido registrada exitosamente.<br>
        Hemos recibido tu <strong>actualización de datos</strong> y será procesada
        a la brevedad por nuestro equipo.
    </p>

    <p class="subtexto mt-3">
        Si tienes alguna consulta, no dudes en comunicarte con nosotros.
    </p>

    <a href="index.html" class="btn-volver">
        <i class="fa-solid fa-arrow-left"></i> Volver al formulario
    </a>
</div>
</body>
</html>
