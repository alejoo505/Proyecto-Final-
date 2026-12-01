<?php
session_start();
require 'config/conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']);
    $usuario  = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $rol      = $_POST['rol'];

    $verificar = $conn->prepare("SELECT id_usuario FROM usuarios WHERE usuario = ?");
    $verificar->bind_param("s", $usuario);
    $verificar->execute();
    $verificar->store_result();

    if ($verificar->num_rows > 0) {
        $mensaje = '<div class="alert alert-warning py-2 small"><i class="bi bi-exclamation-triangle-fill me-1"></i> Ese nombre de usuario ya está en uso. Prueba con otro.</div>';
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $usuario, $password, $rol);
        if ($stmt->execute()) {
            header("Location: index.php?registrado=1");
            exit();
        } else {
            $mensaje = '<div class="alert alert-danger py-2 small">Ocurrió un error al registrar la cuenta.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #1d4ed8, #0f172a 70%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            width: 100%;
            max-width: 440px;
            border-radius: 18px;
            border: none;
            animation: subir 0.5s ease;
        }
        @keyframes subir {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card register-card p-4 bg-white shadow-lg">
        <div class="text-center mb-3">
            <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-2">
                <i class="bi bi-person-plus-fill text-primary" style="font-size: 2.3rem;"></i>
            </div>
            <h4 class="fw-bold mb-0">Crear Cuenta en TechStore</h4>
            <p class="text-muted small">Regístrate para acceder al sistema de ventas</p>
        </div>

        <?= $mensaje ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nombre Completo</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-card-text text-primary"></i></span>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Andrea Torres" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nombre de Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person-fill text-primary"></i></span>
                    <input type="text" name="usuario" class="form-control" placeholder="Ej. atorres" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-primary"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Crea una contraseña" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Perfil / Rol</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-award-fill text-primary"></i></span>
                    <select name="rol" class="form-select">
                        <option value="Vendedor">Vendedor</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
                <i class="bi bi-check-circle-fill me-1"></i> Registrarme Ahora
            </button>
            <div class="text-center">
                <a href="index.php" class="text-decoration-none small fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Ya tengo cuenta, volver al Login
                </a>
            </div>
        </form>
    </div>
</body>
</html>