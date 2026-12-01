<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top left, #1e3a8a, #090d16 75%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: aparecer 0.6s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.55);
        }
        @keyframes aparecer {
            from { opacity: 0; transform: translateY(-25px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 bg-white shadow-lg">
        <div class="text-center mb-4">
            <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-4 shadow-sm mb-2" style="width: 64px; height: 64px;">
                <i class="bi bi-cpu-fill fs-1"></i>
            </div>
            <h3 class="fw-bold mb-0">TechStore</h3>
            <p class="text-muted small">Tienda Tecnológica & Gestión de Ventas</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Usuario o contraseña incorrectos.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> ¡Cuenta creada! Ya puedes iniciar sesión.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['logout'])): ?>
            <div class="alert alert-info alert-dismissible fade show py-2 small" role="alert">
                <i class="bi bi-info-circle-fill me-1"></i> Sesión cerrada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="validar_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person-fill text-primary"></i></span>
                    <input type="text" name="usuario" class="form-control" placeholder="Ingresa tu usuario" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-shield-lock-fill text-primary"></i></span>
                    <input type="password" name="password" id="txtPass" class="form-control" placeholder="••••" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass()">
                        <i class="bi bi-eye-fill" id="iconoOjo"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sesión
            </button>
        </form>

        <hr class="my-4">
        <div class="text-center">
            <span class="text-muted small">¿Aún no tienes usuario?</span>
            <a href="registro.php" class="btn btn-outline-primary btn-sm w-100 mt-2 fw-semibold">
                <i class="bi bi-person-plus-fill me-1"></i> Crear una cuenta nueva
            </a>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('txtPass');
            const icono = document.getElementById('iconoOjo');
            if (input.type === 'password') {
                input.type = 'text';
                icono.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
            } else {
                input.type = 'password';
                icono.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>