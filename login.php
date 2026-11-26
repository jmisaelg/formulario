<?php
/**
 * login.php
 * Autenticación usando credenciales de SQL Server.
 * No requiere tabla de usuarios — valida intentando conectar a la BD.
 */
session_start();

// Si ya está autenticado, ir directo al listado
if (!empty($_SESSION['admin_user'])) {
    header('Location: listado.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario']    ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if ($usuario === '' || $contrasena === '') {
        $error = 'Ingrese usuario y contraseña.';
    } else {
        // Intentar conexión con las credenciales ingresadas
        require_once __DIR__ . '/includes/db2.php';
        $resultado = probarConexion($usuario, $contrasena);

        if ($resultado === true) {
            // Credenciales válidas — guardar en sesión
            session_regenerate_id(true);
            $_SESSION['admin_user'] = $usuario;
            $_SESSION['admin_pass'] = $contrasena; // se usará para queries admin
            $_SESSION['admin_time'] = time();
            header('Location: listado.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
            // Log del error real solo en servidor, nunca al cliente
            error_log('Login fallido para usuario [' . $usuario . ']: ' . $resultado);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Admin | FSF 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body { background: #f0f4fb; }
        .login-card {
            max-width: 420px;
            margin: 8vh auto 0;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(26,58,110,.15);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #1a3a6e, #2457a7);
            color: #fff;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }
        .login-header img { max-height: 48px; margin-bottom: .8rem; }
        .login-header h1 { font-size: 1.25rem; font-weight: 700; margin: 0; }
        .login-header p  { font-size: .82rem; opacity: .75; margin: .3rem 0 0; }
        .login-body { background: #fff; padding: 2rem; }
        .btn-ingresar {
            background: #1a3a6e; color: #fff; border: none;
            width: 100%; padding: .7rem; border-radius: 8px;
            font-weight: 600; font-size: .95rem;
            transition: background .2s;
        }
        .btn-ingresar:hover { background: #2457a7; }
        .input-group-text { background: #f0f4fb; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { box-shadow: none; border-color: #ced4da; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <img src="logo_fosaffi02.png" alt="Logo FSF 2026" onerror="this.style.display='none'">
        <h1><i class="fas fa-lock me-2"></i>Acceso Administrativo</h1>
        <p>FSF 2026 — Sistema de Actualización de Datos</p>
    </div>
    <div class="login-body">
        <?php if ($error): ?>
        <div class="alert alert-danger py-2 small">
            <i class="fas fa-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off" novalidate>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">USUARIO</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" class="form-control" name="usuario"
                           placeholder="Usuario de SQL Server"
                           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                           required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">CONTRASEÑA</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key text-muted"></i></span>
                    <input type="password" class="form-control" name="contrasena"
                           placeholder="Contraseña" required>
                </div>
            </div>
            <button type="submit" class="btn-ingresar">
                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
            </button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            Use sus credenciales de SQL Server
        </p>
    </div>
</div>
</body>
</html>
